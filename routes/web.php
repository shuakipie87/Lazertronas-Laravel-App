<?php
//set current location
$categoryHelper = new App\CategoryHelper();

Route::group(['namespace' => 'Frontend'], function () use ($categoryHelper) {

    Route::get('/cron/reminders', 'CronController@sendReminders');
    Route::get('/cron/cancelReservation', 'CronController@autoCancelReservation');
    Route::get('/cron/invitations', 'CronController@sendInvitations');
    Route::get('/cron/dayAfterReservation', 'CronController@dayAfterReservation');
    Route::get('/cron/monBeforeAffiliateExpires', 'CronController@monBeforeAffiliateExpires');
    Route::get('/cron/closeAff', 'CronController@closeAff');
    Route::get('/cron/getBlogs', 'CronController@getBlogs');

    Route::post(($categoryHelper->getUrlByLang(2))?$categoryHelper->getUrlByLang(2):'/post/search', 'IndexController@search');
    Route::post('/post/contact', 'IndexController@contact');

    Route::group(['prefix' => '/customer'], function () {
        Route::post('form/login', 'CustomerController@loginStore');
        Route::post('form/register', 'CustomerController@registerStore');
        Route::post('form/profile', 'CustomerController@profileStore');
        Route::post('form/reminder', 'CustomerController@reminderStore');
        Route::post('form/resetStore', 'CustomerController@resetStore');
        Route::post('form/reservationCancel', 'CustomerController@reservationCancel');
        Route::post('form/reservationInvitation', 'CustomerController@reservationInvitation');
        Route::get('form/createAffiliate', 'CustomerController@createAffiliate');
        Route::post('form/shareAffiliate', 'CustomerController@shareAffiliate');
    });
    Route::get('/api/reservationInvitationView/{id}', 'CustomerController@reservationInvitationView');
    Route::post('/api/reservationInvitationCancel', 'CustomerController@reservationInvitationCancel');

    Route::post('/api/checkReservation', 'CalendarController@checkReservationTime');
    Route::post('/api/storeReservation', 'CalendarController@storeReservation');
    Route::post('/api/cancelReservation', 'CalendarController@cancelReservation');
    Route::post('/api/checkDiscount', 'CalendarController@checkDiscount');
    Route::post('/api/checkPlayerFee', 'CalendarController@checkPlayerFee');
    Route::post('/api/storeGift', 'GiftController@store');

    Route::get('/order/success/{id}', 'CalendarController@orderSuccess');
    Route::get('/order/cancel/{id}', 'CalendarController@orderCancel');
    Route::match(['get', 'post'], '/order/callback', 'CalendarController@paymentProviderCallback')->name('artme.paysera.callback');

    Route::get('/gift/success/{id}', 'GiftController@orderSuccess');
    Route::get('/gift/cancel/{id}', 'GiftController@orderCancel');
    Route::match(['get', 'post'], '/gift/callback', 'GiftController@paymentProviderCallback')->name('artme.paysera.gift.callback');

    Route::get('/{any}/{any2}/{any3}/{any4}/{any5}/{any6}/{any7}/{any8}', 'IndexController@index');
    Route::get('/{any}/{any2}/{any3}/{any4}/{any5}/{any6}/{any7}', 'IndexController@index');
    Route::get('/{any}/{any2}/{any3}/{any4}/{any5}/{any6}', 'IndexController@index');
    Route::get('/{any}/{any2}/{any3}/{any4}/{any5}', 'IndexController@index');
    Route::get('/{any}/{any2}/{any3}/{any4}', 'IndexController@index');
    Route::get('/{any}/{any2}/{any3}', 'IndexController@index');
    Route::get('/{any}/{any2}', 'IndexController@index');
    Route::get('/{any}', 'IndexController@index');
    Route::get('/', 'IndexController@index');
});
