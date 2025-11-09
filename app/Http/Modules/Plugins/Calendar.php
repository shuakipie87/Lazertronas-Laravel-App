<?php

namespace App;

use Request;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

/**
 * Class Calendar
 * @package App
 */
class Calendar extends Model
{
    CONST CATEGORY_ID = 12;

    CONST CITIES = ['Miestas', 'Kaunas', 'Klaipėda', 'Šiauliai'];

    const MONTHS_NAMES = ['', 'Sausis', 'Vasaris', 'Kovas', 'Balandis', 'Gegužė', 'Birželis', 'Liepa', 'Rugpjūtis', 'Rugsėjis', 'Spalis', 'Lapkritis', 'Gruodis'];

    const WEEKDAYS_NAMES = ['', 'Pirmadienis', 'Antradienis', 'Trečiadienis', 'Ketvirtadienis', 'Penktadienis', 'Šeštadienis', 'Sekmadienis'];

    protected $fillable = ['name', 'city', 'address', 'body', 'slug', 'phone', 'email', 'extra_text', 'players_fee', 'time_for_cleanup', 'sms_text'];

    //RALATIONSHIPS. one calendar has many prices
    public function prices()
    {
        return $this->hasMany('App\CalendarsPrice');
    }

    /**
     * Get link attribute [$item->link]
     *
     * @return null|string
     */
    protected function getCityNameAttribute()
    {
        $cities = self::CITIES;
        return (isset($cities[$this->city]))?$cities[$this->city]:null;
    }

    /**
     * Get link attribute [$item->link]
     *
     * @return string
     */
    protected function getLinkAttribute()
    {
        $categoryHelper = new CategoryHelper();
        return $categoryHelper->getUrlByLang(self::CATEGORY_ID).'/'.$this->slug;
    }

    protected function getPricesArrayAttribute() {
        return $this->prices()->where(function($q) {
            $q->whereNull('data');
            $q->orWhere('data', '0000-00-00');
        })->pluck('price', 'time')->toArray();
    }

    protected function getPricesWeekendArrayAttribute() {
        return $this->prices()->where('data', CalendarsPrice::WEEKEND_DATE)->pluck('price', 'time')->toArray();
    }

    protected function getPricesFridayArrayAttribute() {
        return $this->prices()->where('data', CalendarsPrice::FRIDAY_DATE)->pluck('price', 'time')->toArray();
    }
}

class CalendarHelper
{
    public $nowData = null;
    public $selectedData = null;

    /**
     * CalendarHelper constructor.
     *
     * @param null $nowData
     * @param null $selectedData
     */
    public function __construct($nowData = null, $selectedData = null)
    {
        $this->nowData = ($nowData)?Carbon::createFromFormat('Y-m-d H:i', $nowData):Carbon::now();
        $this->selectedData = ($selectedData)?Carbon::createFromFormat('Y-m-d H:i', $selectedData):$this->nowData;
    }

    /**
     * Get selected data by format
     *
     * @return array
     */
    public function getSelectedDataInfo() {
        return [
            'Y' => $this->selectedData->format('Y'),
            'm' => $this->selectedData->format('m'),
            'mName' => Calendar::MONTHS_NAMES[$this->selectedData->format('n')],
            'd' => $this->selectedData->format('d'),
            'f' => $this->selectedData->format('Y-m-d H:i'),
            'Ym' => $this->selectedData->format('Y-m'),
        ];
    }

    /**
     * Prepare selected data from calendar selectors
     *
     * @param null $request
     */
    public function setSelectedData($request = null) {
        if(!$request || !$request->input('selected_month')) {
            $selectedData = $this->nowData;
        } elseif($request && empty($request->input('selected_day'))) {
            $selectedData = Carbon::createFromFormat('Y-m', $request->input('selected_month'));
            if (!$selectedData->isCurrentMonth()) {
                $selectedData = Carbon::createFromFormat('Y-m-d', $request->input('selected_month') . '-1');
            }
        } else {
            $selectedData = Carbon::createFromFormat('Y-m-d', $request->input('selected_month').'-'.$request->input('selected_day'));
        }
        if(!$selectedData->isToday()) {
            $selectedData->setTime(0,0,0);
        }
        $this->selectedData = $selectedData;
    }

    /**
     * Get current months array
     *
     * @param int $showMonths
     *
     * @return array
     */
    public function getCalendarMonths($showMonths = 3)
    {
        $items = [];
        $i = 1;
        $now = $this->nowData->copy();
        $nowLoop = $now;
        while ($i <= $showMonths) {
            $key = $nowLoop->format('Y-m');
            $items[$key] = Calendar::MONTHS_NAMES[$nowLoop->format('n')] . ', ' . $nowLoop->format('Y');
            $nowLoop = $nowLoop->addMonthsNoOverflow(1);
            $i++;
        }
        return $items;
    }

    public function getCalendarNextMonthName()
    {
        $now = $this->nowData->copy()->addMonthsNoOverflow(2);
        $selectedData = $this->selectedData->copy()->addMonthsNoOverflow(1);
        if($selectedData < $now) {
            return Calendar::MONTHS_NAMES[$selectedData->format('n')];
        }
        return null;
    }

