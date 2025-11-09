<?php

namespace Tests\Unit;

use App\Calendar;
use App\CalendarsPrice;
use App\CalendarsPriceHelper;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CalendarsPriceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @param $calendarId
     * @param $prices
     * @param $expected
     *
     * @throws \Exception
     *
     * @dataProvider setCalendarPricesProvider
     */
    public function setCalendarPrices($calendarId, $prices, $expected) {
        if($calendarId) {
            factory(Calendar::class)->create(['id' => 1]);
            factory(CalendarsPrice::class)->create(['calendar_id' => $calendarId, 'data' => '2018-01-01', 'time' => '08:00']);
        }
        $calendarPrice = new CalendarsPriceHelper();
        $result = $calendarPrice->setCalendarPrices($calendarId, $prices, '2018-01-01');
        if($expected) {
            $this->assertEquals($expected, CalendarsPrice::count());
        } else {
            $this->assertNull($result);
        }
    }

    function setCalendarPricesProvider() {
        return [
            'no calendar' => [null, null, null],
            'calendar prices exits' => [1, ['08:00' => 7],  1],
            'calendar prices no exits' => [1, ['09:00' => 20],  2],
        ];
    }

    /**
     * @param $calendarId
     * @param $data
     * @param $time
     * @param $expected
     *
     * @throws \Exception
     *
     * @dataProvider getCalendarTimePriceProvider
     */
    public function getCalendarTimePrice($calendarId, $data, $time, $expected) {
        if($calendarId) {
            factory(Calendar::class)->create(['id' => 1]);
            factory(CalendarsPrice::class)->create([
                'calendar_id' => $calendarId,
                'data' => null,
                'time' => '09:00',
                'price' => 20
            ]);
            factory(CalendarsPrice::class)->create([
                'calendar_id' => $calendarId,
                'data' => '2018-01-01',
                'time' => '09:00',
                'price' => 40
            ]);
        }
        $calendarPrice = new CalendarsPriceHelper();
        $result = $calendarPrice->getCalendarTimePrice($calendarId, $data, $time);
        $this->assertEquals($expected, $result);
    }

    function getCalendarTimePriceProvider() {
        return [
            'no calendar' => [null, null, null],
            'no price' => [1, '2018-01-01', '10:00', null],
            'special price' => [1, '2018-01-02', '09:00',  20],
            'normal price' => [1, '2018-01-01', '09:00',  40]
        ];
    }
}
