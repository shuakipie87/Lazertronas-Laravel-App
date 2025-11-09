$('body').on('click', '#reservationLogin .btn, #customerMenuLogin .btn', function () {
    var form = $(this).closest('form');
    var link = $(form).attr('action');
    $.post(link, $(form).serialize(), function (data) {
        if (data.status == 'success') {
            $(form).find('[data-popup-login-error]').hide();
            if (data.link != undefined) {
                window.location.href = data.link;
            } else {
                reservationFormForLoggedCustomer(data);
            }
        } else if (data.status == 'failed') {
            $(form).find('.input-errors div').html('');
            $(form).find('.input-errors').removeClass('input-errors');
            $(form).find('[data-popup-login-error]').show().html(data.errors);
        }
    }).fail(function (response) {
        var errors = [];
        $(form).find('.input-errors div').html('');
        $(form).find('.input-errors').removeClass('input-errors');
        $(response.responseJSON.errors).each(function (index, el) {
            var emailField = $(form).find('input[name="email"]').parent();
            var passwordField = $(form).find('input[name="password"]').parent();
            if (el.email != undefined) {
                emailField.addClass('input-errors');
                emailField.find('div').html(el.email);
            }
            if (el.password != undefined) {
                passwordField.addClass('input-errors');
                passwordField.find('div').html(el.password);
            }
        });
        var errorsList = errors.join(" <br> ");
        if (errorsList != '') {
            $(form).find('[data-popup-login-error]').show().html(errorsList);
        } else {
            $(form).find('[data-popup-login-error]').hide();
        }
    });
    return false;
});

$('body').on('click', '#reservationRegister .btn, #customerMenuRegister .btn', function () {
    var form = $(this).closest('form');
    var link = $(form).attr('action');
    $.post(link, $(form).serialize(), function (data) {
        if (data.status == 'success') {
            $(form).find('[data-popup-register-error]').hide();
            if (data.link != undefined) {
                window.location.href = data.link;
            } else {
                reservationFormForLoggedCustomer(data);
            }
        } else if (data.status == 'failed') {
            $(form).find('.input-errors div').html('');
            $(form).find('.input-errors').removeClass('input-errors');
            $(form).find('[data-popup-register-error]').show().html(data.errors);
        }
    }).fail(function (response) {
        var errors = [];
        $(form).find('.input-errors div').html('');
        $(form).find('.input-errors').removeClass('input-errors');
        $(response.responseJSON.errors).each(function (index, el) {
            var nameField = $(form).find('input[name="name"]').parent();
            var surnameField = $(form).find('input[name="surname"]').parent();
            var phoneField = $(form).find('input[name="phone"]').parent();
            var emailField = $(form).find('input[name="email"]').parent();
            var passwordField = $(form).find('input[name="password"]').parent();
            var password2Field = $(form).find('input[name="password2"]').parent();
            var rulesField = $(form).find('input[name="rules"]').parent();
            if (el.name != undefined) {
                nameField.addClass('input-errors');
                nameField.find('div').html(el.name);
            }
            if (el.surname != undefined) {
                surnameField.addClass('input-errors');
                surnameField.find('div').html(el.surname);
            }
            if (el.phone != undefined) {
                phoneField.addClass('input-errors');
                phoneField.find('div').html(el.phone);
            }
            if (el.email != undefined) {
                emailField.addClass('input-errors');
                emailField.find('div').html(el.email);
            }
            if (el.password != undefined) {
                passwordField.addClass('input-errors');
                passwordField.find('div').html(el.password);
            }
            if (el.password2 != undefined) {
                password2Field.addClass('input-errors');
                password2Field.find('div').html(el.password2);
            }
            if (el.rules != undefined) {
                rulesField.addClass('input-errors');
                rulesField.find('div').html(el.rules);
            }
        });
        var errorsList = errors.join(" <br> ");
        if (errorsList != '') {
            $(form).find('[data-popup-register-error]').show().html(errorsList);
        } else {
            $(form).find('[data-popup-register-error]').hide();
        }
    });
    return false;
});

