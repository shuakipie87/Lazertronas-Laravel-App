<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Prophecy\Prophecy\Revealer;
use Request;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Validator;
use WebToPay_Factory;

/**
 * Class Reservation
 * @package App
 */
class Discount extends Model
{

    protected $fillable = ['code', 'size', 'weekdays', 'count_max', 'count_now', 'status', 'active_from', 'active_to', 'type'];

    public function order()
    {
        return $this->belongsTo('App\Reservation', 'code', 'discount');
    }

    public function gift()
    {
        return $this->belongsTo('App\Gift', 'id', 'discount_id');
    }

    const TYPE_TRUE = 0;
    const TYPE_GIFT = 1;
    const TYPE_AFFILIATE = 2;
    const TYPE_AFFILIATE_MONEY = 3;

    /**
     * @return mixed|null
     */
    protected function getWeekdaysArrayAttribute() {
        $weekdays = @unserialize($this->weekdays);
        if(is_array($weekdays)) {
            return $weekdays;
        }
        return null;
    }

    protected function getActiveToCarbonAttribute() {
        return Carbon::createFromFormat('Y-m-d', $this->active_to);
    }
    /**
     * @return mixed|null
     */
    protected function getInfoAttribute() {
        if($this->count_now >= $this->count_max) {
            return 'Panaudotas';
        } elseif($this->ActiveToCarbon <  Carbon::now()) {
            return 'Nebegaliojantis';
        }
        return 'Nepanaudotas'; //($this->status==1)?'Neaktyvus':'Aktyvus';
    }
    protected function getInfoNoAttribute() {
        $activeTo = Carbon::createFromFormat('Y-m-d', $this->active_to);
        if($this->count_now >= $this->count_max) {
            return 1;
        } elseif($this->ActiveToCarbon <  Carbon::now()) {
            return 3;
        }
        return ($this->status==1)?3:2;
    }
}

class DiscountHelper {

    /**
     * Check discount code
     *
     * @param $code
     * @param $weekday
     *
     * @return bool
     */
    public function checkDiscountCode($code, $weekday) {
        $discount = Discount::where('code', $code)->where('status', 0)
            ->where(function($query) {
                $query->whereColumn('count_now', '<', 'count_max');
                $query->orwhereNull('count_max');
                $query->orwhere('count_max', 0);
            })
            ->where(function($query) use ($weekday) {
                $query->where('weekdays', 'like', '%"'.$weekday.'"%');
                $query->orwhere('weekdays', 'N;');
            })
            ->where(function($query) {
                $query->whereDate('active_from', '<=', Carbon::now()->format('Y-m-d'));
                $query->orwhereNull('active_from');
            })
            ->where(function($query) {
                $query->whereDate('active_to', '>=', Carbon::now()->format('Y-m-d'));
                $query->orwhereNull('active_to', 'N;');
            })->first();
        if(!$discount && !empty($code)) {
            return $this->checkAffiliateMoney($code);
        }
        if(!$discount && empty($code) && isset($_COOKIE[CustomersAffiliate::AFFILIATE_COOKIE])) {
            return $this->checkAffiliateDiscount();
        }
        return $discount;
    }

    private function checkAffiliateMoney($code) {
        $customerAffiliate = CustomersAffiliate::where('balance_code', $code)->first();
        if($customerAffiliate && CustomersAffiliate::isAffiliateValid($customerAffiliate->slug)) {
            $discount = Discount::where('code', $customerAffiliate->slug)->where('type', Discount::TYPE_AFFILIATE_MONEY)->first();
            if(!$discount) {
                $discount = Discount::create([
                    'code' => $code,
                    'size' => $customerAffiliate->moneyTotal,
                    'weekdays' => 'N;',
                    'count_max' => '1',
                    'type' => Discount::TYPE_AFFILIATE_MONEY
                ]);
            }
            return $discount;
        }
        return NULL;
    }

    private function checkAffiliateDiscount() {
        $affiliateCode = $_COOKIE[CustomersAffiliate::AFFILIATE_COOKIE];
        if(CustomersAffiliate::isAffiliateValid($affiliateCode)) {
            $discount = Discount::where('code', $affiliateCode)->where('type', Discount::TYPE_AFFILIATE)->first();
            if(!$discount) {
                $discount = Discount::create([
                    'code' => $affiliateCode,
                    'size' => CustomersAffiliate::AFFILIATE_DISCOUNT,
                    'weekdays' => 'N;',
                    'count_max' => '100',
                    'type' => Discount::TYPE_AFFILIATE
                ]);
            }
            return $discount;
        }
        return NULL;
    }

    public function checkDiscountCodeGift($discount, $calendarId) {
        if ($discount && $discount->gift && $discount->gift->info && $discount->gift->info->is_super == 1 && $calendarId == 11) {
            return FALSE;
        }
        return TRUE;
    }

    public function changeCountNow($code, $increase = true) {
        $discount = Discount::where('code', $code)->first();

        if($discount) {
            if($increase) {
                $count_now = $discount->count_now + 1;
            } else {
                $count_now = $discount->count_now - 1;
            }
            $discount->update(['count_now' => $count_now]);
        }
    }

    public function getDiscountSize($discount, $selectedTimes, $total) {
        if($discount->type == 1) {
            $gift = Gift::where('discount_id', $discount->id)->first();
            if($gift && $gift->info && $gift->info->is_super==1) {
                $begin = Carbon::createFromFormat('Y-m-d H:i', '2000-01-01'.' '.$selectedTimes[0]);
                $end = Carbon::createFromFormat('Y-m-d H:i', '2000-01-01'.' '.last($selectedTimes));
                $diff = $end->diffInMinutes($begin)/30 + 1;
                $hourPrice = round($total / $diff,0);
                return $hourPrice * 2;
            }
        }
        return $discount->size;
    }
}