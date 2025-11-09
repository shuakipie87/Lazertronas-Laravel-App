<?php

namespace Tests\Unit;

use App\Calendar;
use App\Reservation;
use App\Http\Controllers\ReservationController;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ReservationControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     */
    public function storeTest()
    {
        factory(Calendar::class)->create(['id' => 1]);
        $ReservationController = new ReservationController();
        $request = \Mockery::mock(\App\Http\Requests\ReservationRequest::class);
        $request->shouldReceive('all')->andReturn(['calendar_id' => '1', 'data' => '2018-05-01', 'time_from' => '13:00', 'time_to' => '13:30']);
        $request->shouldReceive('input')->with('time_to')->andReturn('20:00');
        $request->shouldReceive('input')->with('status')->andReturn(1);
        $ReservationController->store($request);
        $this->assertDatabaseHas('calendars_reservations', ['calendar_id' => 1]);
    }

    /**
     * @test
     */
    public function updateTest()
    {
        $ReservationId = 7;
        factory(Reservation::class)->create(['id' => $ReservationId]);
        $ReservationController = new ReservationController();
        $request = \Mockery::mock(\App\Http\Requests\ReservationRequest::class);
        $request->shouldReceive('all')->andReturn(['calendar_id' => '1', 'data' => '2018-05-01', 'time_from' => '13:00:00', 'time_to' => '13:30:00']);
        $request->shouldReceive('input')->with('status')->andReturn(1);
        $request->shouldReceive('input')->with('invoice')->andReturn(1);
        $request->shouldReceive('input')->with('time_to')->andReturn('20:00');
        $ReservationController->update($ReservationId, $request);
        $this->assertDatabaseHas('calendars_reservations', ['calendar_id' => 1]);
    }

    /**
     * @test
     */
    public function destroyTest()
    {
        $ReservationId = 7;
        factory(Reservation::class)->create(['id' => $ReservationId]);
        $ReservationController = new ReservationController();
        $this->assertDatabaseHas('calendars_reservations', ['id' => $ReservationId]);
        $ReservationController->destroy($ReservationId);
        $this->assertDatabaseMissing('calendars_reservations', ['id' => $ReservationId]);
    }
}
