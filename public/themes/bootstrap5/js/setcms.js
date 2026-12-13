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
            ctx: function (loc, ext) {
                return SetCMS.f.withPath({loc, ext});
            },
            extractHandlers: function ($ctx, handlersPropName) {
                const data = $ctx.data();

                const handlers = String(data[handlersPropName] || '').split(',').map(s => s.trim()).filter(Boolean);
                const result = handlers.map(raw => {
                    const name = raw;
                    const [handler, id] = raw.split('@');
                    const camelPrefix = handler + (id ? id[0].toUpperCase() + id.slice(1) : '');

                    if (!Object.hasOwn(SetCMS.handlers, handler)) {
                        console.error('Обработчик не задан ' + handler);
                        return;
                    }

                    const handlerData = {};

                    $.each(data, (key, val) => {
                        if (key.startsWith(camelPrefix) && key.length > camelPrefix.length) {
                            const rest = key.slice(camelPrefix.length);
                            if (rest[0] === rest[0].toUpperCase()) {
                                const propName = rest[0].toLowerCase() + rest.slice(1);
                                handlerData[propName] = val;
                            }
                        }
                    });

                    return SetCMS.handlers[handler].bind({
                        name,
                        handler,
                        data: handlerData,
                        '$ctx': $ctx,
                        prefix: camelPrefix
                    });
                });

                return result;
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
            },
            withPath: function (target) {
                return new Proxy(target, {
                    get(obj, prop) {
                        if (typeof prop === 'string' && prop.includes('.')) {
                            return prop.split('.').reduce((acc, key) => acc?.[key], obj);
                        }
                        return obj[prop];
                    }
                });
            }
        },
        handlers: {
            request: function (ext) {
                var ctx = SetCMS.f.ctx(this, ext);
                var data = {};

                if (this.$ctx.is('form')) {
                    data = SetCMS.f.serializeForm(this.$ctx.closest('form'));
                }

                if (Object.hasOwn(this.data, 'source')) {
                    data = ctx[this.data.source];
                }

                $.ajax({
                    url: this.data.url,
                    type: this.data.type || 'POST',
                    data: JSON.stringify(data),
                    dataType: this.data.dataType || 'json',
                    headers: {
                        'X-CSRF-Token': SetCMS.f.getCookie('X-CSRF-Token'),
                        'Content-type': this.data.contentType || "application/json; charset=utf-8",
                        Accept: this.data.contentType || "application/json; charset=utf-8"
                    },
                    error: (response, textStatus, errorThrown) => {
                        console.log(response.status, response.responseText, textStatus, errorThrown);
                        SetCMS.f.extractHandlers(this.$ctx, this.prefix + 'OnError').forEach(fn => fn(response));
                    },
                    success: (response) => {
                        SetCMS.f.extractHandlers(this.$ctx, this.prefix + 'OnSuccess').forEach(fn => fn(response));
                    }
                });
            },
            resetForm: function () {
                var $form;

                $form = this.$ctx.closest('form');
                $form.find('.invalid-feedback').text('');
                $form.find('.is-invalid').removeClass('is-invalid');
            },
            submit: function () {
                this.$ctx.closest('form').submit();
            },
            cookie: function (ext) {
                var ctx = SetCMS.f.ctx(this, ext);

                if (Object.hasOwn(this.data, 'ifTrue') && SetCMS.f.withPath(ctx)[this.data.ifTrue] !== true) {
                    return;
                }

                SetCMS.f.setCookie(this.data.name, SetCMS.f.withPath(ctx)[this.data.value], {
                    secure: this.data.secure || true,
                    "max-age": this.data.expires || 3600 * 24 * 365
                });
            },
            val: function (ext) {
                var ctx = SetCMS.f.ctx(this, ext);

                if (!Object.hasOwn(this.data, 'target')) {
                    throw new ReferenceError('Ожидался target для ' + this.name);
                }

                if (Object.hasOwn(this.data, 'value')) {
                    $(this.data.target).val(this.data.value);
                }

                if (Object.hasOwn(this.data, 'source')) {
                    $(this.data.target).val(ctx[this.data.source]);
                }
            },
            toogle: function (ext) {
                var ctx = SetCMS.f.ctx(this, ext);

                if (!Object.hasOwn(this.data, 'target')) {
                    throw new ReferenceError('Ожидался target для ' + this.name);
                }

                var items = $(this.data.target).val().split(',') || [];
                var id = this.$ctx.val();

                if (Object.hasOwn(this.data, 'value')) {
                    id = this.data.value;
                }

                if (Object.hasOwn(this.data, 'source')) {
                    id = ctx[this.data.source];
                }

                var index = items.indexOf(id);

                if (index !== -1) {
                    items.splice(index, 1);
                } else {
                    items.push(id);
                }

                $(this.data.target).val(items.join(','));
            },
            draw: function (ext) {
                var ctx = SetCMS.f.ctx(this, ext);

                $(this.data.target).replaceWith(ctx[this.data.source]);
            },
            error: function (ts) {
                console.log(ts.status);
                alert('z');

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
            captureErrors: function (ext) {
                var ctx = SetCMS.f.ctx(this, ext);

                $.each(ext.messages, function (index, msg) {
                    var message = msg.message || null;
                    var field = msg.field || null;

                    if (field) {
                        var $field;

                        $field = ctx.loc.$ctx.find('[name="' + field + '"]');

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
            redirect: function (ext) {
                var ctx = SetCMS.f.ctx(this, ext);

                if (!Object.hasOwn(this.data, 'location')) {
                    console.error('Поле location отсутствует:', this.data);
                    return;
                }

                if (Object.hasOwn(this.data, 'ifTrue') && ctx[this.data.ifTrue] !== true) {
                    return;
                }

                String.prototype.interpolate = function (params) {
                    const names = Object.keys(params);
                    const vals = Object.values(params);
                    return new Function(...names, `return \`${this}\`;`)(...vals);
                };

                window.location.href = this.data.location.interpolate(ctx);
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
        SetCMS.f.extractHandlers($(this), 'handlers').forEach(fn => fn());
    });


    $(document).on('click', '.setcms-request-btn', function () {
        SetCMS.f.request($(this), $(this).data());
    });

    $(document).on('submit', '.setcms-form', function (event) {
        event.preventDefault();

        SetCMS.f.extractHandlers($(this), 'handlers').forEach(fn => fn());
    });

    $('textarea').trumbowyg({
        svgPath: '/themes/bootstrap5/css/icons.svg'
    });
});
