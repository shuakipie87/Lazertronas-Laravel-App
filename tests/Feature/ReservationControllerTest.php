<?php

namespace Tests\Feature;

use App\Calendar;
use App\Reservation;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class ReservationControllerTest extends TestCase
{
    use WithoutMiddleware, RefreshDatabase;

    /**
     * @test
     */
    public function ReservationControllerIndexTest()
    {
        $response = $this->get('admin/reservation');
        $response->assertOk();
        $response->assertViewIs('admin.reservation.index');
        $response->assertViewHas('items');
    }

    /**
     * @test
     */
    public function ReservationControllerCreateTest()
    {
        $response = $this->get('admin/reservation/create');
        $response->assertOk();
        $response->assertViewIs('admin.reservation.create');
    }

    /**
     * @test
     */
    public function ReservationControllerStoreErrorsTest()
    {
        $response = $this->post('admin/reservation');
        $response->assertStatus(302);
        $response->assertSessionHasErrors();
    }

    /**
     * @test
     */
    public function ReservationControllerStoreSuccessTest()
    {
        factory(Calendar::class)->create(['id' => 1]);
        $response = $this->post('admin/reservation', [
            'calendar_id' => '1', 'data' => '2018-05-01', 'time_from' => '13:00', 'time_to' => '13:30',
            'name' => 'test', 'phone' => '+37062147322', 'email' => 'info@beenet.lt'
        ]);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/reservation');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider ReservationControllerEditProvider
     */
    public function ReservationControllerEditTest($itemId, $expected)
    {
        factory(Reservation::class)->create(['id' => 1]);
        $response = $this->get('admin/reservation/'.$itemId.'/edit');
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertViewIs('admin.reservation.edit');
            $response->assertViewHas('item');
        }
    }

    /**
     * @return array
     */
    public function ReservationControllerEditProvider()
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
     * @dataProvider ReservationControllerUpdateProvider
     */
    public function ReservationControllerUpdateErrorsTest($itemId, $expected) {
        factory(Reservation::class)->create(['id' => 1]);
        $response = $this->patch('admin/reservation/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertSessionHasErrors();
        }
    }

    /**
     * @return array
     */
    public function ReservationControllerUpdateProvider()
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
    public function ReservationControllerUpdateSuccessTest()
    {
        factory(Calendar::class)->create(['id' => 1]);
        factory(Reservation::class)->create(['id' => 1]);
        $response = $this->patch('admin/reservation/1', [
            'calendar_id' => '1', 'data' => '2018-05-01', 'time_from' => '13:00', 'time_to' => '13:30',
            'name' => 'test', 'phone' => '+37062147322', 'email' => 'info@beenet.lt'
        ]);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/reservation');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider ReservationControllerDestroyProvider
     */
    public function ReservationControllerDestroyTest($itemId, $expected)
    {
        factory(Reservation::class)->create(['id' => 1]);
        $response = $this->delete('admin/reservation/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertRedirect('admin/reservation');
        }
    }

    /**
     * @return array
     */
    public function ReservationControllerDestroyProvider()
    {
        return [
            'item exits' => [1, 302],
            'item not exits' => [100, 404],
            'item null' => [null, 405]
        ];
    }
}
