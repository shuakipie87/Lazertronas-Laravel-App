<?php

namespace Tests\Feature;

use App\Admin;
use App\Setting;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class SettingContollerTest extends TestCase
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
    public function settingControllerIndexTest()
    {
        $response = $this->get('admin/setting');
        $response->assertOk();
        $response->assertViewIs('admin.setting.index');
        $response->assertViewHas('items');
    }

    /**
     * @test
     */
    public function settingControllerCreateTest()
    {
        $response = $this->get('admin/setting/create');
        $response->assertOk();
        $response->assertViewIs('admin.setting.create');
    }

    /**
     * @test
     */
    public function settingsControllerStoreErrorsTest()
    {
        $response = $this->post('admin/setting');
        $response->assertStatus(302);
        $response->assertSessionHasErrors();
    }

    /**
     * @test
     */
    public function settingControllerStoreSuccessTest()
    {
        $response = $this->post('admin/setting', ['name' => 'Name', 'body' =>'body', 'key' => 'key']);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/setting');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider settingControllerEditProvider
     */
    public function settingControllerEditTest($itemId, $expected)
    {
        factory(Setting::class)->create(['id' => 1]);
        $response = $this->get('admin/setting/'.$itemId.'/edit');
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertViewIs('admin.setting.edit');
            $response->assertViewHas('item');
        }
    }

    /**
     * @return array
     */
    public function settingControllerEditProvider()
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
     * @dataProvider settingControllerUpdateProvider
     */
    public function settingControllerUpdateErrorsTest($itemId, $expected) {
        factory(Setting::class)->create(['id' => 1]);
        $response = $this->patch('admin/setting/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertSessionHasErrors();
        }
    }

    /**
     * @return array
     */
    public function settingControllerUpdateProvider()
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
    public function settingControllerUpdateSuccessTest()
    {
        factory(Setting::class)->create(['id' => 1]);
        $response = $this->patch('admin/setting/1', ['name' => 'Name', 'body' =>'body']);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/setting');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider settingControllerDestroyProvider
     */
    public function settingControllerDestroyTest($itemId, $expected)
    {
        factory(Setting::class)->create(['id' => 1]);
        $response = $this->delete('admin/setting/'.$itemId);
        //$response->withException(\Exception::class);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertRedirect('admin/setting');
        }
    }

    /**
     * @return array
     */
    public function settingControllerDestroyProvider()
    {
        return [
            'item exits' => [1, 302],
            'item not exits' => [100, 404],
            'item null' => [null, 405]
        ];
    }

}
