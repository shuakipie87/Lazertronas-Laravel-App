<?php

namespace Tests\Feature;

use App\Category;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class CategoryControllerTest extends TestCase
{
   use WithoutMiddleware, RefreshDatabase;

    /**
     * @test
     */
    public function categoryControllerIndexTest()
    {
        $response = $this->get('admin/category');
        $response->assertOk();
        $response->assertViewIs('admin.category.index');
        $response->assertViewHas('items');
    }

    /**
     * @test
     */
    public function categoryControllerCreateTest()
    {
        $response = $this->get('admin/category/create');
        $response->assertOk();
        $response->assertViewIs('admin.category.create');
    }

    /**
     * @test
     */
    public function categoryControllerStoreErrorsTest()
    {
        $response = $this->post('admin/category');
        $response->assertStatus(302);
        $response->assertSessionHasErrors();
    }

    /**
     * @test
     */
    public function categoryControllerStoreSuccessTest()
    {
        $response = $this->post('admin/category/store/0', ['name' => 'Name', 'slug' =>'slug']);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/category');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider categoryControllerEditProvider
     */
    public function categoryControllerEditTest($itemId, $expected)
    {
        factory(Category::class)->create(['id' => 1]);
        $response = $this->get('admin/category/'.$itemId.'/edit');
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertViewIs('admin.category.edit');
            $response->assertViewHas('item');
        }
    }

    /**
     * @return array
     */
    public function categoryControllerEditProvider()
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
     * @dataProvider categoryControllerUpdateProvider
     */
    public function categoryControllerUpdatErrorsTest($itemId, $expected) {
        factory(Category::class)->create(['id' => 1]);
        $response = $this->patch('admin/category/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertSessionHasErrors();
        }
    }

    /**
     * @return array
     */
    public function categoryControllerUpdateProvider()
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
    public function categoryControllerUpdateSuccessTest()
    {
        factory(Category::class)->create(['id' => 1]);
        $response = $this->patch('admin/category/1', ['name' => 'Name', 'slug' =>'slug']);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/category');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider categoryControllerDestroyProvider
     */
    public function categoryControllerDestroyTest($itemId, $expected)
    {
        factory(Category::class)->create(['id' => 1]);
        $response = $this->delete('admin/category/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertRedirect('admin/category');
        }
    }

    /**
     * @return array
     */
    public function categoryControllerDestroyProvider()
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
     * @dataProvider categoryControllerUpDownProvider
     */
    public function categoryControllerUpDownTest($link, $itemId, $expected)
    {
        factory(Category::class)->create(['id' => 1, 'priority' => 1]);
        factory(Category::class)->create(['id' => 2, 'priority' => 2]);
        factory(Category::class)->create(['id' => 3, 'priority' => 3]);
        $response = $this->get('admin/category/'.$link.'/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 2) {
            $response->assertRedirect('admin/category');
        }
    }

    /**
     * @return array
     */
    public function categoryControllerUpDownProvider()
    {
        return [
            'item exits up' => ['up', 2, 302],
            'item not exits up' => ['up', 100, 404],
            'item null up' => ['up', null, 404],
            'item exits down' => ['down', 2, 302],
            'item not exits down' => ['down', 100, 404],
            'item null down' => ['down', null, 404]
        ];
    }
}
