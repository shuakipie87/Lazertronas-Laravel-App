/** * City selector */
$('[data-city]').click(function () {
    showCalendarsByCity(this);
});

function showCalendarsByCity(el) {
    var cityId = $(el).attr('data-city');
    $('.selected-city').removeClass('selected-city');
    $(el).addClass('selected-city');
    if(cityId == 99) {
        $('[data-gift-popup-form] form').show();
        $('[data-gift-popup-success]').hide();
        $('#giftModal').modal('show');
        return true;
    } else {
        $('[data-rooms-city]').hide();
        $('[data-rooms-city="' + cityId + '"]').show();
        if (cityId == 2) {
            var firstRoom = $('[data-id="9"]').first();
        } else {
            var firstRoom = $('[data-rooms-city="' + cityId + '"] a').first();
        }
        showCalendarByRoom(firstRoom);
    }
}

/** * Room selector */$('[data-rooms-city] a').click(function () {
    showCalendarByRoom(this);
    return false;
});

function showCalendarByRoom(el) {
    var link = $(el).attr('href');
    var month = $('select[name="selected_month"]').val();
    var day = $('.selected-day').attr('data-day');
    var moveToDay = true;
    $('[data-content]').load(link + '?ajax=1&selected_month=' + encodeURIComponent(month) + '&selected_day=' + encodeURIComponent(day), function () {
        setDaysCarousel();
        lastNo = $('.days-carousel .active div').attr('data-no');
        if (moveToDay) {
            $('.days-carousel').trigger('to.owl.carousel', [lastNo - 1, 1, true]);
        }
    });
    // $('[data-content]').load(link + '?ajax=1', function () {
    //     setDaysCarousel();
    // });
    $('.selected-room').removeClass('selected-room');
    $(el).addClass('selected-room');
}

/** * Data selector */var lastNo = 1;
$('body').on('change', 'select[name="selected_month"]', function () {
    var day = '';
    showCalendarByData(day, false);
});
$('body').on('click', '[data-day]', function () {
    var day = $(this).attr('data-day');
    showCalendarByData(day, true);
});

function showCalendarByData(day, moveToDay) {
    lastNo = $('.days-carousel .active div').attr('data-no');
    var roomLink = $('.selected-room').attr('href');
    var month = $('select[name="selected_month"]').val();
    $('[data-content]').load(roomLink + '?ajax=1&selected_month=' + encodeURIComponent(month) + '&selected_day=' + encodeURIComponent(day), function () {
        setDaysCarousel();
        if (moveToDay) {
            $('.days-carousel').trigger('to.owl.carousel', [lastNo - 1, 1, true]);
        }
    });
}

$('body').on('click', '.day-next-month', function () {
    var mon = $('select[name="selected_month"] option:selected').next().val();
    if (mon != undefined) {
        $('select[name="selected_month"]').val(mon);
        $('select[name="selected_month"]').trigger('change');
    }
    return false;
});

/** * Reservation time selector */function setSelectedTimes() {
    $('.plus-time').removeClass('plus-time');
    $('.plus-time2').removeClass('plus-time2');
    var selectedTimes = [];
    $('.selected-time').each(function (i, el) {
        selectedTimes.push($(el).attr('data-time'));
    });
    if (selectedTimes.length == 0) {
        $('[data-reservation-error]').hide();
        $('[data-reservation-btn]').addClass('disabled');
        $('[data-reservation]').hide();
    } else {
        $('[data-reservation]').show();
        var month = $('select[name="selected_month"]').val();
        var day = $('.selected-day').attr('data-day');
        $.post('/api/checkReservation', {
            calendarId: $('.selected-room').attr('data-id'),
            selectedDate: month + '-' + day,
            selectedTimes: selectedTimes
        }, function (data) {
            if (data.status == 'success') {
                $('[data-reservation-error]').hide();
                $('[data-reservation-price]').text(data.price);
                $('[data-reservation-timeString]').text(data.timeString);
                $('[data-reservation-timeZone]').text(data.timeZone);
                $('[data-reservation-btn]').removeClass('disabled');
                $('[data-reservation-popup] input[name="data"]').val(data.selectedDate);
                $('[data-reservation-popup] input[name="time_from"]').val(data.time_from);
                $('[data-reservation-popup] input[name="time_to"]').val(data.time_to);
                $('[data-reservation-popup] input[name="calendar_id"]').val($('.selected-room').attr('data-id'));
                if ($('[data-reservation-popup] .players-notice').length > 0) {
                    $('[data-reservation-popup] .players-notice').html(data.extra_text);
                    $('[data-reservation-popup] [name="players"]').val('');
                }
                $('.selected-time').last().next('.calendar-time').addClass('plus-time');
                var time_cleanup = $('.selected-room').attr('data-time-cleanup');
                if(time_cleanup == "1") {
                    $('.selected-time').last().next('.calendar-time').next('.calendar-time').addClass('plus-time2');
                }
            } else {
                var errorHelp = $('[data-reservation-error-help]').html();
                $('[data-reservation-error]').show().html(data.errorString + ' ' + errorHelp);
                $('[data-reservation-price]').text(' - ');
                $('[data-reservation-timeString]').text(' - ');
                $('[data-reservation-timeZone]').text(' - ');
                $('[data-reservation-btn]').addClass('disabled');
            }
        });
    }
}

