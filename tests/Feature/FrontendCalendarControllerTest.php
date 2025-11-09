<?php

namespace Tests\Feature;

use App\Calendar;
use App\Category;
use App\Reservation;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class FrontendCalendarControllerTest extends TestCase
{
    use RefreshDatabase, WithoutMiddleware;

    /**
     * setUp
     */
    public function setUp()
    {
        parent::setUp();

        factory(Category::class)->create(['id' => 1]);
        factory(Category::class)->create(['id' => 2, 'slug' => 'search-page']);
        factory(Category::class)->create(['id' => 4]);
        factory(Category::class)->create(['id' => 100, 'slug' => 'link']);
    }

    /**
     * @test
     *
     * @param $calendarId
     * @param $selectedDate
     * @param $selectedTimes
     * @param $expectedStatusMessage
     * @param $expectedErrors
     *
     * @dataProvider checkReservationTimeProvider
     */
    public function checkReservationTimeTest($calendarId, $selectedDate, $selectedTimes, $expectedStatusMessage, $expectedErrors)
    {
        if($calendarId == 1) {
            factory(Calendar::class)->create(['id' => $calendarId]);
        }
        if($expectedErrors == 'validationHasFreeTime') {
            factory(Reservation::class)->create(
                [
                    'calendar_id' => 1,
                    'data' => $selectedDate,
                    'time_from' => $selectedTimes[0],
                    'time_to' => '13:00',
                    'status' => Reservation::STATUS_PAID
                ]
            );
        }
        $response = $this->post(
            '/api/checkReservation',
            ['calendarId' => $calendarId, 'selectedDate' => $selectedDate, 'selectedTimes'=>$selectedTimes]
        );
        if(!empty($expectedErrors)) {
            $json = ['status' => $expectedStatusMessage, 'errors' => $expectedErrors];
        } else {
            $json = [
                'status' => $expectedStatusMessage,
                'timeString' => '09:00-10:00'
            ];
        }
        $response->assertStatus(200)->assertJson($json);
    }

    /**
     * @return array
     *
     */
    public function checkReservationTimeProvider() {
        return [
            'ok' => [1, '2018-08-01', ['09:00', '09:30'], 'success', null],
            'validationFields' => [1, null, ['09:00', '09:30'], 'failed', 'validationFields'],
            'validationTimesCount' => [1, '2018-08-01', ['09:00'], 'failed', 'validationTimesCount'],
            'validationHasFreeTime' => [1, '2018-08-01', ['09:00', '09:30'], 'failed', 'validationHasFreeTime']
        ];
    }

    /**
     * @test
     *
     * @dataProvider storeReservationProvider
     */
    public function storeReservation($data, $expectedStatus){
        Mail::fake();
        if(isset($data['calendar_id'])) {
            factory(Calendar::class)->create(['id' => $data['calendar_id']]);
            if($expectedStatus == 'failed') {
                factory(Reservation::class)->create(['data' => '2018-08-01', 'time_from' => '09:00', 'time_to' => '10:00', 'status' => 1]);
            }
        }
        $response = $this->post(
            '/api/storeReservation', $data
        );
        $json = ['status' => $expectedStatus];
        $response->assertStatus(200)->assertJson($json);
    }

    public function storeReservationProvider() {
        $data = [
            'name' => 'Name',
            'phone' => '+37062147322',
            'email' => 'test@email.lt',
            'rules' => '1',
            'payment_id' => 0,
            'players' => 3
        ];
        $dataTimes = [
            'calendar_id' => 1,
            'data' => '2018-08-01',
            'time_from' => '08:00',
            'time_to' => '10:00'
        ];
        return [
            'fields validation errors' => [[], 'failed'],
            'time validation errors' => [$data, 'failed'],
            'time already reserved' => [array_merge($data, $dataTimes), 'failed'],
            'ok' => [array_merge($data, $dataTimes), 'success']
        ];
    }
}