    /**
     * Get calendar days by month
     *
     * @return array
     */
    public function getCalendarDays()
    {
        $nowData = $this->nowData->copy();
        $selectedData = $this->selectedData->copy();
        if($selectedData->isSameMonth($nowData)) {
            $weekDay = $nowData->format('N');
            return [
                'first' => $nowData->format('d'),
                'last' => $nowData->lastOfMonth()->format('d'),
                'weekday' => $weekDay
            ];
        } else {
            $weekDay = $selectedData->firstOfMonth()->format('N');
            return [
                'first' => $selectedData->firstOfMonth()->format('d'),
                'last' => $selectedData->copy()->lastOfMonth()->format('d'),
                'weekday' => $weekDay
            ];
        }
    }

    /**
     * Get reservation times by date
     *
     * @return array
     */
    public function getCalendarTimes($calendarId = null)
    {

        $selectedDataBegin = $this->selectedData->copy();
        $selectedDataEnd = $this->selectedData->copy();
        $nowData = $this->nowData->copy();
        $items = [];
        $begin = $selectedDataBegin->modify('08:00:00');
        $end = $selectedDataEnd->copy()->addDay()->startOfDay();
        $reservationHelper = new ReservationHelper();
        $busyTimes = $reservationHelper->getReservationTimesByData($calendarId, $selectedDataBegin->format('Y-m-d'));

        $calendarPriceHelper = new CalendarsPriceHelper();
        $price = 0;
        while($begin <= $end) {
            if($calendarId) {
                $price = $calendarPriceHelper->getCalendarTimePrice(
                    $calendarId,
                    $this->selectedData->format('Y-m-d'),
                    $begin->format('H:i')
                );
            }
            
            $items[] = [
                'key' => ($begin->format('H:i')=='00:00')?'23:59':$begin->format('H:i'),
                'data' => $begin->format('H : i'),
                'price' => $price,
                'busy' => ($begin <= $nowData || in_array($begin->format('H:i'), $busyTimes))?true:false
            ];
            $begin = $begin->addMinutes(30);
        }

        return $items;
    }



    /**
     * Get current calendar by url
     *
     * @param $request
     *
     * @return Calendar|null
     */
    public function getCurrent($request = false)
    {
        $i = Category::MAX_LEVEL+2;
        $segments = ($request)?$request->segments():Request::segments();
        while ($i > 0) {
            $slug = @$segments[$i];
            $calendars = Calendar::where('slug', $slug)->get();
            foreach ($calendars as $item) {
                $categoryId = Calendar::CATEGORY_ID;
                $categoryHelper = new CategoryHelper();
                $url = substr($categoryHelper->getUrlByLang($categoryId).'/'.$item->slug, 1);
                if (($request)?$request->is($url . '*'):Request::is($url . '*')) {
                    return $item;
                }
            }
            $i--;
        }
        return NULL;
    }

    /**
     * Get client city by IP
     *
     * @return null
     */
    public function getClientCityByIp() {
        $ip = (isset($_SERVER['REMOTE_ADDR']))?$_SERVER['REMOTE_ADDR']:null;
        $query = @unserialize(file_get_contents('http://ip-api.com/php/'.$ip));
        if($query && $query['status'] == 'success') {
            return $query['city'];
        }
        return null;
    }

    /**
     * Get calendar by city
     *
     * @param null|string $city
     *
     * @return Model
     */
    private function getUserIpAddr(){
        if(!empty($_SERVER['HTTP_CLIENT_IP'])){
            //ip from share internet
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
            //ip pass from proxy
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        }else{
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }

    public function getCalendarsByCity($city = null) {
        $city = (empty($city))?$this->getClientCityByIp():$city;
        $cityId = array_search($city, Calendar::CITIES);
        if($cityId) {
            $items = Calendar::where('city', $cityId);
            //echo $this->getUserIpAddr();
//            if(!in_array($this->getUserIpAddr(), ['46.249.171.56', '88.119.195.214', '85.206.9.165', '78.63.189.72'])) {
//                $items = $items->where('id', '!=', 11);
//            }
            if($items->count() > 0) {
                return $items->orderBy('priority', 'DESC')->get();
            }
        }
        return Calendar::orderBy('priority', 'DESC')->get();
    }

    /**
     * Get cities list
     *
     * @return array
     */
    public function getCities() {
        $cities = Calendar::CITIES;
        unset($cities[0]);
        $items = [];
        foreach ($cities as $id => $city) {
            $calendars = $this->getCalendarsByCity($city);
            $items[$id] = [
                'id' => $id,
                'name' => $city,
                'calendars' => $calendars,
                'calendarsLayoutCols' => $this->getCalendarsLayoutCols($calendars)
            ];
        }
        return $items;
    }

    /**
     * Get calendars col class for layout
     * @param array $calendars
     *
     * @return string
     */
    public function getCalendarsLayoutCols($calendars = []) {
        switch (count($calendars)) {
            case 4:
                $cols = 'col-sm-3';
                break;
            case 3:
                $cols = 'col-sm-4';
                break;
            case 2:
                $cols = 'col-sm-6';
                break;
            case 1:
                $cols = 'col-sm-12';
                break;
            default:
                $cols = 'col-sm-2';
        }
        return $cols;
    }

}