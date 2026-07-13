$(function () {
    var form = $('#contact-form');
    var formMessages = $('.form-messege');
    if (!form.length) { return; }

    form.on('submit', function (e) {
        e.preventDefault();

        var action = form.attr('action');
        var formData = form.serialize();

        formMessages.removeClass('error success').text('Se trimite mesajul...');

        $.ajax({ type: 'POST', url: action, data: formData, dataType: 'json' })
            .done(function (response) {
                var ok = response && (response.success === true || response.success === 'true');
                formMessages.removeClass(ok ? 'error' : 'success').addClass(ok ? 'success' : 'error');
                formMessages.text(ok
                    ? 'Mesajul a fost trimis cu succes. Te contactăm în cel mai scurt timp!'
                    : ((response && response.message) ? response.message : 'Mesajul nu a putut fi trimis. Încearcă din nou.'));
                if (ok) { form[0].reset(); }
            })
            .fail(function (xhr) {
                // Fallback pentru raspuns text (ex. mail.php pe hosting PHP/Apache)
                var txt = (xhr && xhr.responseText) ? xhr.responseText : '';
                var msg = 'Mesajul nu a putut fi trimis. Încearcă din nou.';
                var success = false;
                if (txt) {
                    try {
                        var j = JSON.parse(txt);
                        msg = j.message || msg;
                        success = (j.success === true || j.success === 'true');
                    } catch (_) {
                        msg = txt;
                        // mail.php raspunde 200 cu text la succes; daca a ajuns aici e eroare
                    }
                }
                formMessages.removeClass(success ? 'error' : 'success').addClass(success ? 'success' : 'error');
                formMessages.text(msg);
                if (success) { form[0].reset(); }
            });
    });
});
