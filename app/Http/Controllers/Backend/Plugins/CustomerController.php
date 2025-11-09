<?php

namespace App\Http\Controllers;

use App\CustomersAffiliate;
use Carbon\Carbon;
use Mail;
use Hash;
use Auth;
use Request;

use App\Customer;
use App\Http\Requests\CustomerRequest;

class CustomerController extends Controller
{
    //admin. list
    public function index()
    {
        $items = Customer::where("id", ">", 0);
        if (Request::input('search') != "") {
            $items = $items->where(function ($q) {
                $q->where("email", "like", "%" . Request::input('search') . "%");
                $q->orwhere("name", "like", "%" . Request::input('search') . "%");
                $q->orwhere("surname", "like", "%" . Request::input('search') . "%");

            });
        }
        $balanceFrom = Request::input('data_from');
        $balanceTo = Request::input('data_to');
        if (!empty($balanceFrom) || !empty($balanceTo)) {
            if (!empty($balanceFrom)) {
                $items = $items->where('created_at', '>=', $balanceFrom);
            }
            if (!empty($balanceTo)) {
                $items = $items->where('created_at', '<=', $balanceTo);
            }
        }
        $items = $items->orderby('created_at', 'DESC');
        $balanceFrom = Request::input('balance_from');
        $balanceTo = Request::input('balance_to');
        if (!empty($balanceFrom) || !empty($balanceTo)) {
            $items = $items->get();
            if (!empty($balanceFrom)) {
                $items = $items->where('AffiliateMoney', '>=', $balanceFrom);
            }
            if (!empty($balanceTo)) {
                $items = $items->where('AffiliateMoney', '<=', $balanceTo);
            }
        }
        $items = $items->paginate(50);
        return view('admin/customers/index', compact("items"));
    }

    //admin. create new
    public function create()
    {
        return view('admin/customers/create');
    }

    //admin. save create
    public function store(CustomerRequest $request)
    {
        $item = Customer::create($request->all());
        $item->update(["password" => Hash::make($request->input("password"))]);
        return redirect()->action('CustomerController@index');
    }

    //admin. edit
    public function edit($id)
    {
        $item = Customer::findorFail($id);
        $updatePassword = true;
        return view('admin/customers/edit', compact('item', 'updatePassword'));
    }

    //admin. save edit
    public function update($id, CustomerRequest $request)
    {
        $item = Customer::findorFail($id);
        $item->update($request->all());
        if ($request->input("password") != "") {
            $item->password = Hash::make($request->input("password"));
            $item->save();
        }
        return redirect()->action('CustomerController@index');
    }

    //admin. destroy
    public function destroy($id)
    {
        $item = Customer::findorFail($id);
        $item->delete();
        return redirect()->action('CustomerController@index');
    }

    //admin. edit
    public function show($id)
    {
        $item = Customer::findorFail($id);
        return view('admin/customers/show', compact('item'));
    }
}
