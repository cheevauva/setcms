$(function () {
    $.fn.setcms = function (name, value) {
        const attrName = 'setcms-' + name;

        if (arguments.length === 1) {
            return this.attr(attrName);
        }

        return this.each(function () {
            $(this).attr(attrName, value);
        });
    };

    window.SetCMS = {
        f: {
            request: function ($context, data) {
                return $.ajax({
                    url: $context.setcms('action'),
                    type: $context.setcms('method') || 'POST',
                    data: JSON.stringify(data),
                    dataType: $context.setcms('data-type') || 'json',
                    headers: {
                        'X-CSRF-Token': SetCMS.f.getCookie('X-CSRF-Token'),
                        'Content-type': $context.setcms('content-type') || "application/json; charset=utf-8",
                        Accept: $context.setcms('content-type') || "application/json; charset=utf-8"
                    },
                    error: (ts) => SetCMS.handlers.error(ts, $context),
                    success: (data) => SetCMS.handlers.success(data, $context)
                });
            },
            serializeForm: function ($form) {
                var formData = new FormData($form.get(0));
                var object = {};

                formData.forEach(function (value, key) {
                    SetCMS.f.setObjectProperty(object, key, value);
                });

                return object;
            },
            altMessage: function (message) {
                if (!("Notification" in window)) {
                    alert("This browser does not support desktop notification");
                } else if (Notification.permission === "granted") {
                    const notification = new Notification(message);
                } else if (Notification.permission !== "denied") {
                    Notification.requestPermission().then((permission) => {
                        if (permission === "granted") {
                            const notification = new Notification(message);
                        }
                    });
                }
            },
            setCookie: function (name, value, options = {}) {
                options = {
                    path: '/',
                    ...options
                };

                if (options.expires instanceof Date) {
                    options.expires = options.expires.toUTCString();
                }

                let updatedCookie = encodeURIComponent(name) + "=" + encodeURIComponent(value);

                for (let optionKey in options) {
                    updatedCookie += "; " + optionKey;
                    let optionValue = options[optionKey];
                    if (optionValue !== true) {
                        updatedCookie += "=" + optionValue;
                    }
                }

                console.log(updatedCookie);

                document.cookie = updatedCookie;
            },
            getCookie: function (name) {
                const value = `; ${document.cookie}`;
                const parts = value.split(`; ${name}=`);
                if (parts.length === 2) {
                    return parts.pop().split(';').shift();
                }
            },
            setObjectProperty: function (object, path, value) {
                const parts = path.split('.');
                const limit = parts.length - 1;
                for (let i = 0; i < limit; ++i) {
                    const key = parts[i];
                    object = object[key] ?? (object[key] = {});
                }
                const key = parts[limit];
                object[key] = value;
            }

        },
        handlers: {
            submit: function (data, $context) {
                $context.closest('form').submit();
            },
            'set-value': function (data, $context) {
                $($context.setcms('set-value-target')).val($context.setcms('set-value-val'));
            },
            increment: function (data, $context) {
                var $target = $($context.setcms('increment-target'));
                var value = $target.val();
                var max = $context.setcms('increment-max') || 9999;

                value++;

                if (max < value) {
                    value = max;
                }
                
                $target.val(value);
            },
            decrement: function (data, $context) {
                var $target = $($context.setcms('decrement-target'));
                var value = $target.val();
                var min = $context.setcms('decrement-min') || 1;

                value--;

                if (min > value) {
                    value = min;
                }
                
                $target.val(value);
            },
            values: function (data, $context) {
                var ids = $('#' + $context.setcms('target')).val().split(',') || [];
                var id = $context.val();

                var index = ids.indexOf(id);

                if (index !== -1) {
                    ids.splice(index, 1);
                } else {
                    ids.push(id);
                }

                $('#' + $context.setcms('target')).val(ids.join(','));
            },
            draw: function (data, $context) {
                $('#' + $context.setcms('target')).replaceWith(data);
            },
            error: function (ts, $context) {
                var message;
                var data;

                try {
                    data = JSON.parse(ts.responseText);
                    if (data.messages && data.messages[0] && data.messages[0].message) {
                        message = data.messages[0].message;
                    }
                } catch (e) {
                    message = ts.responseText;
                }

                return SetCMS.f.altMessage(message, 'Ошибка');
            },
            success: function (data, $context) {
                if (typeof data === 'string') {
                    SetCMS.handlers[$context.setcms('handler')](data, $context);
                    return;
                }

                if (data.result && $context.setcms('handler')) {
                    SetCMS.handlers[$context.setcms('handler')](data, $context);
                }

                $.each(data.messages, function (index, msg) {
                    var message = msg.message || null;
                    var field = msg.field || null;

                    if (field) {
                        var $field;

                        $field = $context.find('[name="' + field + '"]');

                        if ($field.get(0)) {
                            $field.addClass('is-invalid');
                            $field.parent().find('.invalid-feedback').text(!$field.is(':hidden') ? message : field + ': ' + message);
                        } else {
                            SetCMS.f.altMessage(message);
                        }
                    } else {
                        SetCMS.f.altMessage(message);
                    }
                });

            },
            login: function (data, $context) {
                if (data.result) {
                    SetCMS.f.setCookie('X-CSRF-Token', data.data.sessionId, {
                        secure: true,
                        "max-age": 3600 * 24 * 365
                    });
                }
            },
            redirect: function (data, $context) {
                String.prototype.interpolate = function (params) {
                    const names = Object.keys(params);
                    const vals = Object.values(params);
                    return new Function(...names, `return \`${this}\`;`)(...vals);
                };

                window.location.href = $context.setcms('redirect').interpolate(data.data);
            }
        }
    };

    $('.setcms-captcha').each(function (index, el) {
        var $captcha = $(el);
        var $image = $captcha.find('.setcms-captcha-image');
        var $reload = $captcha.find('.setcms-captcha-image-reload');
        var $captchaId = $captcha.find('.setcms-captcha-captcha-id');
        var $captchaSolvedText = $captcha.find('.setcms-captcha-solvedtext');

        $captchaSolvedText.on('keyup', function () {
            $captchaSolvedText.removeClass('is-valid').removeClass('is-invalid');
            $captchaSolvedText.parent().find('.invalid-feedback').text();

            var solvedText = $captchaSolvedText.val();
            if (solvedText.length === 7) {
                SetCMS.f.request($captchaId, {
                    id: $captchaId.val(),
                    solvedText: solvedText
                }).done(function (data) {
                    if (!data.result) {
                        $captchaSolvedText.addClass('is-invalid');
                        $captchaSolvedText.parent().find('.invalid-feedback').text(data.messages[0].message);
                    } else {
                        $captchaSolvedText.addClass('is-valid');
                    }
                });
            }
        });

        $reload.on('click', function () {
            $image.trigger('click');
        });

        $image.on('click', function () {
            $.post($image.setcms('action')).done(function (data) {
                $captchaId.val(data.data.id.uuid);
                $image.attr('src', 'data:image/png;base64,' + data.data.content);
                $captchaSolvedText.val('');
                $captchaSolvedText.removeClass('is-valid').removeClass('is-invalid');
                $captchaSolvedText.parent().find('.invalid-feedback').text();
            });
        });

        $image.trigger('click');
    });

    $(document).on('click', '.setcms-redirect-btn', function () {
        SetCMS.handlers.redirect({}, $(this));
    });

    $(document).on('click', '.setcms-handler-btn', function () {
        SetCMS.handlers[$(this).setcms('handler')]({}, $(this));
    });

    $(document).on('click', '.setcms-handlers-click', function () {
        var handlers = $(this).setcms('handlers').split(',');

        $(handlers).map((idx, handler) => SetCMS.handlers[handler]({}, $(this)));
    });


    $(document).on('click', '.setcms-request-btn', function () {
        SetCMS.f.request($(this), $(this).data());
    });

    $(document).on('submit', '.setcms-form', function (event) {
        var $form;

        event.preventDefault();

        $form = $(this).closest('form');
        $form.find('.invalid-feedback').text('');
        $form.find('.is-invalid').removeClass('is-invalid');

        SetCMS.f.request($form, SetCMS.f.serializeForm($form));
    });

    $('textarea').trumbowyg({
        svgPath: '/themes/bootstrap5/css/icons.svg'
    });
});
