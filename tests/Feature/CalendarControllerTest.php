<?php

namespace Tests\Feature;

use App\Calendar;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class CalendarControllerTest extends TestCase
{
    use WithoutMiddleware, RefreshDatabase;

    /**
     * @test
     */
    public function calendarControllerIndexTest()
    {
        $response = $this->get('admin/calendar');
        $response->assertOk();
        $response->assertViewIs('admin.calendar.index');
        $response->assertViewHas('items');
    }

    /**
     * @test
     */
    public function calendarControllerCreateTest()
    {
        $response = $this->get('admin/calendar/create');
        $response->assertOk();
        $response->assertViewIs('admin.calendar.create');
    }

    /**
     * @test
     */
    public function calendarControllerStoreErrorsTest()
    {
        $response = $this->post('admin/calendar');
        $response->assertStatus(302);
        $response->assertSessionHasErrors();
    }

    /**
     * @test
     */
    public function calendarControllerStoreSuccessTest()
    {
        $response = $this->post('admin/calendar', ['name' => 'Name', 'city' => 1,
            'prices'=>['08:00'=>5],  'prices_weekend'=>['08:00'=>5],  'prices_friday'=>['08:00'=>5]
        ]);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/calendar');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider calendarControllerEditProvider
     */
    public function calendarControllerEditTest($itemId, $expected)
    {
        factory(Calendar::class)->create(['id' => 1]);
        $response = $this->get('admin/calendar/'.$itemId.'/edit');
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertViewIs('admin.calendar.edit');
            $response->assertViewHas('item');
        }
    }

    /**
     * @return array
     */
    public function calendarControllerEditProvider()
    {
        return [
            'item exits' => [1, 200],
            'item not exits' => [100, 404],
            'item null' => [null, 404]
        ];
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider calendarControllerUpdateProvider
     */
    public function calendarControllerUpdateErrorsTest($itemId, $expected) {
        factory(Calendar::class)->create(['id' => 1]);
        $response = $this->patch('admin/calendar/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertSessionHasErrors();
        }
    }

    /**
     * @return array
     */
    public function calendarControllerUpdateProvider()
    {
        return [
            'item exits' => [1, 302],
            'item not exits' => [100, 302],
            'item null' => [null, 405]
        ];
    }

    /**
     * @test
     */
    public function calendarControllerUpdateSuccessTest()
    {
        factory(Calendar::class)->create(['id' => 1]);
        $response = $this->patch('admin/calendar/1', ['name' => 'Name', 'city' =>'1',
            'prices'=>['08:00'=>5],  'prices_weekend'=>['08:00'=>5],  'prices_friday'=>['08:00'=>5]
        ]);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/calendar');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider calendarControllerDestroyProvider
     */
    public function calendarControllerDestroyTest($itemId, $expected)
    {
        factory(Calendar::class)->create(['id' => 1]);
        $response = $this->delete('admin/calendar/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertRedirect('admin/calendar');
        }
    }

    /**
     * @return array
     */
    public function calendarControllerDestroyProvider()
    {
        return [
            'item exits' => [1, 302],
            'item not exits' => [100, 404],
            'item null' => [null, 405]
        ];
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider calendarControllerUpDownProvider
     */
    public function calendarControllerUpDownTest($link, $itemId, $expected)
    {
        factory(Calendar::class)->create(['id' => 1, 'priority' => 1]);
        factory(Calendar::class)->create(['id' => 2, 'priority' => 2]);
        factory(Calendar::class)->create(['id' => 3, 'priority' => 3]);
        $response = $this->get('admin/calendar/'.$link.'/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 2) {
            $response->assertRedirect('admin/calendar');
        }
    }

    /**
     * @return array
     */
    public function calendarControllerUpDownProvider()
    {
        return [
            'item exits up' => ['up', 2, 302],
            'item not exits up' => ['up', 100, 404],
            'item null up' => ['up', 0, 404],
            'item exits down' => ['down', 2, 302],
            'item not exits down' => ['down', 100, 404],
            'item null down' => ['down', 0, 404]
        ];
    }
}
