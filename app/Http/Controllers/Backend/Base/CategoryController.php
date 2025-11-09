<?php

namespace App\Http\Controllers;

use App\Category;
use App\CategoryHelper;
use App\Http\Requests\CategoryRequest;
use App\Priority;
use App\Tran;
use App\TranHelper;
use Auth;
use Config;
use DB;
use Illuminate\Support\Str;
use Redirect;
use Request;
use Response;
use URL;

class CategoryController extends Controller
{

    /**
     * CategoryController constructor.
     */
    public function __construct()
    {
        $this->categoryHelper = new CategoryHelper();
        $this->tranHelper = new TranHelper();
    }

    /**
     * Admin. categories list
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $items = $this->categoryHelper->getSubmenu(null, true);
        $adminItems = $this->categoryHelper->getSubmenu(null, true, true);
        $maxLevel = Category::MAX_LEVEL;
        $categoryHelper = $this->categoryHelper;
        return view('admin/category/index', compact("items", "adminItems", "maxLevel", 'categoryHelper'));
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
        return view('admin/category/create', compact('id'));
    }

    /**
     * Admin. save new
     *
     * @param int $id
     * @param CategoryRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store($id, CategoryRequest $request)
    {
        $item = Category::create($request->all());
        if ($id > 0) {
            $item->update(["parent_id" => $id]);
        }
        $item->update(["slug" => Str::slug($request->input("slug"))]);
        $priority = new Priority(Category::where('parent_id', ($id==0)?NULL:$id)->whereNull('admin'), $item);
        $priority->addPriority();
        //if multi lang save values
        $this->tranHelper->setItemTranslations($item->id, Request::segment(2), $request);
        return redirect()->action('CategoryController@index');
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
        $item = Category::findorFail($id);
        return view('admin/category/edit', compact('item'));
    }

    /**
     * Admin. save edit
     *
     * @param int $id
     *
     * @param CategoryRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update($id, CategoryRequest $request)
    {
        $item = Category::findorFail($id);
        $item->update($request->all());
        $item->update(["slug" => Str::slug($request->input("slug"))]);
        if ($request->input("hide") != 1) {
            $item->update(["hide" => NULL]);
        }
        //if multi lang save values
        $this->tranHelper->setItemTranslations($item->id, Request::segment(2), $request);
        return redirect()->action('CategoryController@index');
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
        $item = Category::findorFail($id);
        Category::where("parent_id", $item->id)->delete();
        $this->tranHelper->removeItemTranslations($item->id, Request::segment(2));
        $item->delete();
        $priority = new Priority(Category::where('parent_id', $item->parent_id)->where('admin', $item->admin));
        $priority->fixPriorities();
        return redirect()->action('CategoryController@index');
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
        $item = Category::findorFail($id);
        $priority = new Priority(Category::where('parent_id', $item->parent_id)->where('admin', $item->admin), $item);
        $priority->updatePriority(false);
        return redirect()->action('CategoryController@index');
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
        $item = Category::findorFail($id);
        $priority = new Priority(Category::where('parent_id', $item->parent_id)->where('admin', $item->admin), $item);
        $priority->updatePriority(true);
        return redirect()->action('CategoryController@index');
    }

    public function show() {
        abort(404);
    }
}
