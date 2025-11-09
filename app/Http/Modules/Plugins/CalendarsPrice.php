<?php

namespace App;

use Prophecy\Prophecy\Revealer;
use Request;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Validator;

/**
 * Class Reservation
 * @package App
 */
class CalendarsPrice extends Model
{
    const WEEKEND_DATE = '2000-01-01';
    const FRIDAY_DATE = '2010-01-01';

    protected $fillable = ['calendar_id', 'data', 'time', 'price', 'comment', 'item_time'];

    //RALATIONSHIPS. each img has one product
    public function calendar()
    {
        return $this->belongsTo('App\Calendar');
    }

    protected function getTimeShortAttribute() {
        return substr($this->time, 0, 5);
    }

    protected function getDataByItemTimeAttribute() {
        return implode(', ', CalendarsPrice::where('item_time',  $this->item_time)
            ->groupBy('data')->orderBy('data')->pluck('data')->toArray());
    }

    protected function getCommentByItemTimeAttribute() {
        return CalendarsPrice::where('item_time',  $this->item_time)->first()->comment;
    }

    protected function getPricesByItemTimeAttribute() {
        return CalendarsPrice::where('item_time',  $this->item_time)->groupBy('time')->get();
    }

    protected function getPricesArrayAttribute() {

        return CalendarsPrice::where('data', $this->data)->where('calendar_id', $this->calendar_id)->pluck('price', 'time')->toArray();
        //return CalendarsPrice::where('data',  $this->data)->pluck('price', 'time')->toArray();
    }
}

class CalendarsPriceHelper {

    /**
     * Set calendar time price
     *
     * @param $calendarId
     * @param $prices
     * @param null $data
     * @param null $comment
     *
     * @return null
     */
    public function setCalendarPrices($calendarId, $prices, $data = null, $comment = null, $item_time = null) {
        $calendar = Calendar::find($calendarId);

        if(!$calendar) {
            return null;
        }
        if(empty($data) || $data == CalendarsPrice::WEEKEND_DATE  || $data == CalendarsPrice::FRIDAY_DATE) {
            $item_time = null;
        } elseif(empty($item_time)) {
            $item_time = time();
        }
        foreach ($prices as $time => $price) {
            foreach (explode(',', $data) as $dataOne) {
                if(empty($dataOne)) {
                    $calendarPrice = CalendarsPrice::where('calendar_id', $calendarId)->where(function($q) {
                        $q->whereNull('data');
                        $q->orWhere('data', '0000-00-00');
                    })->where('time', $time)->first();
                } else {
                    $calendarPrice = CalendarsPrice::where('calendar_id', $calendarId)->where('data', trim($dataOne))
                        ->where('time', $time)->first();
                }

                if($calendarPrice) {
                    $calendarPrice->update([
                        'price' => ($price>0)?$price:trans('db.calendarPriceDefault'),
                        'comment' => $comment
                    ]);
                } else {
                    $cp = CalendarsPrice::create([
                        'calendar_id' => $calendarId,
                        'time' => $time,
                        'price' => ($price>0)?$price:trans('db.calendarPriceDefault'),
                        'comment' => $comment,
                        'item_time' => $item_time
                    ]);
                    if(!empty(trim($dataOne))) {
                        $cp->update(['data' => trim($dataOne)]);
                    }
                }
            }
        }
    }

    /**
     * Get calendar time price
     *
     * @param $calendarId
     * @param null $data
     * @param null $time
     *
     * @return null
     */
    public function getCalendarTimePrice($calendarId, $data = null, $time = null) {
        if($time == '00:00') {
            $time = '23:59';
        }
        $calendar = Calendar::find($calendarId);

        if(!$calendar) {
            return null;
        }
        $calendarPrice = CalendarsPrice::where('calendar_id', $calendarId)->where('data', $data)
            ->where('time', $time)->first();
        if(!$calendarPrice) {
            $calendarPrice = CalendarsPrice::where('calendar_id', $calendarId)->where(function($q) {
                $q->whereNull('data');
                $q->orWhere('data', '0000-00-00');
            })->where('time', $time)->first();
            if(Carbon::createFromFormat('Y-m-d', $data)->format('N') == 5) {
                $calendarPriceWeekend = CalendarsPrice::where('calendar_id', $calendarId)->where('data', CalendarsPrice::FRIDAY_DATE)
                    ->where('time', $time)->first();
                if($calendarPriceWeekend) {
                    $calendarPrice = $calendarPriceWeekend;
                }
            }
            if(Carbon::createFromFormat('Y-m-d', $data)->format('N') > 5) {
                $calendarPriceWeekend = CalendarsPrice::where('calendar_id', $calendarId)->where('data', CalendarsPrice::WEEKEND_DATE)
                    ->where('time', $time)->first();
                if($calendarPriceWeekend) {
                    $calendarPrice = $calendarPriceWeekend;
                }
            }


        }

        if($calendarPrice) {
            return $calendarPrice->price;
        }
        return null;
    }
}