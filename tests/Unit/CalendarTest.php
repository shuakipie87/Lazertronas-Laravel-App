<?php

namespace Tests\Unit;

use App\Calendar;
use App\CalendarHelper;
use App\Category;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CalendarTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     * @param string $link
     * @param int|null $expected
     * @throws \Exception
     *
     * @dataProvider getCurrentProvider
     */
    public function getCurrentTest($link, $expected)
    {
        $category_slug = 'calendars';
        $slug = 'calendar-slug';

        factory(Category::class)->create(['id' => Calendar::CATEGORY_ID, 'slug' => $category_slug]);
        factory(Calendar::class)->create(['id' => 1, 'slug' => $slug]);

        $request = \Mockery::mock(\Symfony\Component\HttpFoundation\Request::class);
        $request->shouldReceive('segments')->andReturn((empty($link)) ? [] : explode('/', $link));
        $request->shouldReceive('is')->with($link . '*')
            ->andReturn((\Illuminate\Support\Str::is($link . '*', $link)) ? true : false);

        $calendarHelper = new CalendarHelper();
        $current = $calendarHelper->getCurrent($request);

        $this->assertEquals($expected, (empty($expected))?$current:$current->id);
    }

    /**
     * @return array
     */
    function getCurrentProvider() {
        return [
            'calendar link ok' => ['calendars/calendar-slug', 1],
            'calendar link without category' => ['calendar-slug', null],
            'calendar link no exits' => ['calendars999', null],
            'slug null' => [null, null],
        ];
    }

    /**
     * @test
     *
     * @param string|null $ip
     * @param string|null $expected
     *
     * @throws \Exception
     *
     * @dataProvider getClientCityByIpProvider
     */
    public function getClientCityByIp($ip, $expected)
    {
        $_SERVER['REMOTE_ADDR'] = $ip;
        $calendarHelper = new CalendarHelper();
        $city = $calendarHelper->getClientCityByIp();
        $this->assertEquals($expected, $city);
    }

    /**
     * @return array
     */
    function getClientCityByIpProvider() {
        return [
            'city exits' => ['62.80.225.138', 'Šiauliai'],
            'no IP' => ['62', null],
        ];
    }

    /**
     * @test
     *
     * @param string|null $city
     * @param string|null $expected
     *
     * @throws \Exception
     *
     * @dataProvider getCalendarByCityProvider
     */
    public function getCalendarsByCity($city, $expected)
    {
        factory(Calendar::class)->create(['id' => 1, 'city' => 1]);
        factory(Calendar::class)->create(['id' => 2, 'city' => 3]);
        $calendarHelper = new CalendarHelper();
        $calendar = $calendarHelper->getCalendarsByCity($city);
        $this->assertEquals($expected, (empty($expected))?$calendar:$calendar->first()->id);
    }

    /**
     * @return array
     */
    function getCalendarByCityProvider() {
        return [
            'city exits' => ['Šiauliai', 2],
            'city exits, no calendar' => ['Vilnius', 1],
            'city no exits' => ['London', 1]
        ];
    }

    /**
     * @test
     *
     * @throws \Exception
     */
    public function getCities()
    {
        factory(Calendar::class)->create(['id' => 1, 'city' => 3]);
        $calendarHelper = new CalendarHelper();
        $cities = $calendarHelper->getCities();
        $this->assertGreaterThan(1, count($cities));
        $this->assertEquals(3, $cities[3]['id']);
        $this->assertEquals(1, count($cities[3]['calendars']));
    }

    /**
     * @test
     *
     * @param array|null $calendars
     * @param string|null $expected
     *
     * @throws \Exception
     *
     * @dataProvider getCalendarsLayoutColsProvider
     */
    public function getCalendarsLayoutCols($calendars, $expected)
    {
        $calendarHelper = new CalendarHelper();
        if($calendars) {
            $calendarCols = $calendarHelper->getCalendarsLayoutCols($calendars);
        } else {
            $calendarCols = $calendarHelper->getCalendarsLayoutCols();
        }
        $this->assertEquals($expected, $calendarCols);
    }

    /**
     * @return array
     */
    function getCalendarsLayoutColsProvider() {
        return [
            'no calendars' => [null, 'col-sm-2'],
            '0 calendars' => [[], 'col-sm-2'],
            '1 calendar' => [['cal 1'], 'col-sm-12'],
            '3 calendars' => [['cal 1', 'cal 2', 'cal 3'], 'col-sm-4']
        ];
    }

    /**
     * @test
     *
     * @param string $dataNow
     * @param int $showMonths
     * @param array $expected
     *
     * @dataProvider getCalendarMonthsProvider
     *
     * @throws \Exception
     */
    public function testGetCalendarMonths($dataNow, $showMonths, $expected)
    {
        $CalendarHelper = new CalendarHelper($dataNow);
        $result = $CalendarHelper->getCalendarMonths($showMonths);
        $this->assertEquals($expected, $result);
    }

    /**
     * @return array
     */
    public function getCalendarMonthsProvider() {
        return [
            'now' => [
                null,
                1,
                [date('Y-m') => Calendar::MONTHS_NAMES[date('n')].', '.date('Y')]
            ],
            '2018-12' => [
                '2018-12-20 00:00',
                3,
                [
                    '2018-12' => Calendar::MONTHS_NAMES[12].', 2018',
                    '2019-01' => Calendar::MONTHS_NAMES[1].', 2019',
                    '2019-02' => Calendar::MONTHS_NAMES[2].', 2019'
                ]
            ],
            '2018-01' => [
                '2018-01-30 00:00',
                2,
                ['2018-01' => Calendar::MONTHS_NAMES[1].', 2018', '2018-02' => Calendar::MONTHS_NAMES[2].', 2018']
            ]
        ];
    }

    /**
     * @test
     *
     * @dataProvider getCalendarDaysProvider
     *
     * @throws \Exception
     */
    public function getCalendarDays($dataNow, $selectedData, $expected) {
        $CalendarHelper = new CalendarHelper($dataNow, $selectedData);
        $result = $CalendarHelper->getCalendarDays();
        $this->assertEquals($expected, $result);
    }

    public function getCalendarDaysProvider() {
        return [
            'now' => [
                null,
                date('Y-n-d H:i'),
                [
                    'first' => date('d'),
                    'last' => date('d', strtotime('last day of this month')),
                    'weekday' => date('N')
                ]
            ],
            '2018-12-20' => ['2018-12-20 00:00', '2018-12-01 00:00', ['first' => '20', 'last' =>  31, 'weekday' => 4]],
            '2018-12-20 next month' => ['2018-12-20 00:00', '2019-1-1 00:00', ['first' => '01', 'last' => 31, 'weekday' => 2]],
            '2018-01-30 next month' => ['2018-01-30 00:00', '2018-2-1 00:00', ['first' => '01', 'last' =>  28, 'weekday' => 4]]
        ];
    }

    /**
     * @test
     *
     * @dataProvider getCalendarTimesProvider
     *
     * @throws \Exception
     */
    public function getCalendarTimes($dataNow, $selectedData, $expected, $expectedLast, $expectedBusy, $expectedLastBusy) {
        $CalendarHelper = new CalendarHelper($dataNow, $selectedData);
        $result = $CalendarHelper->getCalendarTimes(1);
        $this->assertEquals($expected, $result[0]['data']);
        $this->assertEquals($expectedLast, last($result)['data']);

        $this->assertEquals($expectedBusy, $result[0]['busy']);
        $this->assertEquals($expectedLastBusy, last($result)['busy']);
    }

    public function getCalendarTimesProvider() {
        return [
            'new day' => [null, null, '08 : 00', '00 : 00', true, false],
            '2018-08-01 14:00' => ['2018-08-01 14:00', '2018-08-01 14:00', '08 : 00', '00 : 00', true, false],
            '2018-08-01 06:00' => ['2018-08-01 06:00', '2018-08-01 06:00', '08 : 00', '00 : 00', false, false]
        ];
    }

    /**
     * @test
     *
     * @throws \Exception
     *
     * @dataProvider setSelectedDataProvider
     */
    public function setSelectedData($dataNow, $selectedMonth, $selectedDay, $expected) {
        $calendarHelper = new CalendarHelper($dataNow);
        $request = \Mockery::mock(\Symfony\Component\HttpFoundation\Request::class);
        $request->shouldReceive('input')->with('selected_month')->andReturn($selectedMonth);
        $request->shouldReceive('input')->with('selected_day')->andReturn($selectedDay);
        $calendarHelper->setSelectedData($request);
        $result = $calendarHelper->getSelectedDataInfo();
        $this->assertEquals($expected, $result['f']);

    }

    public function setSelectedDataProvider() {
        return [
            'data now' => [null, null, null, date('Y-m-d H:i')],
            'this month, no day' => ['2018-08-05 14:00', '2018-08', null, '2018-08-'.date('d H:i')],
            'this month, today' => [date('Y-m-d H:i'), date('Y-m'), date('d'), date('Y-m-d H:i')],
            'this month, not today' => ['2018-08-05 14:00', '2018-08', 4, '2018-08-04 00:00'],
            'other month, no day' => ['2018-08-05 14:00', '2018-09', null, '2018-09-01 00:00'],
            'other month, day' => ['2018-08-05 14:00', '2018-09', 1, '2018-09-01 00:00']
        ];
    }
}
