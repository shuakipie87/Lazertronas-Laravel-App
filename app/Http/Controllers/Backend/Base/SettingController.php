<?php

namespace App\Http\Controllers;

use App\TranHelper;
use Illuminate\Support\Str;
use Request;
use Response;
use File;
use Config;
use Session;

use App\Setting;
use App\Tran;

use App\Http\Requests\SettingRequest;

class SettingController extends Controller
{

    public function __construct()
    {
        $this->tranHelper = new TranHelper();
    }

    /**
     * Admin. settings list
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function index()
    {
        $items = Setting::where("id", ">", 0);
        if (!empty(Request::input('search'))) {
            $items = $items->where(function ($query) {
                $query->where("name", "like", "%" . Request::input('search') . "%");
                $query->orwhere("body", "like", "%" . Request::input('search') . "%");
                $query->orwhere("key", "like", "%" . Request::input('search') . "%");
            });
        }
        $items = $items->orderby('name')->paginate(50);
        //redirect if sended page not exist 
        if (Request::input('page') > $items->lastPage()) {
            return redirect()->action('SettingController@index', ['page' => $items->lastPage(), 'search' => Session::get('setting_search')]);
        }
        //save last pag, search
        Session::put('setting_page', $items->currentPage());
        Session::put('setting_search', Request::input('search'));
        return view('admin/setting/index', compact("items"));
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
        return view('admin/setting/create', compact('id'));
    }

    /**
     * Admin. save new
     *
     * @param SettingRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(SettingRequest $request)
    {
        $item = Setting::create($request->all());
        //if multi lang save values
        $this->tranHelper->setItemTranslations($item->id, Request::segment(2));
        return redirect()->action('SettingController@index');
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
        $item = Setting::findorFail($id);
        return view('admin/setting/edit', compact('item'));
    }

    /**
     * Admin. save edit
     *
     * @param $id
     * @param SettingRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update($id, SettingRequest $request)
    {
        $item = Setting::findorFail($id);
        $item->update($request->all());
        //if multi lang save values
        $this->tranHelper->setItemTranslations($item->id, Request::segment(2));
        //redirect with last page, search     
        return redirect()->action('SettingController@index')->with(['page' => Session::get('setting_page'), 'search' => Session::get('setting_search')]);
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
        $item = Setting::findorFail($id);
        $this->tranHelper->removeItemTranslations($item->id, Request::segment(2));
        $item->delete();
        //redirect with last page, search
        return redirect()->action('SettingController@index')->with(['page' => Session::get('setting_page'), 'search' => Session::get('setting_search')]);
    }

    //no used, but laravel should has it for resource route
    public function show()
    {
        exit();
    }

}