$('body').on('click', '[data-time]', function () {
    if ($(this).hasClass('busy-time')) {
        return false;
    }
    var selectedTimes = [];
    $('.selected-time').each(function (i, el) {
        selectedTimes.push($(el).attr('data-time'));
    });
    if (selectedTimes.length == 0) {
        $(this).toggleClass('selected-time');
        var nextTime = $('.selected-time').last().next('.calendar-time');
        if (!$(nextTime).hasClass('busy-time')) {
            $(nextTime).addClass('selected-time');
        }
    } else {
        $(this).toggleClass('selected-time');
    }
    setSelectedTimes();
});
$(window).resize(function () {
    var lastNo = $('.days-carousel .selected-day').attr('data-no');
    setDaysCarousel();
    $('.days-carousel').trigger('to.owl.carousel', [lastNo - 1, 1, true]);
});
$(document).ready(function () {
    setDaysCarousel();
});
/** * Reservation store */
$('body').on('click', '[data-reservation-btn]', function () {
    if (!$(this).hasClass('disabled')) {
        $("html, body").animate({
            scrollTop: 0
        }, 0);
        $('#reservationPopupModal').modal('show');
        var data = $('[data-calendar-data-string]').text().replace("d.", " d.");
        $('[data-reservation-popup-data]').text(data);
        var time = $('[data-reservation-timestring]').text();
        $('[data-reservation-popup-time]').text(time);
        var room = $('.selected-room').text();
        $('[data-reservation-popup-room]').text(room);
        var city = $('.selected-city').text();
        $('[data-reservation-popup-city]').text(city);
        var price = $('[data-reservation-price]').text();
        $('[data-reservation-popup-price]').text(price);
        $('[data-reservation-popup-price]').attr('data-reservation-popup-price', price);
        // Player fee
        if ($('[data-reservation-popup] [name="players"]').length > 0) {
            $('[data-reservation-popup] [name="players"]').trigger('change');
        }
        $('[data-reservation-popup] input[name="name"]').val('');
        var customerInfo = $('[data-reservation-popup] input[name="name"]').attr('data-customerInfo');
        if(customerInfo) {
            $('[data-reservation-popup] input[name="name"]').val(customerInfo);
        }
        $('[data-reservation-popup] input[name="phone"]').val('');
        var customerInfo = $('[data-reservation-popup] input[name="phone"]').attr('data-customerInfo');
        if(customerInfo) {
            $('[data-reservation-popup] input[name="phone"]').val(customerInfo);
        }
        $('[data-reservation-popup] input[name="email"]').val('');
        var customerInfo = $('[data-reservation-popup] input[name="email"]').attr('data-customerInfo');
        if(customerInfo) {
            $('[data-reservation-popup] input[name="email"]').val(customerInfo);
        }
        $('[data-reservation-popup] input[name="discount"]').val('');
        var customerInfo = $('[data-reservation-popup] input[name="discount"]').attr('data-customerInfo');
        if(customerInfo) {
            $('[data-reservation-popup] input[name="discount"]').val(customerInfo);
        }

        $('[data-reservation-popup] textarea[name="comment"]').val('');

        $('#reservationLogin input[type="text|email|password"], #reservationRegister input[type="text|email|password"]').val('');

        addDiscount(false);
        var customerLogged = $('#customerMenu').attr('data-customer-logged');
        if(customerLogged == undefined) {
            $('#customerMenu').show();
            $('#customerMenu').removeClass('opened');
            $('[data-reservation-popup]').hide();
            $('.customerMenu-collapse').collapse('hide');
            $('#customerMenu .box').removeClass('current');
            $('#reservationPopupModal').addClass('showMenu');
        }

    }
    return false;
});
$('body').on('click', '[data-customerMenu-guest]', function () {
    $('.customerMenu-collapse').collapse('hide');
    $('#customerMenu .box').removeClass('current');
    $(this).addClass('current');

    addDiscount(false);
    $('[data-reservation-popup]').show();
    $('#reservationPopupModal').removeClass('showMenu');
    // var height = $('[data-reservation-popup]').height() + 100;
    // $('[data-customerMenu-guest]').css('margin-bottom', height + 'px');
    // $('[data-reservation-popup]').css('margin-top', '-' + height + 'px');
    //$('[data-customerMenu-guest]').hide();
});
$('body').on('click', '[data-customerMenu]', function () {
    $('.customerMenu-collapse').collapse('hide');
    $('#customerMenu .box').removeClass('current');
    $(this).addClass('current');

    $('[data-reservation-popup]').hide();
    $('#reservationPopupModal').addClass('showMenu');
});
$('body').on('click', '[data-reservation-popup-discount]', function () {
    addDiscount(true);
    return false;
});
function addDiscount(isTrueDiscount) {
    $.post('/api/checkDiscount', $('[data-reservation-popup-discount]').closest('form').serialize(), function (data) {
        var discountField = $('[data-reservation-popup] input[name="discount"]').parent();
        $(discountField).find('div').html('');
        $(discountField).removeClass('input-errors').removeClass('input-success');
        if (data.status == 'success') {
            if(isTrueDiscount) {
                discountField.addClass('input-success');
                discountField.find('div').html('Nuolaida pritaikyta sėkmingai');
            }
            $('[data-reservation-popup-price]').html(data.total);
        } else {
            if(isTrueDiscount) {
                discountField.addClass('input-errors');
                discountField.find('div').html(data.errors);
            }
            var old = $('[data-reservation-popup-price]').attr('data-reservation-popup-price');
            $('[data-reservation-popup-price]').html(old);
        }
    });
}
$('body').on('click', '[data-reservation-popup-btn]', function () {
    var link = $('[data-reservation-form]').attr('action');
    $.post(link, $('[data-reservation-form]').serialize(), function (data) {
        if (data.status == 'success') {
            $('[data-reservation-popup-error]').hide();
            $('[data-reservation-popup] form').hide();
            $('[data-reservation-popup-success]').show();
            if(data.type == 0) {
                window.location.href = data.link;
            } else {
                $('<form action="' + data.link + '" method="POST">' + data.form + '</form>').appendTo('body').submit();
            }
        } else {
            var errors = [];
            $('[data-reservation-popup] .input-errors div').html('');
            $('[data-reservation-popup] .input-errors').removeClass('input-errors');
            $.each(data.errors, function (key, value) {
                if (value != undefined) {
                    var nameField = $('[data-reservation-form] input[name="name"]').parent();
                    var phoneField = $('[data-reservation-form] input[name="phone"]').parent();
                    var emailField = $('[data-reservation-form] input[name="email"]').parent();
                    var rulesField = $('[data-reservation-form] input[name="rules"]').parent();
                    var discountField = $('[data-reservation-form] input[name="discount"]').parent();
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
                    } else if (value.indexOf("kodas") > 0) {
                        discountField.addClass('input-errors');
                        discountField.find('div').html(value);
                    } else {
                        errors.push(value);
                    }
                    $('.btn-box').css('bottom', '-5px');
                }
            });
            var errorsList = errors.join(" <br> ");
            if (errorsList != '') {
                $('[data-reservation-popup-error]').show().html(errorsList);
                $('.btn-box').css('bottom', '-5px');
            } else {
                $('[data-reservation-popup-error]').hide();
            }
        }
    });
    return false;
});