function reservationFormForLoggedCustomer(data) {
    $('[data-customer-guest]').hide();
    $('[data-customer-logged]').show();
    var fullName = data.loggedCustomer.name + ' ' + data.loggedCustomer.surname;
    $('[data-customer-logged-name]').text(fullName);
    $('[data-reservation-popup] input[name="name"]').val(fullName);
    $('[data-reservation-popup] input[name="name"]').attr('data-customerInfo', fullName);
    $('[data-reservation-popup] input[name="name"]').parent().find('label').text(fullName);
    $('[data-reservation-popup] input[name="email"]').val(data.loggedCustomer.email);
    $('[data-reservation-popup] input[name="email"]').attr('data-customerInfo', data.loggedCustomer.email);
    $('[data-reservation-popup] input[name="email"]').parent().find('label').text(data.loggedCustomer.email);
    $('[data-reservation-popup] input[name="phone"]').val(data.loggedCustomer.phone);
    $('[data-reservation-popup] input[name="phone"]').attr('data-customerInfo', data.loggedCustomer.phone);
    $('[data-reservation-popup] input[name="phone"]').parent().find('label').text(data.loggedCustomer.phone);
    $('#customerMenu').hide();
    $('[data-reservation-popup]').show();
}

$('#customerMenu .box').click(function () {
    $('#customerMenu').addClass('opened');
});
$('[data-customer-reservation-cancel]').click(function () {
    var reservationId = $(this).attr('data-customer-reservation-cancel');
    $('#customerReservationCancel').find('input[name="reservaion_id"]').val(reservationId);
});


//recipients
function showRecipientsInvitationType() {
    var type = $('[data-recipients-invitation-type]:checked').val();
    if (type == 0) {
        $('[data-recipients-invitation-type-person]').hide();
    } else {
        $('[data-recipients-invitation-type-person]').show();
    }
}
function showRecipientsType() {
    var type = $('[data-recipients-type]:checked').val();
    if (type == 1) {
        //$('[data-recipients-date]').css('display', 'inline-block');
        $('[data-recipients-invitation-type-send]').hide();
    } else {
        //$('[data-recipients-date]').css('display', 'none');
        $('[data-recipients-invitation-type-send]').show();
    }
}

