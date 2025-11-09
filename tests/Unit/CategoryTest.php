<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Mail;

use App\Http\Controllers\Frontend\IndexController;
use App\Category;
use App\CategoryHelper;
use App\Tran;
use App\MultiLang;
use App\Mail\LetterSimple;

/**
 * Class CategoryTest
 * @package Tests\Unit
 */
class CategoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     * @param int $parentId
     * @param bool $showHidden
     * @param bool $showAdmin
     * @param int $expected
     *
     * @throws \Exception
     *
     * @dataProvider GetSubmenuProvider
     */
    public function testGetSubmenu($parentId, $showHidden, $showAdmin, $expected)
    {
        factory(Category::class)->create();
        factory(Category::class)->create(['parent_id' => 1]);
        factory(Category::class)->create(['hide' => 1]);
        factory(Category::class)->create(['admin' => 1]);
        $categoryHelper = new CategoryHelper();
        $class = $categoryHelper->getSubmenu($parentId, $showHidden, $showAdmin);
        $this->assertCount($expected, $class);
    }

    /**
     * @return array
     */
    public function GetSubmenuProvider()
    {
        return [
            'top level front end list' => [null, false, false, 1],
            'second level front end list' => [1, false, false, 1],
            'top level and hidden list' => [null, true, false, 2],
            'top level only admin list' => [null, false, true, 1],
        ];
    }

    /**
     * @test
     *
     * @throws \Exception
     */
    public function testGetSubmenuTranslated()
    {
        $lang = 'en';
        $slugEn = 'link-en';
        $multiLang = new MultiLang(['langs', 'lt', 'en'], $lang);
        $categoryHelper = new CategoryHelper($multiLang);

        $category = factory(Category::class)->create(['id' => 2, 'slug' => 'link']);
        factory(Tran::class)->create([
            'item_id' => $category->id, 'item_field' => 'slug', 'body' => $slugEn
        ]);
        $class = $categoryHelper->getSubmenu(null, false, false, true);
        $this->assertEquals('/' . $lang . '/' . $slugEn, $class[0]->link);
    }

    /**
     * @test
     * @param array $langs
     * @param string $currentLang
     * @param int $categoryId
     * @param bool $hasParent
     * @param string $slug
     * @param mixed $expected
     * @param null $slugEn
     *
     * @throws \Exception
     *
     * @dataProvider GetUrlByLangProvider
     */
    public function testGetUrlByLang($langs, $currentLang, $categoryId, $hasParent, $slug, $expected, $slugEn = null)
    {
        $parentId = 0;
        if ($hasParent == 1) {
            $parentId = factory(Category::class)->create(['slug' => $slug])->id;
            if ($slugEn) {
                factory(Tran::class)->create(['item_id' => $parentId, 'item_field' => 'slug', 'body' => $slugEn]);
            }
        }
        $multiLang = new MultiLang($langs, $currentLang);
        $category = false;
        if ($categoryId > 0) {
            $category = factory(Category::class)->create(
                [
                    'id' => ($categoryId == 1) ? 1 : rand(),
                    'parent_id' => ($hasParent == 2) ? 9999999 : $parentId,
                    'slug' => $slug
                ]
            );
            $categoryId = $category->id;
        }
        if ($slugEn) {
            factory(Tran::class)->create(['item_id' => $categoryId, 'item_field' => 'slug', 'body' => $slugEn]);
        }


        $categoryHelper = new CategoryHelper($multiLang);
        $this->assertSame($expected, $categoryHelper->getUrlByLang($categoryId));
    }

    /**
     * @return array
     */
    public function GetUrlByLangProvider()
    {
        $langs = ['siteLang', 'lt', 'en'];
        $slug = 'slug';
        $slugEn = 'slug-en';
        return [
            'no category' => [$langs, 'lt', 0, 0, $slug, null],
            'category without multilang' => [['siteLang', 'lt'], 'lt', 1, 0, $slug, '/'],
            'category with wrong parent id' => [$langs, 'lt', 2, 2, $slug, '/lt/' . $slug],

            'category' => [$langs, 'lt', 2, 0, $slug, '/lt/' . $slug],
            'category with parent' => [$langs, 'lt', 2, 1, $slug, '/lt/' . $slug . '/' . $slug],
            'category with translation' => [$langs, 'en', 2, 0, $slug, '/en/' . $slugEn, $slugEn],
            'category with parent & translation' =>
                [$langs, 'en', 2, 1, $slug, '/en/' . $slugEn . '/' . $slugEn, $slugEn],
        ];
    }

    /**
     * @test
     * @throws \Exception
     */
    public function testGetAllSubcategoriesList()
    {
        $expected = ['Kategorijos'];
        $parent = factory(Category::class)->create(['slug' => 'a', 'parent_id' => 1]);
        $expected[$parent->id] = $parent->name;
        $category = factory(Category::class)->create(['parent_id' => $parent->id,]);
        $expected[$category->id] = $category->name;
        $categoryHelper = new CategoryHelper();
        $this->assertSame($expected, $categoryHelper->getAllSubcategoriesList(1));
    }

    /**
     * @test
     * @param array $langs
     * @param string $currentLang
     * @param string $link
     * @param string $slug
     * @param string $slugEn
     * @param int $parentId
     * @param mixed $expected
     *
     * @throws \Exception
     *
     * @dataProvider GetCurrentProvider
     */
    public function testGetCurrent($langs, $currentLang, $link, $slug, $slugEn, $parentId, $expected)
    {
        $request = \Mockery::mock(\Symfony\Component\HttpFoundation\Request::class);
        $request->shouldReceive('segments')->andReturn((empty($link)) ? [] : explode('/', $link));
        $request->shouldReceive('is')->with($link . '*')
            ->andReturn((\Illuminate\Support\Str::is($link . '*', $link)) ? true : false);

        if ($parentId) {
            $parent = factory(Category::class)->create(['slug' => $slug, 'id' => $parentId]);
            if ($currentLang == 'en') {
                factory(Tran::class)->create(['item_id' => $parentId, 'item_field' => 'slug', 'body' => $slugEn]);
            }
        }
        $category = factory(Category::class)->create(
            ['id' => $expected, 'slug' => $slug, 'parent_id' => ($parentId) ? $parentId : 0]
        );
        if ($currentLang == 'en') {
            factory(Tran::class)->create(['item_id' => $expected, 'item_field' => 'slug', 'body' => $slugEn]);
        }
        $multiLang = new MultiLang($langs, $currentLang);
        $categoryHelper = new CategoryHelper($multiLang);
        $result = $categoryHelper->getCurrent(false, $request);
        $this->assertSame($expected, ($expected) ? $result->id : null);
    }

    /**
     * @return array
     */
    public function GetCurrentProvider()
    {
        $langs = ['siteLang', 'lt', 'en'];
        $slug = 'slug';
        $slugEn = 'slug-en';
        return [
            'home without multiLangs' => [['siteLang', 'lt'], 'lt', null, '', '', null, 1],
            'home default lang' => [$langs, 'lt', 'lt', '', '', null, 1],
            'home second lang' => [$langs, 'en', 'en', '', '', null, 1],

            'first level without multiLangs' => [['siteLang', 'lt'], 'lt', $slug, $slug, '', null, 2],
            'first level default lang' => [$langs, 'lt', 'lt/' . $slug, $slug, '', null, 2],
            'first level second lang' => [$langs, 'en', 'en/' . $slugEn, $slug, $slugEn, null, 2],

            'second level without multiLangs' => [['siteLang', 'lt'], 'lt', $slug . '/' . $slug, $slug, '', 3, 2],
            'second level default lang' => [$langs, 'lt', 'lt/' . $slug . '/' . $slug, $slug, '', 3, 2],
            'second level second lang' => [$langs, 'en', 'en/' . $slugEn . '/' . $slugEn, $slug, $slugEn, 3, 2],

            '404' => [$langs, 'lt', 'not-found', $slug, $slugEn, 3, null],
        ];
    }

    /**
     * @test
     */
    public function frontendContactEmailSendTest() {
        $frontendIndexContrller = new IndexController();
        $request = \Mockery::mock(\App\Http\Requests\ContactRequest::class);
        $request->shouldReceive('input')->with('name')->andReturn('name');
        $request->shouldReceive('input')->with('email')->andReturn('info@beenet.lt');
        $request->shouldReceive('input')->with('message')->andReturn('message');
        $frontendIndexContrller->contact($request);
        Mail::fake();
        //Mail::assertSent(LetterSimple::class);
    }
}