$(document).ready(function () {
    // Players fee
    if ($('[data-reservation-popup] input[name="players"]').length) {

        $('[data-reservation-popup] input[name="players"]').change(function(event){

            $.post("/api/checkPlayerFee", $(this).closest('form').serialize(), function(data) {
                // if (data.fee > 0) {
                //     var total = 0;
                //     var playersPrice = data.fee;
                //     var originalPrice = parseFloat($('#reservation-price-target').attr('data-reservation-popup-price'));
                //     total = playersPrice + originalPrice;
                //     $('#reservation-price-target').text(total.toFixed(2) + ' EUR');
                // } else {
                //     var attributePrice = $('[data-reservation-popup-price]').attr('data-reservation-popup-price');
                //     $('[data-reservation-popup-price]').text(attributePrice);
                // }
                $('[data-reservation-popup-price]').html(data.total);
            });

        });
    }

    function inputLabel() {
        if ($(this).val() != "") {
            $(this).parent().find('label').hide();
        } else {
            $(this).parent().find('label').show();
        }
    }
    $('body').on('keyup change', '#customerReservationInvitations input[type="text"], #customerMenuRegister input', inputLabel);
    $(".reservation-popup .input-label input, .reservation-popup  .input-label textarea").keyup(inputLabel);
    $(".reservation-popup  .input-label input, .reservation-popup  .input-label textarea, .reservation-popup  .input-label select").change(inputLabel);
    $(".checkbox").click(function () {
        var key = $(this).attr('data-checkbox');
        setCheckbox($(this), key);
        if(key == 2) {
            $('.invoice-notice').toggle();
        }
    });
    $("[data-checkbox-label]").click(function () {
        var key = $(this).attr('data-checkbox-label');
        setCheckbox($('[data-checkbox="' + key + '"]'), key);
        if(key == 2) {
            $('.invoice-notice').toggle();
        }
    });

    function setCheckbox(checkbox, key) {
        $(checkbox).toggleClass('checked');
        if (!$(checkbox).hasClass('checked')) {
            $('[data-checkbox-key="' + key + '"]').removeAttr('checked');
        } else {
            $('[data-checkbox-key="' + key + '"]').attr('checked', 'checked');
        }
    }
});
/** * Reservation cancel */
$('[data-reservation-cancel] .btn').click(function () {
    $('#rulesReservationCancel').modal('show');
    return false;
});
$('[data-reservation-cancel-btn]').click(function () {
    $('[data-reservation-cancel]').submit();
});

/*payments click*/
$('.payments label').click(function () {
    var isChecked = $(this).hasClass('checked');
    $('.payments label').removeClass('checked');
    if(!isChecked) {
        $(this).addClass('checked');
    }
});