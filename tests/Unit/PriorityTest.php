<?php

namespace Tests\Unit;

use App\Category;
use App\Priority;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PriorityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     **/
    public function addPriorityTest()
    {
        factory(Category::class)->create(['priority' => 5]);
        $category = factory(Category::class)->create();
        $priority = new Priority(Category::whereNull('parent_id'), $category);
        $priority->addPriority();
        $this->assertEquals(6, $category->priority);
    }
    /**
     * @test
     *
     * @param bool $moveUp
     * @param int $category5Expected
     * @param int $category6Expected
     * @param int $category7Expected
     * @throws \Exception
     *
     * @dataProvider updatePriorityProvider
     */
    public function updatePriorityTest($moveUp, $category5Expected, $category6Expected, $category7Expected)
    {
        $category5 = factory(Category::class)->create(['priority' => 5]);
        $category6 = factory(Category::class)->create(['priority' => 6]);
        $category7 = factory(Category::class)->create(['priority' => 7]);

        $priority = new Priority(Category::whereNull('parent_id'), $category6, ($moveUp)?$category7:$category5);
        $priority->updatePriority($moveUp);
        $this->assertEquals($category5Expected, $category5->priority);
        $this->assertEquals($category6Expected, $category6->priority);
        $this->assertEquals($category7Expected, $category7->priority);
    }

    function updatePriorityProvider() {
        return [
            'move Up' => [true, 5, 7, 6],
            'move Down' => [false, 6, 5, 7]
        ];
    }

    /**
     * @test
     *
     * @param int $checkedCategory
     * @param bool $expected
     * @throws \Exception
     *
     * @dataProvider isMaxPriorityProvider
     */
    public function isMaxPriorityTest($checkedCategory, $expected)
    {
        factory(Category::class)->create(['id' => 1, 'priority' => 5]);
        factory(Category::class)->create(['id' => 2, 'priority' => 6]);
        $priority = new Priority(Category::whereNull('parent_id'), Category::find($checkedCategory));
        $this->assertEquals($expected, $priority->isMaxPriority());
    }

    function isMaxPriorityProvider() {
        return [
            'is Max' => [2, true],
            'no Max' => [1, false]
        ];
    }

    /**
     * @test
     */
    public function fixPrioritiesTest()
    {
        factory(Category::class)->create(['id' => 1, 'priority' => 7]);
        factory(Category::class)->create(['id' => 2, 'priority' => 3]);
        factory(Category::class)->create(['id' => 3, 'priority' => 9]);
        $priority = new Priority(Category::whereNull('parent_id'));
        $priority->fixPriorities();
        $this->assertEquals(2, Category::find(1)->priority);
        $this->assertEquals(1, Category::find(2)->priority);
        $this->assertEquals(3, Category::find(3)->priority);
    }
}
