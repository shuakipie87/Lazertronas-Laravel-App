/* Gift form */
$('body').on('click', '[data-gift-popup-template] svg', function () {
    $('.modal-backdrop').css('z-index', 1050);
    var id = $(this).parent().parent().attr('data-gift-popup-template');
    if (id == 2) {
        $('#giftTemplateSimple').modal('hide');
        $('#giftTemplateParty').modal('show').css('z-index', 1051);
    } else {
        $('#giftTemplateSimple').modal('show').css('z-index', 1051);
        $('#giftTemplateParty').modal('hide');
    }
    return true;
});
$('#giftTemplateSimple, #giftTemplateParty').on('hidden.bs.modal', function () {
    $('.modal-backdrop').removeAttr('style');
    $('body').addClass('modal-open');
});
$('body').on('click', '[data-gift-popup-template]', function () {
    var id = $(this).attr('data-gift-popup-template');
    $('[data-gift-popup-template-select]').val(id);
    $('.images-list .selected').removeClass('selected');
    $(this).addClass('selected');
});

$('body').on('click', '[data-gift-popup-form-price]', function () {
    var id = $(this).val();
    var price = $('[data-gift-popup-info-price="' + id + '"]').text();
    var body = $('[data-gift-popup-info-body="' + id + '"]').text();
    $('[data-gift-popup-price]').text(price);
    $('[data-gift-popup-body]').text(body);
});
$('body').on('click', '[data-gift-popup-btn]', function () {
    var link = $(this).closest('form').attr('action');
    $.post(link, $(this).closest('form').serialize(), function (data) {
        if (data.status == 'success') {
            $('[data-gift-popup-error]').hide();
            $('[data-gift-popup-form] form').hide();
            $('[data-gift-popup-success]').show();
            if (data.type == 0) {
                window.location.href = data.link;
            } else {
                $('<form action="' + data.link + '" method="POST">' + data.form + '</form>').appendTo('body').submit();
            }
        } else {
            var errors = [];
            $('[data-gift-popup-form] .input-errors div').html('');
            $('[data-gift-popup-form] .input-errors').removeClass('input-errors');
            $.each(data.errors, function (key, value) {
                if (value != undefined) {
                    var nameField = $('[data-gift-popup-form] input[name="name"]').parent();
                    var phoneField = $('[data-gift-popup-form] input[name="phone"]').parent();
                    var emailField = $('[data-gift-popup-form] input[name="email"]').parent();
                    var rulesField = $('[data-gift-popup-form] input[name="rules"]').parent();
                    var totalField = $('[data-gift-popup-form] select[name="total"]').parent();
                    var templateField = $('[data-gift-popup-form] select[name="template"]').parent();
                    if (value.indexOf("Vardas") > 0) {
                        nameField.addClass('input-errors');
                        nameField.find('div').html(value);
                    } else if (value.indexOf("Telefonas") > 0) {
                        phoneField.addClass('input-errors');
                        phoneField.find('div').html(value);
                    } else if (value.indexOf("El. paštas") > 0) {
                        emailField.addClass('input-errors');
                        emailField.find('div').html(value);
                    } else if (value.indexOf("sąlygomis") > 0) {
                        rulesField.addClass('input-errors');
                        rulesField.find('div').html(value);
                    } else if (value.indexOf("dizain") > 0) {
                        templateField.addClass('input-errors');
                        templateField.find('div').html(value);
                    } else if (value.indexOf("kupono") > 0) {
                        totalField.addClass('input-errors');
                        totalField.find('div').html(value);
                    } else {
                        errors.push(value);
                    }
                    $('.btn-box').css('bottom', '-5px');
                }
            });
            var errorsList = errors.join(" <br> ");
            if (errorsList != '') {
                $('[data-gift-popup-error]').show().html(errorsList);
                $('.btn-box').css('bottom', '-5px');
            } else {
                $('[data-gift-popup-error]').hide();
            }
        }
    });
    return false;
});