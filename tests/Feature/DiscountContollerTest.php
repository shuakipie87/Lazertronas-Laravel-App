<?php

namespace Tests\Feature;

use App\Admin;
use App\Discount;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class DiscountContollerTest extends TestCase
{
    use WithoutMiddleware, RefreshDatabase;

    public function  setUp() {
        parent::setUp();

        $admin = factory(Admin::class)->create();
        $this->actingAs($admin, 'admin');
    }

    /**
     * @test
     */
    public function discountControllerIndexTest()
    {
        $response = $this->get('admin/discount');
        $response->assertOk();
        $response->assertViewIs('admin.discount.index');
        $response->assertViewHas('items');
    }

    /**
     * @test
     */
    public function discountControllerCreateTest()
    {
        $response = $this->get('admin/discount/create');
        $response->assertOk();
        $response->assertViewIs('admin.discount.create');
    }

    /**
     * @test
     */
    public function discountsControllerStoreErrorsTest()
    {
        $response = $this->post('admin/discount');
        $response->assertStatus(302);
        $response->assertSessionHasErrors();
    }

    /**
     * @test
     */
    public function discountControllerStoreSuccessTest()
    {
        $response = $this->post('admin/discount', ['code' => 'Code', 'size' => '1']);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/discount');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider discountControllerEditProvider
     */
    public function discountControllerEditTest($itemId, $expected)
    {
        factory(Discount::class)->create(['id' => 1]);
        $response = $this->get('admin/discount/'.$itemId.'/edit');
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertViewIs('admin.discount.edit');
            $response->assertViewHas('item');
        }
    }

    /**
     * @return array
     */
    public function discountControllerEditProvider()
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
     * @dataProvider discountControllerUpdateProvider
     */
    public function discountControllerUpdateErrorsTest($itemId, $expected) {
        factory(Discount::class)->create(['id' => 1]);
        $response = $this->patch('admin/discount/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertSessionHasErrors();
        }
    }

    /**
     * @return array
     */
    public function discountControllerUpdateProvider()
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
    public function discountControllerUpdateSuccessTest()
    {
        factory(Discount::class)->create(['id' => 1]);
        $response = $this->patch('admin/discount/1', ['code' => 'Name', 'size' =>'1']);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/discount');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider discountControllerDestroyProvider
     */
    public function discountControllerDestroyTest($itemId, $expected)
    {
        factory(Discount::class)->create(['id' => 1]);
        $response = $this->delete('admin/discount/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertRedirect('admin/discount');
        }
    }

    /**
     * @return array
     */
    public function discountControllerDestroyProvider()
    {
        return [
            'item exits' => [1, 302],
            'item not exits' => [100, 404],
            'item null' => [null, 405]
        ];
    }

}
