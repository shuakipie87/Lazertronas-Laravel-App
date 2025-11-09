<?php

namespace App\Http\Controllers;


use App\Discount;

use App\Http\Requests\DiscountRequest;

class DiscountController extends Controller
{

    /**
     * Admin. Discounts list
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function index()
    {
        $items = Discount::where("type", 0)->orWhereNull('type')->paginate(50);
        return view('admin/discount/index', compact("items"));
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
        return view('admin/discount/create', compact('id'));
    }

    /**
     * Admin. save new
     *
     * @param DiscountRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(DiscountRequest $request)
    {
        $item = Discount::create($request->all());
        $item->update(['weekdays' => serialize($request->input('weekdays_array'))]);
        return redirect()->action('DiscountController@index');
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
        $item = Discount::findorFail($id);
        return view('admin/discount/edit', compact('item'));
    }

    /**
     * Admin. save edit
     *
     * @param $id
     * @param DiscountRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update($id, DiscountRequest $request)
    {
        $item = Discount::findorFail($id);
        $item->update($request->all());
        $item->update(['status' => ($request->input('status')==1)?1:0]);
        $item->update(['weekdays' => serialize($request->input('weekdays_array'))]);
        return redirect()->action('DiscountController@index');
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
        $item = Discount::findorFail($id);
        $item->delete();
        return redirect()->action('DiscountController@index');
    }

    //no used, but laravel should has it for resource route
    public function show()
    {
        abort(404);
    }

}
