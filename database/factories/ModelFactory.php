<?php

/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| Here you may define all of your model factories. Model factories give
| you a convenient way to create models for testing and seeding your
| database. Just tell the factory how a default model should look.
|
*/

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Category::class, function (Faker\Generator $faker) {
    return [
        'slug' => $faker->slug,
        'name' => $faker->name,
        'priority' => 1
    ];
});
$factory->define(App\Tran::class, function (Faker\Generator $faker) {
    return [
        'lang' => 'en',
        'item_module' => 'category',
        'item_id' => 0,
        'item_field' => 'name',
        'body' => $faker->name
    ];
});
$factory->define(App\Setting::class, function (Faker\Generator $faker) {
    return [
        'key' => $faker->name,
        'name' => $faker->name,
        'body' => $faker->name
    ];
});
$factory->define(App\Admin::class, function (Faker\Generator $faker) {
    return [
        'name' => $faker->name,
        'email' => $faker->email,
        'password' => $faker->password
    ];
});

$factory->define(App\Plugin::class, function (Faker\Generator $faker) {
    return [
        'id' => 1,
        'name' => $faker->name,
        'slug' => 'Calendar'
    ];
});
$factory->define(App\Calendar::class, function (Faker\Generator $faker) {
    return [
        'name' => $faker->name,
        'city' => 1
    ];
});
$factory->define(App\CalendarsPrice::class, function (Faker\Generator $faker) {
    return [
        'calendar_id' => 1,
        'data' => '2018-01-01'
    ];
});
$factory->define(App\Reservation::class, function (Faker\Generator $faker) {
    return [
        'calendar_id' => 1,
        'data' => '2018-01-01',
        'time_from' => '13:00',
        'time_to' => '13:30'
    ];
});
$factory->define(App\Discount::class, function (Faker\Generator $faker) {
    return [
        'code' => $faker->name
    ];
});
$factory->define(App\Gift::class, function (Faker\Generator $faker) {
    return [
        'name' => $faker->name
    ];
});
$factory->define(App\GiftsInfo::class, function (Faker\Generator $faker) {
    return [
        'name' => $faker->name
    ];
});