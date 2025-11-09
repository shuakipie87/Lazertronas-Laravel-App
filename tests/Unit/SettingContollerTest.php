<?php

namespace Tests\Unit;

use App\Setting;
use App\Http\Controllers\SettingController;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SettingControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     */
    public function storeTest()
    {
        $SettingController = new SettingController();
        $request = \Mockery::mock(\App\Http\Requests\SettingRequest::class);
        $request->shouldReceive('all')->andReturn(['name' => 'test name', 'body' => 'test-body', 'key' => 'key']);
        $SettingController->store($request);
        $this->assertDatabaseHas('settings', ['body' => 'test-body']);
    }

    /**
     * @test
     */
    public function updateTest()
    {
        $SettingId = 7;
        $expected = 'body-update';
        factory(Setting::class)->create(['id' => $SettingId]);
        $SettingController = new SettingController();
        $request = \Mockery::mock(\App\Http\Requests\SettingRequest::class);
        $request->shouldReceive('all')->andReturn(['name' => 'test name', 'body'=>$expected]);
        $SettingController->update($SettingId, $request);
        $this->assertDatabaseHas('settings', ['body' => $expected]);
    }

    /**
     * @test
     */
    public function destroyTest()
    {
        $SettingId = 7;
        factory(Setting::class)->create(['id' => $SettingId]);
        $SettingController = new SettingController();
        $this->assertDatabaseHas('settings', ['id' => $SettingId]);
        $SettingController->destroy($SettingId);
        $this->assertDatabaseMissing('settings', ['id' => $SettingId]);
    }
}
