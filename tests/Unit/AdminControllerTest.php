<?php

namespace Tests\Unit;

use App\Admin;
use App\Http\Controllers\AdminController;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Hash;

class AdminControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     */
    public function storeTest()
    {
        $AdminController = new AdminController();
        $request = \Mockery::mock(\App\Http\Requests\AdminRequest::class);
        $request->shouldReceive('all')->andReturn(['name' => 'test name', 'email' => 'info@beenet.lt']);
        $request->shouldReceive('input')->with('pass')->andReturn('password');
        $AdminController->store($request);
        $this->assertDatabaseHas('admins', ['name' => 'test name']);
    }

    /**
     * @test
     */
    public function updateTest()
    {
        $AdminId = 7;
        $expected = 'test name';
        factory(Admin::class)->create(['id' => $AdminId]);
        $AdminController = new AdminController();
        $request = \Mockery::mock(\App\Http\Requests\AdminRequest::class);
        $request->shouldReceive('all')->andReturn(['name' => $expected, 'email' => 'info@beenet.lt']);
        $request->shouldReceive('input')->with('pass')->andReturn('password');
        $AdminController->update($AdminId, $request);
        $this->assertDatabaseHas('admins', ['name' => $expected]);
    }

    /**
     * @test
     */
    public function destroyTest()
    {
        $AdminId = 7;
        factory(Admin::class)->create(['id' => $AdminId]);
        $AdminController = new AdminController();
        $this->assertDatabaseHas('admins', ['id' => $AdminId]);
        $AdminController->destroy($AdminId);
        $this->assertDatabaseMissing('admins', ['id' => $AdminId]);
    }

    /**
     * @test
     */
    public function loginTest()
    {
        $email = 'info@beenet.lt';
        $password = 'password';
        $user = factory(Admin::class)->create(['email' => $email, 'password' => Hash::make($password)]);
        $AdminController = new AdminController();
        $request = \Mockery::mock(\App\Http\Requests\LoginRequest::class);
        $request->shouldReceive('input')->with('email')->andReturn($email);
        $request->shouldReceive('input')->with('password')->andReturn($password);
        $a = $AdminController->login($request);
        $this->assertAuthenticatedAs($user, 'admin');
    }
}
