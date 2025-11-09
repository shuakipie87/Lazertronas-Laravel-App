<?php

Route::get('/', 'AdminController@show');
Route::post('login', 'AdminController@login');
Route::get('logout', 'AdminController@logout');

Route::group(['middleware' => 'admin'], function () {
    Route::get('app', 'AppController@index');

    //base
    Route::resource('user', 'AdminController');
    Route::resource('category', 'CategoryController');
    Route::get('category/create/{id}', 'CategoryController@create');
    Route::post('category/store/{id}', 'CategoryController@store');
    Route::get('category/up/{id}', 'CategoryController@up');
    Route::get('category/down/{id}', 'CategoryController@down');
    Route::get('translate', 'AppController@translate');
    Route::resource('setting', 'SettingController')->except('show');

    //plugins
    Route::resource('calendar', 'CalendarController');
    Route::get('calendar/up/{id}', 'CalendarController@up');
    Route::get('calendar/down/{id}', 'CalendarController@down');
    Route::get('googleCalendars', 'CalendarController@show');
    Route::get('googleMap/import/{reservationId}', 'GoogleMapController@importReservation');
    Route::get('showReservations', 'GoogleMapController@showReservations');
    Route::resource('customer', 'CustomerController');

    Route::resource('calendarSpecial', 'CalendarSpecialPricesController');
    Route::get('calendarSpecial/index/{id}', 'CalendarSpecialPricesController@index');
    Route::get('calendarSpecial/create/{id}', 'CalendarSpecialPricesController@create');

    Route::resource('reservation', 'ReservationController');
    Route::resource('discount', 'DiscountController');
    Route::resource('gift', 'GiftController');
    Route::get('gift/orders/{id}', 'GiftController@orders');
    Route::get('gift/up/{id}', 'GiftController@up');
    Route::get('gift/down/{id}', 'GiftController@down');

    Route::resource('duk', 'DukController');
    Route::get('duk/up/{id}', 'DukController@up');
    Route::get('duk/down/{id}', 'DukController@down');
    
    Route::resource('manufacturer', 'ManufacturerController');

    Route::resource('product', 'ProductController');
    Route::get('product/up/{id}', 'ProductController@up');
    Route::get('product/down/{id}', 'ProductController@down');
    Route::get('product/removeImage/{id}', 'ProductController@removeImage');
    
    Route::resource('blog', 'BlogController');
});

//texteditor images uploader
/*Route::post('uploader',
    function ($slug = "images")
    {
        if (Request::hasFile('file')) {
            $name = Request::file('file')->getClientOriginalName();
            if (!File::exists(base_path() . '/public/uploads/' . $name)) {
                Request::file('file')->move(base_path() . '/public/uploads/', $name);
            }
            // Generate response.
            $response = new StdClass;
            $response->link = Request::root() . "/uploads/" . $name;
        }
        echo stripslashes(json_encode($response));
        exit();
    }
);

//edit priority
Route::post('priority',
    function ()
    {
        $plugin = Request::input('plugin');
        $items = explode("|", Request::input('priority'));
        $w = 1;
        foreach ($items as $one) {
            if ($one > 0) {
                $item = $plugin::find($one);
                $item->priority = $w;
                $item->save();
                $w++;
            }

        }
        exit();
    }
);*/