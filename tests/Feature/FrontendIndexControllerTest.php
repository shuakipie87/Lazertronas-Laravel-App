<?php

namespace Tests\Feature;

use App\Calendar;
use App\Category;
use App\Reservation;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class FrontendIndexControllerTest extends TestCase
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
     * @param string $link
     * @param int $expectedStatus
     * @param string $expectedView
     *
     * @dataProvider indexControllerIndexProvider
     */
    public function indexControllerIndexTest($link, $expectedStatus, $expectedView)
    {
        factory(Category::class)->create(['id' => Calendar::CATEGORY_ID, 'slug' => 'calendars']);
        factory(Calendar::class)->create(['id' => 1, 'slug' => 'calendar-slug']);

        $response = $this->get($link);
        $response->assertStatus($expectedStatus);
        $response->assertViewIs($expectedView);
    }

    /**
     * @return array
     */
    public function indexControllerIndexProvider()
    {
        return [
            'home page' => ['/', 200, 'site.calendars.index'],
            'simple page' => ['/link', 200, 'site.pages.index'],
            '404 page' => ['not-found', 404, 'site.pages.404'],
            'calendar page' => ['/calendars/calendar-slug', 200, 'site.calendars.index']
        ];
    }

    /**
     * @test
     */
    public function indexControllerContactViewTest()
    {
        factory(Category::class)->create(['id' => 3, 'slug' => 'contact']);
        $response = $this->get('/contact');
        $response->assertOk();
        $response->assertViewIs('site.pages.index');
        $response->assertSee('/post/contact');
    }

    /**
     * @test
     */
    public function indexControllerContactErrorsTest()
    {
        factory(Category::class)->create(['id' => 3, 'slug' => 'contact']);
        $response = $this->post('/post/contact');
        $response->assertStatus(302);
        $response->assertSessionHasErrors();
    }

    /**
     * @test
     */
    public function indexControllerContactSuccessTest()
    {
        factory(Category::class)->create(['id' => 3, 'slug' => 'contact']);
        $response = $this->post('/post/contact', ['name' => 'Name', 'email' => 'info@beenet.lt', 'message'=>'Test']);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('contactMessage');
    }
}
