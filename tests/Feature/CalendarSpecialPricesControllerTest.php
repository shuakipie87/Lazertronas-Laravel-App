<?php

namespace Tests\Feature;

use App\Calendar;
use App\CalendarsPrice;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class CalendarSpecialPricesControllerTest extends TestCase
{
    use WithoutMiddleware, RefreshDatabase;

    /**
     * @test
     */
    public function CalendarSpecialPricesControllerIndexErrorTest()
    {
        $response = $this->get('admin/calendarSpecial/index');
        $response->assertStatus(404);
    }

    /**
     * @test
     */
    public function CalendarSpecialPricesControllerIndexSuccessTest()
    {
        factory(Calendar::class)->create(['id' => 1]);
        $response = $this->get('admin/calendarSpecial/index/1');
        $response->assertOk();
        $response->assertViewIs('admin.calendarSpecial.index');
        $response->assertViewHas('items');
    }

    /**
     * @test
     */
    public function CalendarSpecialPricesControllerCreateTest()
    {
        factory(Calendar::class)->create(['id' => 1]);
        $response = $this->get('admin/calendarSpecial/create/1');
        $response->assertOk();
        $response->assertViewIs('admin.calendarSpecial.create');
    }

    /**
     * @test
     */
    public function CalendarSpecialPricesControllerStoreErrorsTest()
    {
        $response = $this->post('admin/calendarSpecial');
        $response->assertStatus(302);
        $response->assertSessionHasErrors();
    }

    /**
     * @test
     */
    public function CalendarSpecialPricesControllerStoreSuccessTest()
    {
        factory(Calendar::class)->create(['id' => 1]);
        $response = $this->post('admin/calendarSpecial', ['calendar_id' => 1, 'data' => '2018-10-01',
            'prices'=>['08:00'=>5],  'prices_weekend'=>['08:00'=>5],  'prices_friday'=>['08:00'=>5]
        ]);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/calendarSpecial/index/1');
    }



    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider CalendarSpecialPricesControllerEditProvider
     */
    public function CalendarSpecialPricesControllerEditTest($itemId, $expected)
    {
        factory(Calendar::class)->create(['id' => 1]);
        factory(CalendarsPrice::class)->create(['id' => 1, 'item_time' => 123]);
        $response = $this->get('admin/calendarSpecial/'.$itemId.'/edit');
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertViewIs('admin.calendarSpecial.edit');
            $response->assertViewHas('item');
        }
    }

    /**
     * @return array
     */
    public function CalendarSpecialPricesControllerEditProvider()
    {
        return [
            'item exits' => [123, 200],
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
     * @dataProvider CalendarSpecialPricesControllerUpdateProvider
     */
    public function CalendarSpecialPricesControllerUpdateErrorsTest($itemId, $expected) {
        factory(Calendar::class)->create(['id' => 1]);
        factory(CalendarsPrice::class)->create(['id' => 1]);
        $response = $this->patch('admin/calendarSpecial/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertSessionHasErrors();
        }
    }

    /**
     * @return array
     */
    public function CalendarSpecialPricesControllerUpdateProvider()
    {
        return [
            'item exits' => ['2018-01-01', 302],
            'item not exits' => [100, 302],
            'item null' => [null, 405]
        ];
    }

    /**
     * @test
     */
    public function CalendarSpecialPricesControllerUpdateSuccessTest()
    {
        factory(Calendar::class)->create(['id' => 1]);
        factory(CalendarsPrice::class)->create(['id' => 1, 'item_time' => 123]);
        $response = $this->patch('admin/calendarSpecial/123', ['calendar_id' => 1, 'data_old' => '2018-01-01', 'data' => '2018-01-01',
            'prices'=>['08:00'=>5]
        ]);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/calendarSpecial/index/1');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider CalendarSpecialPricesControllerDestroyProvider
     */
    public function CalendarSpecialPricesControllerDestroyTest($itemId, $expected)
    {
        factory(Calendar::class)->create(['id' => 1]);
        factory(CalendarsPrice::class)->create(['id' => 1, 'item_time' => 123]);
        $response = $this->delete('admin/calendarSpecial/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertRedirect('admin/calendarSpecial/index/1');
        }
    }

    /**
     * @return array
     */
    public function CalendarSpecialPricesControllerDestroyProvider()
    {
        return [
            'item exits' => [123, 302],
            'item not exits' => [100, 404],
            'item null' => [null, 405]
        ];
    }
}