<?php

namespace App\Http\Controllers;

use App\Category;
use App\Setting;
use App\TranHelper;
use Auth;
use Hash;
use Request;

class AppController extends Controller
{
    //admin. admin's list
    public function index()
    {
        $items = [
            'categories' => [
                'name' => 'Kategorijos',
                'items' => Category::getSubmenu()
            ],
            'texts' => [
                'name' => 'Nustatymai',
                'items' => Setting::orderby('name')->get()
            ]
        ];
        $menu = json_encode(array_map(function($a){
            return $a['name'];
        }, $items));
        return view('admin/app/index', compact("items","menu"));
    }

    //admin. multi lang module call this to get translation
    public function translate()
    {
        $tranHelper = new TranHelper();
        return $tranHelper->getTranslatedValue(Request::all());
        exit();
    }
}
