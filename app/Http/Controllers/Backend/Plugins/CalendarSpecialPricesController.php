<?php

namespace App\Http\Controllers;

use App\CalendarHelper;
use App\CalendarsPrice;
use App\CalendarsPriceHelper;
use App\CalendarsTime;
use App\CategoryHelper;
use App\Http\Requests\CalendarSpecialRequest;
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

class CalendarSpecialPricesController extends Controller
{

    public function __construct()
    {
        $this->tranHelper = new TranHelper();
    }

    /**
     * Admin. Calendars list
     *
     * @param $id
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function index($id)
    {
        $calendar = Calendar::findOrFail($id);
        $items = CalendarsPrice::select('item_time')->where('calendar_id', $id)->whereNotNull('item_time')
            ->groupby('item_time')->paginate(50);
        return view('admin/calendarSpecial/index', compact("items", 'calendar'));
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
        $calendar = Calendar::findOrFail($id);
        $calendarHelper = new CalendarHelper(null, '2030-01-01 00:00');
        $calendarTimes = $calendarHelper->getCalendarTimes();
        return view('admin/calendarSpecial/create', compact('id', 'calendarTimes', 'calendar'));
    }

    /**
     * Admin. save new
     *
     * @param CalendarSpecialRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(CalendarSpecialRequest $request)
    {
        $calendarsPriceHelper = new CalendarsPriceHelper();
        $calendarsPriceHelper->setCalendarPrices(
            $request->input("calendar_id"),
            $request->input("prices"),
            $request->input("data"),
            $request->input("comment")
        );
        return redirect()->action('CalendarSpecialPricesController@index', $request->input("calendar_id"));
    }

    /**
     * Admin. edit
     *
     * @param $data
     *
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit($data)
    {
        $item = CalendarsPrice::where('item_time',  $data)->first();
        if(!$item) {
            abort(404);
        }
        $calendar = Calendar::findorFail($item->calendar_id);
        $calendarHelper = new CalendarHelper(null, '2030-01-01 00:00');
        $calendarTimes = $calendarHelper->getCalendarTimes();
        return view('admin/calendarSpecial/edit', compact('calendar', 'item', 'calendarTimes'));
    }

    /**
     * Admin. save edit
     *
     * @param $data
     * @param CalendarSpecialRequest $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update($data, CalendarSpecialRequest $request)
    {
        $item = CalendarsPrice::where('item_time',  $data)->first();

        $oldDatas = array_diff(
            explode(',', $request->input("data_old")),
            explode(',', $request->input("data"))
        );
        CalendarsPrice::whereIn('data', $oldDatas)->delete();

        $calendarsPriceHelper = new CalendarsPriceHelper();
        $calendarsPriceHelper->setCalendarPrices(
            $request->input("calendar_id"),
            $request->input("prices"),
            $request->input("data"),
            $request->input("comment"),
            $data
        );
        return redirect()->action('CalendarSpecialPricesController@index', $request->input("calendar_id"));
    }

    /**
     * Admin. destroy
     *
     * @param $data
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($data)
    {
        $item = CalendarsPrice::where('item_time',  $data)->first();
        if(!$item) {
            abort(404);
        }
        CalendarsPrice::where('item_time',  $data)->delete();
        return redirect()->action('CalendarSpecialPricesController@index', $item->calendar_id);
    }

    //no used, but laravel should has it for resource route
    public function show()
    {
        abort(404);
    }

}
