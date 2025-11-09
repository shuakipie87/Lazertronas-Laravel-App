<?php

namespace App\Http\Controllers;

use App\CalendarHelper;
use App\CalendarsPrice;
use App\CalendarsPriceHelper;
use App\CalendarsTime;
use App\CategoryHelper;
use App\Priority;
use App\TranHelper;
use Illuminate\Support\Str;
use Request;
use Response;
use File;
use Config;
use Session;

use App\Calendar;
use App\Tran;

use App\Http\Requests\CalendarRequest;

class CalendarController extends Controller
{

    public function __construct()
    {
        $this->tranHelper = new TranHelper();
    }

    /**
     * Admin. Calendars list
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function index()
    {
        $items = Calendar::where("id", ">", 0);
        $items = $items->orderby('priority', 'DESC')->paginate(50);
        return view('admin/calendar/index', compact("items"));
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
        $calendarHelper = new CalendarHelper(null, '2030-01-01 00:00');
        $calendarTimes = $calendarHelper->getCalendarTimes();
        return view('admin/calendar/create', compact('id', 'calendarTimes'));
    }

    /**
     * Admin. save new
     *
     * @param CalendarRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(CalendarRequest $request)
    {
        $item = Calendar::create($request->all());
        $item->update(["slug" => Str::slug($request->input("slug"))]);
        $priority = new Priority(Calendar::where('id', '>', 0), $item);
        $priority->addPriority();
        $calendarsPriceHelper = new CalendarsPriceHelper();
        $calendarsPriceHelper->setCalendarPrices($item->id, $request->input("prices"));
        $calendarsPriceHelper->setCalendarPrices($item->id, $request->input("prices_weekend"), CalendarsPrice::WEEKEND_DATE);
        $calendarsPriceHelper->setCalendarPrices($item->id, $request->input("prices_friday"), CalendarsPrice::FRIDAY_DATE);
        return redirect()->action('CalendarController@index');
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
        $item = Calendar::findorFail($id);
        $calendarHelper = new CalendarHelper(null, '2030-01-01 00:00');
        $calendarTimes = $calendarHelper->getCalendarTimes();
        return view('admin/calendar/edit', compact('item', 'calendarTimes'));
    }

    /**
     * Admin. save edit
     *
     * @param $id
     * @param CalendarRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update($id, CalendarRequest $request)
    {
        $item = Calendar::findorFail($id);
        $item->update($request->all());
        $item->update(["slug" => Str::slug($request->input("slug"))]);
        $item->update(["time_for_cleanup" => ($request->input("time_for_cleanup") == 1)?1:0]);
        $calendarsPriceHelper = new CalendarsPriceHelper();
        $calendarsPriceHelper->setCalendarPrices($id, $request->input("prices"));
        $calendarsPriceHelper->setCalendarPrices($item->id, $request->input("prices_weekend"), CalendarsPrice::WEEKEND_DATE);
        $calendarsPriceHelper->setCalendarPrices($item->id, $request->input("prices_friday"), CalendarsPrice::FRIDAY_DATE);
        return redirect()->action('CalendarController@index')->with(['page' => Session::get('Calendar_page'), 'search' => Session::get('Calendar_search')]);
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
        $item = Calendar::findorFail($id);
        $item->prices()->delete();
        $item->delete();
        $priority = new Priority(Calendar::where('id', '>', 0));
        $priority->fixPriorities();
        //redirect with last page, search
        return redirect()->action('CalendarController@index')->with(['page' => Session::get('Calendar_page'), 'search' => Session::get('Calendar_search')]);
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
        $item = Calendar::findorFail($id);
        $priority = new Priority(Calendar::where('id', '>', 0), $item);
        $priority->updatePriority(true);
        return redirect()->action('CalendarController@index');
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
        $item = Calendar::findorFail($id);
        $priority = new Priority(Calendar::where('id', '>', 0), $item);
        $priority->updatePriority(false);
        return redirect()->action('CalendarController@index');
    }

    //no used, but laravel should has it for resource route
    public function show()
    {
        return view('admin/calendar/show');
    }

}