$('[data-customer-reservation-invitations]').click(function () {
    var reservationId = $(this).attr('data-customer-reservation-invitations');
    $("#customerReservationInvitationsView").load('/api/reservationInvitationView/' + reservationId, function () {
        showRecipientsInvitationType();
        showRecipientsType();
        $('#customerReservationInvitations input[type="text"]').each(function (index, el) {
            if ($(el).val() != "") {
                $(el).parent().find('label').hide();
            } else {
                $(el).parent().find('label').show();
            }
        });
        $.fn.datepicker.dates['lt'] = {
            days: ['sekmadienis','pirmadienis','antradienis','trečiadienis','ketvirtadienis','penktadienis','šeštadienis'],
            daysShort:  ['sek','pir','ant','tre','ket','pen','šeš'],
            daysMin: ['Se','Pr','An','Tr','Ke','Pe','Še'],
            months: ['Sausis','Vasaris','Kovas','Balandis','Gegužė','Birželis',
                'Liepa','Rugpjūtis','Rugsėjis','Spalis','Lapkritis','Gruodis'],
            monthsShort: ['Sau','Vas','Kov','Bal','Geg','Bir',
                'Lie','Rugp','Rugs','Spa','Lap','Gru'],
            today: "Šiandien",
            clear: "Uždaryti",
        };
        $('.datepicker').datepicker({
            format: 'yyyy/mm/dd',
            startDate: '0d',
            language: 'lt',
            weekStart: 1
        });
    });
});
$('body').on('change', '[data-recipients-invitation-type]', function () {
    showRecipientsInvitationType();
});
$('body').on('click', '[data-recipients-remove-btn]', function () {
    var tt = $('[data-recipients] > div').length;
    console.log(tt);
    if(tt > 1) {
        $(this).parent().remove();
    } else {
        $('.recipients-list-error').html('<div class="alert alert-danger">Negalima pašalinti visų gavėjų.</div>');
    }
    return false;
});
$('body').on('click', '[data-recipients-add-btn]', function () {
    var lastBox = $('[data-recipients]').find('.row').last();
    var newBox = $(lastBox).clone();
    newBox.find('input').val('');
    newBox.find('label').show();
    newBox.appendTo('[data-recipients]');
    $('.recipients-list-error').html('');
    return false;
});
$('body').on('change', '[data-recipients-type]', function () {
    showRecipientsType();
});
$('body').on('click', '[data-recipients-btn]', function () {
    var form = $('#customerReservationInvitationsView form');
    $.post($(form).attr('action'), $(form).serialize(), function (data) {
        if (data.status == 'success') {
            $(form).hide();
            $('[data-recipients-success]').show();
        } else {
            var errors = [];
            $(form).find('.input-errors div').html('');
            $(form).find('.input-errors').removeClass('input-errors');
            $.each(data.errors, function (index, el) {
                var senderField = $(form).find('input[name="sender"]').parent();
                var inviterField = $(form).find('input[name="inviter"]').parent();
                var typeField = $(form).find('.recipients-send-error');
                var recipientsField = $(form).find('.recipients-list-error');
                if (index == 'inviter') {
                    inviterField.addClass('input-errors');
                    inviterField.find('div').html(el);
                } else if (index == 'sender') {
                    senderField.addClass('input-errors');
                    senderField.find('div').html(el);
                } else if (index == 'type' || index == 'sending_date' || index == 'sending_time') {
                    typeField.addClass('input-errors');
                    typeField.find('div').html(el);
                } else if (index == 'recipients_phones_fake' || index == 'recipients_phones_format' || index == 'recipients_names_format') {
                    recipientsField.addClass('input-errors');
                    recipientsField.find('div').html(el);
                } else {
                    errors.push(el);
                }
            });
            var errorsList = errors.join(" <br> ");
            if (errorsList != '') {
                $(form).find('[data-recipients-error]').show().html(errorsList);
            } else {
                $(form).find('[data-recipients-error]').hide();
            }
        }
    });
    return false;
});
$('body').on('click', '[data-recipients-cancel-btn]', function () {
    var form = $('#customerReservationInvitationsView form');
    $.post('/api/reservationInvitationCancel', $(form).serialize(), function (data) {
        if (data.status == 'success') {
            $(form).hide();
            $('[data-recipients-cancel-success]').show();
        } else {
            var errorsList = errors.join(" <br> ");
            if (errorsList != '') {
                $(form).find('[data-recipients-error]').show().html(errorsList);
            } else {
                $(form).find('[data-recipients-error]').hide();
            }
        }
    });
    return false;
});
$('body').on('click', '[data-copy-link]', function () {
   CopyToClipboard('copyText');
    document.getElementById('copyText').focus();
    return false;
});

function CopyToClipboard(containerid) {
    var str = document.getElementById(containerid).text;
    const el = document.createElement('textarea');
   el.value = str;
    document.body.appendChild(el);
    el.select();
    document.execCommand('copy');
   document.body.removeChild(el);
}


$('body').on('click', '[data-affiliate-share-btn]', function () {
    var form = $(this).closest('form');
    $.post($(form).attr('action'), $(form).serialize(), function (data) {
        if (data.status == 'success') {
            $('[data-share-errors]').hide();
            $(form).find('textarea').val('');
            //$('[data-share-success]').show();
            window.location.href = '/vartotojai/lojalumas?shareSuccess';
        } else {
            $('[data-share-success]').hide();
            var errors = [];
            $.each(data.errors, function (index, el) {
                errors.push(el);
            });
            var errorsList = errors.join(" <br> ");
            if (errorsList != '') {
                $(form).find('[data-share-errors]').show().html(errorsList);
            } else {
                $(form).find('[data-share-errors]').hide();
            }
        }
    });
    return false;
});