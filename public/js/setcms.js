jQuery().ready(function () {
    function altMessage(message) {
        if (!("Notification" in window)) {
            alert("This browser does not support desktop notification");
        } else if (Notification.permission === "granted") {
            const notification = new Notification(message);
            // …
        } else if (Notification.permission !== "denied") {
            Notification.requestPermission().then((permission) => {
                if (permission === "granted") {
                    const notification = new Notification(message);
                    // …
                }
            });
        }
    }

    var handlers = {
        login: function (data) {
            if (data.result) {
                setCookie('X-CSRF-Token', data.data.sessionId, {
                    secure: true,
                    "max-age": 3600 * 24 * 365
                });
            }
        }
    };

    function setCookie(name, value, options = {}) {

        options = {
            path: '/',
            // при необходимости добавьте другие значения по умолчанию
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
    }

    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2)
            return parts.pop().split(';').shift();
    }

    function setObjectProperty(object, path, value) {
        const parts = path.split('.');
        const limit = parts.length - 1;
        for (let i = 0; i < limit; ++i) {
            const key = parts[i];
            object = object[key] ?? (object[key] = {});
        }
        const key = parts[limit];
        object[key] = value;
    }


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
                $.ajax({
                    url: $captchaId.attr('setcms-action'),
                    data: JSON.stringify({
                        id: $captchaId.val(),
                        solvedText: solvedText
                    }),
                    type: 'POST',
                    headers: {
                        'X-CSRF-Token': getCookie('X-CSRF-Token'),
                        'Content-type': "application/json; charset=utf-8",
                        Accept: "application/json; charset=utf-8"
                    }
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
            $.post($image.attr('setcms-action')).done(function (data) {
                $captchaId.val(data.data.id.uuid);
                $image.attr('src', 'data:image/png;base64,' + data.data.content);
                $captchaSolvedText.val('');
                $captchaSolvedText.removeClass('is-valid').removeClass('is-invalid');
                $captchaSolvedText.parent().find('.invalid-feedback').text();
            });
        });

        $image.trigger('click');
    });

    $('.setcms-action-btn').on('click', function () {
        var $button;

        $button = $(this);

        $.ajax({
            url: $button.attr('setcms-action'),
            type: $button.attr('setcms-method') || 'POST',
            data: JSON.stringify($button.data()),
            headers: {
                'X-CSRF-Token': getCookie('X-CSRF-Token'),
                'Content-type': "application/json; charset=utf-8",
                Accept: "application/json; charset=utf-8"
            },
            error: function (ts) {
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

                return altMessage(message, 'Ошибка');
            },
            success: function (data) {
                if ($button.attr('setcms-handler')) {
                    handlers[$button.attr('setcms-handler')](data);
                }

                if (data.result && $button.attr('setcms-redirect')) {
                    String.prototype.interpolate = function (params) {
                        const names = Object.keys(params);
                        const vals = Object.values(params);
                        return new Function(...names, `return \`${this}\`;`)(...vals);
                    };

                    window.location.href = $button.attr('setcms-redirect').interpolate(data.data);
                    return;
                }

                $.each(data.messages, function (index, msg) {
                    var message = msg.message || null;

                    altMessage(message);
                });
            }
        });
    });

    $('.setcms-form .setcms-submit-button').on('click', function () {
        var $form;

        $form = $(this).closest('form');
        $form.find('.invalid-feedback').text('');
        $form.find('.is-invalid').removeClass('is-invalid');
        var formData = new FormData($form.get(0));
        var object = {};
        formData.forEach(function (value, key) {
            setObjectProperty(object, key, value);
        });
        $.ajax({
            url: $form.attr('setcms-action'),
            data: JSON.stringify(object),
            headers: {
                'X-CSRF-Token': getCookie('X-CSRF-Token'),
                'Content-type': "application/json; charset=utf-8",
                Accept: "application/json; charset=utf-8",
            },
            processData: false,
            contentType: false,
            type: $form.attr('setcms-method') || 'POST',
            dataType: 'text',
            error: function (ts) {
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

                return altMessage(message, 'Ошибка');
            },
            success: function (data) {
                try {
                    data = JSON.parse(data);
                    console.log(data);
                } catch (e) {
                    console.log(data);
                    return altMessage(data);
                }

                if ($form.attr('setcms-handler')) {
                    handlers[$form.attr('setcms-handler')](data);
                }

                if (data.result && $form.attr('setcms-redirect')) {
                    String.prototype.interpolate = function (params) {
                        const names = Object.keys(params);
                        const vals = Object.values(params);
                        return new Function(...names, `return \`${this}\`;`)(...vals);
                    };

                    window.location.href = $form.attr('setcms-redirect').interpolate(data.data);
                    return;
                }

                $.each(data.messages, function (index, msg) {
                    var message = msg.message || null;
                    var field = msg.field || null;

                    if (field) {
                        var $field;

                        $field = $form.find('[name="' + field + '"]');

                        if ($field.get(0)) {
                            $field.addClass('is-invalid');
                            $field.parent().find('.invalid-feedback').text(!$field.is(':hidden') ? message : field + ': ' + message);
                        } else {
                            altMessage(message);
                        }
                    } else {
                        altMessage(message);
                    }
                });
            }
        });
    });
});
