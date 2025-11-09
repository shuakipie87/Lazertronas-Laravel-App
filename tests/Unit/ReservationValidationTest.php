<?php

namespace Tests\Unit;

use App\Calendar;
use App\Reservation;
use App\ReservationHelper;
use App\ReservationValidation;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Mail;

/**
 * Class CategoryTest
 * @package Tests\Unit
 */
class ReservationValidationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @param $calendarId
     * @param $selectedDate
     * @param $selectedTimes
     * @param $expected
     *
     * @throws \Exception
     *
     * @dataProvider validationFieldsProvider
     */
    public function validationFields($calendarId, $selectedDate, $selectedTimes, $expected) {
        if($calendarId == 1) {
            factory(Calendar::class)->create(['id' => $calendarId]);
        }
        $reservationHelper = new ReservationValidation();
        $result = $reservationHelper->validationFields($calendarId, $selectedDate, $selectedTimes);
        $this->assertEquals($expected, $result);
    }

    public function validationFieldsProvider() {
        return [
            'all null' => [null, null, null, false],
            'data wrong format' => [1, '2018', ['09:00'], false],
            'one time wrong format' => [1, '2018-08-01', ['09:00', '7'], false],
            'all OK' => [1, '2018-08-01', ['09:00', '09:30'], true],
            'calendar not exits' => [2, '2018-08-01', ['09:00', '09:30'], false]
        ];
    }

    /**
     * @test
     *
     * @param $selectedTimes
     * @param $expected
     *
     * @throws \Exception
     *
     * @dataProvider validationTimesCountProvider
     */
    public function validationTimesCount($selectedTimes, $expected) {
        $reservationHelper = new ReservationValidation();
        $result = $reservationHelper->validationTimesCount('2018-08-01', $selectedTimes);
        $this->assertEquals($expected, $result);
    }

    /**
     * @return array
     */
    public function validationTimesCountProvider() {
        return [
            '1 time selected' => [['08:30'], false],
            '2 times selected' => [['08:30', '09:00'], true]
        ];
    }

    /**
     * @test
     *
     * @throws \Exception
     *
     * @dataProvider validationTimesIntervalProvider
     */
    public function validationTimesInterval($selectedTimes, $expected) {
        $reservationHelper = new ReservationValidation();
        $result = $reservationHelper->validationTimesInterval('2018-08-01', $selectedTimes);
        $this->assertEquals($expected, $result);
    }

    public function validationTimesIntervalProvider() {
        return [
            '2 times selected, but with breaks' => [['08:30', '09:30'], false],
            '3 times selected' => [['08:30', '09:00', '09:30'], true],
            '3 times selected without order' => [['09:30', '09:00', '08:30'], true],
            '3 times selected without order, but with breaks' => [['09:30', '08:00', '08:30'], false],
        ];
    }
    /**
     * @test
     *
     * @param $selectedTimes
     * @param $otherReservationTime
     * @param $expected
     *
     * @throws \Exception
     *
     * @dataProvider validationHasFreeTimeAfterProvider
     */
    public function validationHasFreeTime($selectedData, $selectedTimes, $otherReservationTime, $expected) {
        $reservationHelper = new ReservationValidation();
        if(!empty($otherReservationTime)) {
            factory(Calendar::class)->create(['id' => 1]);
            factory(Reservation::class)->create(
                [
                    'data' => '2018-08-01',
                    'time_from' => $otherReservationTime,
                    'time_to' => '13:00',
                    'status' => Reservation::STATUS_PAID
                ]
            );
        }
        $result = $reservationHelper->validationHasFreeTime(1,$selectedData, $selectedTimes);
        $this->assertEquals($expected, $result);
    }

    /**
     * @return array
     */
    public function validationHasFreeTimeAfterProvider() {
        return [
            //'end of the day. left 0 time left' => ['2018-08-01', ['23:30', '00:00'], null, false],
            //'end of the day. left 0.5 time left' => ['2018-08-01', ['23:00', '23:30'], null, false],
            'time reserved. left 0 time left' => ['2018-08-01',['08:30', '09:00'], '09:30', false],
            'time reserved. left 0.5 time left' => ['2018-08-01', ['08:30', '09:00'], '10:00', false],
            'time reserved. time middle' => ['2018-08-01', ['08:30', '14:00'], '10:00', false],
            'ok. no reservation' => ['2018-08-01', ['22:00', '22:30'], null, true],
            'ok. has reservation' => ['2018-08-01', ['08:30', '09:00'], '11:00', true],
            'time already reserved' => ['2018-08-01', ['08:30', '09:00'], '08:00', false],
            'time already reserved, other day' => ['2018-08-02', ['08:30', '09:00'], '08:00', true],
        ];
    }

    /**
     * @test
     *
     * @param $selectedData
     * @param $selectedTimes
     * @param $expected
     * @throws \Exception
     *
     * @dataProvider validationWeekdaysProvider
     */
    public function validationWeekdays($selectedData, $selectedTimes, $expected) {
        factory(Calendar::class)->create(['id' => 1, 'time_for_cleanup' => 1]);
        $reservationHelper = new ReservationValidation();
        if(!empty($otherReservationTime)) {
            factory(Reservation::class)->create(
                [
                    'data' => '2018-08-26',
                    'time_from' => '08:00',
                    'time_to' => '10:00',
                    'status' => Reservation::STATUS_PAID,
                    'calendar_id' => 1
                ]
            );
        }
        $result = $reservationHelper->validationWeekdays(1, $selectedData, $selectedTimes);
        $this->assertEquals($expected, $result);
    }

    public function validationWeekdaysProvider() {
        return [
            'no weekday' => ['2018-08-20', ['14:30', '18:00'], true],
            'weekday bad' => ['2018-08-25', ['14:30', '16:00'], false],
            'weekday good' => ['2018-08-25', ['14:00', '16:00'], true]
        ];
    }
}
