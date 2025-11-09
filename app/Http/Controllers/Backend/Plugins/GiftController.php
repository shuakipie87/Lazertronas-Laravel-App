<?php

namespace App\Http\Controllers;


use App\Gift;
use App\Priority;
use \Request;

use App\GiftsInfo;
use App\Http\Requests\GiftRequest;

class GiftController extends Controller
{

    /**
     * Admin. Gifts list
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function index()
    {
        $items = GiftsInfo::orderby('priority', 'DESC')->paginate(50);
        return view('admin/gift/index', compact("items"));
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
        return view('admin/gift/create', compact('id'));
    }

    /**
     * Admin. save new
     *
     * @param GiftRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(GiftRequest $request)
    {
        $item = GiftsInfo::create($request->all());
        $priority = new Priority(GiftsInfo::where('id', '>', 0), $item);
        $priority->addPriority();
        return redirect()->action('GiftController@index');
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
        $item = GiftsInfo::findorFail($id);
        return view('admin/gift/edit', compact('item'));
    }

    /**
     * Admin. save edit
     *
     * @param $id
     * @param GiftRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update($id, GiftRequest $request)
    {
        $item = GiftsInfo::findorFail($id);
        $item->update($request->all());
        $item->update(['is_super' => ($request->input('is_super')==1)?1:0]);
        return redirect()->action('GiftController@index');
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
        $item = GiftsInfo::findorFail($id);
        $item->gifts()->delete();
        $item->delete();
        $priority = new Priority(GiftsInfo::where('id', '>', 0));
        $priority->fixPriorities();
        return redirect()->action('GiftController@index');
    }

    //no used, but laravel should has it for resource route
    public function show($id)
    {
        return GiftsInfo::getPdf($id, false);
        abort(404);
    }

    /**
     * Admin. orders
     *
     * @param $id
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function orders($id)
    {
        $item = GiftsInfo::findorFail($id);
        if(!empty(Request::has('status'))) {
            session(['status' => Request::input('status'),]);
        }
        $filter_data = [
            'status' => session('status')
        ];
        return view('admin/gift/orders', compact('item', 'filter_data'));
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
        $item = GiftsInfo::findorFail($id);
        $priority = new Priority(GiftsInfo::where('id', '>', 0), $item);
        $priority->updatePriority(true);
        return redirect()->action('GiftController@index');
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
        $item = GiftsInfo::findorFail($id);
        $priority = new Priority(GiftsInfo::where('id', '>', 0), $item);
        $priority->updatePriority(false);
        return redirect()->action('GiftController@index');
    }
}
