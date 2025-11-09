<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\DatabaseMigrations;

use App\SettingHelper;
use App\Setting;
use \Exception;

/**
 * Class SettingTest
 * @package Tests\Unit
 */
class SettingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     *
     * @param string $key
     * @param string $body
     * @param bool $html
     * @param string $expected
     *
     * @throws Exception
     *
     * @dataProvider getSettingValueProvider
     */
    public function testGetSettingValue($key, $body, $html, $expected)
    {
        factory(Setting::class)->create([
            'key' => $key,
            'body' => $body
        ]);
        $settingHelper = new SettingHelper();
        $result = $settingHelper->getSettingValue($key, $html);
        $this->assertEquals($expected, $result);
    }

    /**
     * @return array
     */
    public function getSettingValueProvider()
    {
        $key = 'testKey';
        $body = '<b>This is setting</b>';
        return [
            'setting without html' => [$key, $body, false, 'This is setting'],
            'setting with html' => [$key, $body, true, $body],
        ];
    }

    /**
     * @test
     *
     * @throws Exception
     */
    public function testGetSettingValueKeyNoExists()
    {
        $key = 'testKey';
        factory(Setting::class)->create([
            'key' => $key,
            'body' => '<b>This is setting</b>'
        ]);
        $settingHelper = new SettingHelper();
        $result = $settingHelper->getSettingValue("$key 2");
        $this->assertNull($result);
    }

    /**
     * @test
     *
     * @expectedException \Exception
     */
    public function testGetSettingValueKeyEmpty()
    {
        factory(Setting::class)->create();
        $settingHelper = new SettingHelper();
        $settingHelper->getSettingValue(null);
        $this->expectException(Exception::class);
    }
}
