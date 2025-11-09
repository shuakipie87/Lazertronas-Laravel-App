<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\DatabaseMigrations;

use App\Tran;
use App\TranHelper;

/**
 * Class TranTest
 * @package Tests\Unit
 */
class TranTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @param int $item_field
     * @param string $body
     * @param string $bodyName
     * @param bool $isUpdate
     * @param string $expected
     *
     * @dataProvider setItemTranslationsProvider
     */
    public function testSetItemTranslations($item_field, $body, $bodyName, $isUpdate, $expected)
    {
        $id2 = rand();
        $module = 'category';
        $lang = 'en';
        $key = 'lang_' . $item_field . '_' . $lang;

        $requestFields = [$key => $body];
        $request = \Mockery::mock(\Symfony\Component\HttpFoundation\Request::class);
        $request->shouldReceive('all')->andReturn($requestFields);
        $request->shouldReceive('input')->with($key)->andReturn($body);

        $key = 'lang_name_' . $lang;
        if (!empty($bodyName)) {
            $requestFields[$key] = $bodyName;
        }
        $request->shouldReceive('input')->with($key)->andReturn($bodyName);

        $tranHelper = new TranHelper();
        $tranHelper->setItemTranslations($id2, $module, $request);
        if ($isUpdate) {
            $tranHelper->setItemTranslations($id2, $module, $request);
        }
        $this->assertDatabaseHas('trans', ['body' => $expected]);
    }

    /**
     * @return array
     */
    public function SetItemTranslationsProvider()
    {
        $body = 'This is tranTest';
        return [
            'name field tran' => ['name', $body, null, false, $body],
            'slug field tran' => ['slug', $body, null, false, 'this-is-trantest'],
            'slug field tran without value' => ['slug', null, $body, false, 'this-is-trantest'],
            'name field tran update' => ['slug', $body, null, true, 'this-is-trantest'],
        ];
    }

    /**
     * @test
     */
    public function testItemTranslationsRemove()
    {
        $id = rand();
        $module = 'category';
        $data = [
            'id' => 1,
            'lang' => 'en',
            'item_module' => $module,
            'item_id' => $id,
            'item_field' => 'name',
            'body' => 'testTran'
        ];
        factory(Tran::class)->create($data);
        $this->assertDatabaseHas('trans', ['id' => 1]);
        $tranHelper = new TranHelper();
        $tranHelper->removeItemTranslations($id, $module);
        $this->assertDatabaseMissing('trans', ['id' => 1]);
    }
}
