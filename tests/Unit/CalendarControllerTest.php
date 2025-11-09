<?php

namespace Tests\Unit;

use App\Calendar;
use App\Http\Controllers\CalendarController;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CalendarControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     */
    public function storeTest()
    {
        $calendarController = new CalendarController();
        $request = \Mockery::mock(\App\Http\Requests\CalendarRequest::class);
        $request->shouldReceive('all')->andReturn(['name' => 'test name']);
        $request->shouldReceive('input')->with('slug')->andReturn('test-slugs');
        $request->shouldReceive('input')->with('prices')->andReturn([]);
        $calendarController->store($request);
        $this->assertDatabaseHas('calendars', ['name' => 'test name']);
    }

    /**
     * @test
     */
    public function updateTest()
    {
        $calendarId = 7;
        $expected = 'test name';
        factory(Calendar::class)->create(['id' => $calendarId]);
        $calendarController = new CalendarController();
        $request = \Mockery::mock(\App\Http\Requests\CalendarRequest::class);
        $request->shouldReceive('all')->andReturn(['name' => $expected]);
        $request->shouldReceive('input')->with('slug')->andReturn('test-slug');
        $request->shouldReceive('input')->with('prices')->andReturn([]);
        $calendarController->update($calendarId, $request);
        $this->assertDatabaseHas('calendars', ['name' => $expected]);
    }

    /**
     * @test
     */
    public function destroyTest()
    {
        $calendarId = 7;
        factory(calendar::class)->create(['id' => $calendarId]);
        $calendarController = new CalendarController();
        $this->assertDatabaseHas('calendars', ['id' => $calendarId]);
        $calendarController->destroy($calendarId);
        $this->assertDatabaseMissing('calendars', ['id' => $calendarId]);
    }
}
