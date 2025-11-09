<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;

class CustomersAffiliate extends Authenticatable
{
    //no guarded, cause multi lang has unnecessary fields
    protected $fillable = ['slug', 'balance_code'];

    const AFFILIATE_MONTHS = 6;
    const AFFILIATE_CATEGORY = 105;
    const AFFILIATE_COOKIE = 'lazertronas_affiliate';
    const AFFILIATE_MONEY = 5;
    const AFFILIATE_DISCOUNT = 5;

    public function customer()
    {
        return $this->belongsTo('App\Customer');
    }

    //RALATIONSHIPS. each img has one product
    public function reservations()
    {
        return $this->hasMany('App\Reservation', 'affiliate', 'slug');
    }

    public function reservationsNotSelf()
    {
        $balanceCodes = $this->customer->money->pluck('balance_code')->toArray();
        return $this->reservations()->where(function($query) {
            $query->where('customer_id', '!=', $this->customer_id);
            $query->orWhereNull('customer_id');
        })->where(function($query) use ($balanceCodes) {
            $query->whereNotIn('discount', $balanceCodes);
            $query->orWhereNull('discount');
        });
    }

    public function getLinkAttribute() {
        return url(Category::find(CustomersAffiliate::AFFILIATE_CATEGORY)->link.'/'.$this->slug);
    }

    public function getInvalidAtAttribute() {
        return $this->created_at->subMonth(CustomersAffiliate::AFFILIATE_MONTHS);
    }

    public function getMoneyTotalAttribute() {
        $reservations = $this->reservationsNotSelf->whereIn('status', [Reservation::STATUS_PAID, Reservation::STATUS_CACHE]);
        if($reservations) {
            return $reservations->count() * CustomersAffiliate::AFFILIATE_MONEY;
        }
        return 0;
    }

    public function getMoneyPaidAttribute() {
        return $this->customer->money()->where('affiliate_code', $this->slug)->sum('total');
    }

    public function getMoneyCurrentAttribute() {
        return $this->MoneyTotal - $this->MoneyPaid;
    }

    static function addAffiliateCookie() {
        $slug = last(\Request::segments());
        $isValid = CustomersAffiliate::isAffiliateValid($slug);
        if($isValid) {
            $expired = time() + 3600 * 24 * 30 * CustomersAffiliate::AFFILIATE_MONTHS;
            setcookie(CustomersAffiliate::AFFILIATE_COOKIE, $slug, $expired, '/');
        }
    }

    static function isAffiliateValid($slug) {
        $affiliate = CustomersAffiliate::where('slug', $slug)->first();
        $data = Carbon::now()->subMonth(CustomersAffiliate::AFFILIATE_MONTHS);
        if($affiliate->created_at > $data->format('Y-m-d H:i:s')) {
            return TRUE;
        }
        return FALSE;
    }
}