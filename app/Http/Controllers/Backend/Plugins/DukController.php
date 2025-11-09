<?php

namespace App\Http\Controllers;

use App\Duk;
use App\Http\Requests\DukRequest;
use App\Priority;
use App\TranHelper;
use Request;
use Session;

class DukController extends Controller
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
        //$items = Duk::all();
        $items = Duk::orderby('priority', 'DESC')->paginate(50);
        return view('admin/duk/index', compact("items"));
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
        return view('admin/duk/create', compact('id'));
    }

    /**
     * Admin. save new
     *
     * @param DukRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(DukRequest $request)
    {
//        $item = Duk::create($request->all());
//        //if multi lang save values
//        $this->tranHelper->setItemTranslations($item->id, Request::segment(2));
//        return redirect()->action('DukController@index');
        
        $item = Duk::create($request->all());
        $priority = new Priority(Duk::where('id', '>', 0), $item);
        $priority->addPriority();
        return redirect()->action('DukController@index');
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
        $item = Duk::findorFail($id);
        return view('admin/duk/edit', compact('item'));
    }

    /**
     * Admin. save edit
     *
     * @param $id
     * @param DukRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update($id, DukRequest $request)
    {
        $item = Duk::findorFail($id);
        $item->update($request->all());
        //if multi lang save values
        $this->tranHelper->setItemTranslations($item->id, Request::segment(2));
        //redirect with last page, search     
        return redirect()->action('DukController@index')->with(['page' => Session::get('setting_page'), 'search' => Session::get('setting_search')]);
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
        $item = Duk::findorFail($id);
        $this->tranHelper->removeItemTranslations($item->id, Request::segment(2));
        $item->delete();
        $priority = new Priority(Duk::where('id', '>', 0));
        $priority->fixPriorities();
        //redirect with last page, search
        return redirect()->action('DukController@index')->with(['page' => Session::get('setting_page'), 'search' => Session::get('setting_search')]);
    }

    //no used, but laravel should has it for resource route
    public function show()
    {
        exit();
    }
    

    /**
     * Admin. up priority
     *
     * @param $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function up($id)
    {
        $item = Duk::findorFail($id);
        $priority = new Priority(Duk::where('id', '>', 0), $item);
        $priority->updatePriority(true);
        return redirect()->action('DukController@index');
    }

    /**
     * Admin. down priority
     *
     * @param $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function down($id)
    {
        $item = Duk::findorFail($id);
        $priority = new Priority(Duk::where('id', '>', 0), $item);
        $priority->updatePriority(false);
        return redirect()->action('DukController@index');
    }

}
