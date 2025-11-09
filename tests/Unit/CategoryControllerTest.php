<?php

namespace Tests\Unit;

use App\Category;
use App\Http\Controllers\CategoryController;
use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     */
    public function storeTest()
    {
        $categoryController = new CategoryController();
        $request = \Mockery::mock(\App\Http\Requests\CategoryRequest::class);
        $request->shouldReceive('all')->andReturn(['name' => 'test name', 'slug' => 'test-slug']);
        $request->shouldReceive('input')->with('slug')->andReturn('test-slug');
        $categoryController->store(0, $request);
        $this->assertDatabaseHas('categories', ['slug' => 'test-slug']);
    }

    /**
     * @test
     */
    public function updateTest()
    {
        $categoryId = 7;
        $expected = 'slug-update';
        factory(Category::class)->create(['id' => $categoryId]);
        $categoryController = new CategoryController();
        $request = \Mockery::mock(\App\Http\Requests\CategoryRequest::class);
        $request->shouldReceive('all')->andReturn(['name' => 'test name']);
        $request->shouldReceive('input')->with('slug')->andReturn($expected);
        $request->shouldReceive('input')->with('hide')->andReturn($categoryId);
        $categoryController->update($categoryId, $request);
        $this->assertDatabaseHas('categories', ['slug' => $expected]);
    }

    /**
     * @test
     */
    public function destroyTest()
    {
        $categoryId = 7;
        factory(Category::class)->create(['id' => $categoryId]);
        $categoryController = new CategoryController();
        $this->assertDatabaseHas('categories', ['id' => $categoryId]);
        $categoryController->destroy($categoryId);
        $this->assertDatabaseMissing('categories', ['id' => $categoryId]);
    }

    /**
     * @test
     * @param $link
     * @param $expected
     *
     * @throws \Exception
     *
     * @dataProvider upDownProvider
     */
    public function upDownTest($link, $expected)
    {
        factory(Category::class)->create(['id' => 1, 'priority' => 5]);
        factory(Category::class)->create(['id' => 2, 'priority' => 6]);
        factory(Category::class)->create(['id' => 3, 'priority' => 7]);
        $categoryController = new CategoryController();
        $categoryController->$link(2);
        $this->assertEquals($expected, Category::find(2)->priority);
    }

    /**
     * @return array
     */
    public function upDownProvider()
    {
        return [
            'up' => ['up', 5],
            'down' => ['down', 7],
        ];
    }
}
