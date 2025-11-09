<?php

namespace App\Http\Controllers;

use Auth;
use Hash;

use App\Admin;

use App\Http\Requests\AdminRequest;
use App\Http\Requests\LoginRequest;

class AdminController extends Controller
{
    /**
     * Admin. admin's list
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $items = Admin::all();
        return view('admin/user/index', compact("items"));
    }

    /**
     * Admin. create new
     *
     * @param int $id
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create($id = 0)
    {
        return view('admin/user/create', compact('id'));
    }

    /**
     * Admin. save new
     *
     * @param AdminRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(AdminRequest $request)
    {
        $item = Admin::create($request->all());
        $item->update(["password" => Hash::make($request->input("pass"))]);
        return redirect()->action('AdminController@index');
    }

    /**
     * Admin. edit
     *
     * @param $id
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($id)
    {
        $item = Admin::findorFail($id);
        return view('admin/user/edit', compact('item', 'googleCalendars'));
    }

    /**
     * Admin. save edit
     *
     * @param $id
     * @param AdminRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update($id, AdminRequest $request)
    {
        $item = Admin::findorFail($id);
        $item->update($request->all());
        if ($request->input("pass") != "") {
            $item->update(["password" => Hash::make($request->input("pass"))]);
        }
        return redirect()->action('AdminController@index');
    }

    /**
     * Admin. destroy
     *
     * @param $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $item = Admin::findorFail($id);
        $item->delete();
        return redirect()->action('AdminController@index');
    }

    /**
     * Show admin login
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector|\Illuminate\View\View
     */
    public function show()
    {
        if (Auth::guard('admin')->check()) {
            return redirect('admin/googleCalendars');
        }
        return view('admin.home');
    }

    /**
     * Admin login
     *
     * @param LoginRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function login(LoginRequest $request)
    {
        if (Auth::guard('admin')->attempt(['email' => $request->input("email"),
            'password' => $request->input("password")], true)) {
            return redirect('admin/googleCalendars');
        }
        return redirect()->back()->withInput()->with('error', trans('admin.login_error'));
    }

    /**
     * Admin logout
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('/admin');
    }
}
