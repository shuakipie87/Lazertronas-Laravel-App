<?php

namespace Tests\Feature;

use App\Admin;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class AdminContollerTest extends TestCase
{
    use WithoutMiddleware, RefreshDatabase;

    /**
     * @test
     */
    public function AdminControllerIndexTest()
    {
        $response = $this->get('admin/user');
        $response->assertOk();
        $response->assertViewIs('admin.user.index');
        $response->assertViewHas('items');
    }

    /**
     * @test
     */
    public function AdminControllerCreateTest()
    {
        $response = $this->get('admin/user/create');
        $response->assertOk();
        $response->assertViewIs('admin.user.create');
    }

    /**
     * @test
     */
    public function AdminsControllerStoreErrorsTest()
    {
        $response = $this->post('admin/user');
        $response->assertStatus(302);
        $response->assertSessionHasErrors();
    }

    /**
     * @test
     */
    public function AdminControllerStoreSuccessTest()
    {
        $response = $this->post('admin/user', ['name' => 'Name', 'email' =>'info@beenet.lt', 'pass' => 'ps']);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/user');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider AdminControllerEditProvider
     */
    public function AdminControllerEditTest($itemId, $expected)
    {
        factory(Admin::class)->create(['id' => 1]);
        $response = $this->get('admin/user/'.$itemId.'/edit');
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertViewIs('admin.user.edit');
            $response->assertViewHas('item');
        }
    }

    /**
     * @return array
     */
    public function AdminControllerEditProvider()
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
     * @dataProvider AdminControllerUpdateProvider
     */
    public function AdminControllerUpdateErrorsTest($itemId, $expected) {
        factory(Admin::class)->create(['id' => $itemId]);
        $response = $this->patch('admin/user/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertSessionHasErrors();
        }
    }

    /**
     * @return array
     */
    public function AdminControllerUpdateProvider()
    {
        return [
            'item exits' => [2, 302],
            'item not exits' => [100, 302],
            'item null' => [null, 405]
        ];
    }

    /**
     * @test
     */
    public function AdminControllerUpdateSuccessTest()
    {
        factory(Admin::class)->create(['id' => 2]);
        $response = $this->patch('admin/user/2', ['name' => 'Name', 'email' =>'info@beenet.lt']);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/user');
    }

    /**
     * @test
     *
     * @param $itemId
     * @param $expected
     *
     * @dataProvider AdminControllerDestroyProvider
     */
    public function AdminControllerDestroyTest($itemId, $expected)
    {
        factory(Admin::class)->create(['id' => 2]);
        $response = $this->delete('admin/user/'.$itemId);
        $response->assertStatus($expected);
        if($itemId == 1) {
            $response->assertRedirect('admin/user');
        }
    }

    /**
     * @return array
     */
    public function AdminControllerDestroyProvider()
    {
        return [
            'item exits' => [2, 302],
            'item not exits' => [100, 404],
            'item null' => [null, 405]
        ];
    }

    /**
     * @test
     */
    public function AdminControllerShowAuthenticatedTest()
    {
        $admin = factory(Admin::class)->create();
        $this->actingAs($admin, 'admin');

        $response = $this->get('admin');
        $response->assertRedirect('admin/googleCalendars');
    }

    /**
     * @test
     */
    public function AdminControllerShowUnauthenticatedTest()
    {
        $response = $this->get('admin');
        $response->assertViewIs('admin.home');
    }

    /**
     * @test
     */
    public function AdminsControllerLoginErrorsTest()
    {
        $response = $this->post('admin/login');
        $response->assertStatus(302);
        $response->assertSessionHasErrors();
    }

    /**
     * @test
     */
    public function AdminControllerLoginSuccessTest()
    {
        $admin = factory(Admin::class)->create(['email' => 'info@beenet.lt', 'password'=> \Hash::make('ps')]);
        $response = $this->post('admin/login', ['email' =>'info@beenet.lt', 'password' => 'ps']);
        $response->assertStatus(302);
        $response->assertSessionHasNoErrors();
        $response->assertRedirect('admin/googleCalendars');
        $this->assertAuthenticated('admin');
    }
}
