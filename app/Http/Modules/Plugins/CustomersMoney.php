<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;

class CustomersMoney extends Authenticatable
{
    //no guarded, cause multi lang has unnecessary fields
    protected $fillable = ['affiliate_code', 'balance_code', 'type', 'total', 'customer_id'];
    protected $table = 'customers_money';

    const MONEY_TYPE_ORDER = 0;
    const MONEY_TYPE_EXPIRED = 1;

    public function customer()
    {
        return $this->belongsTo('App\Customer');
    }

    public function reservation()
    {
        return $this->belongsTo('App\Reservation', 'balance_code', 'discount');
    }

    static function addCustomerMoney($code) {
        $discount = Discount::where('code', $code)->where('type', Discount::TYPE_AFFILIATE_MONEY)->first();
        if($discount) {
            $affiliate = CustomersAffiliate::where('balance_code', $code)->first();
            if($affiliate && $affiliate->customer) {
                CustomersMoney::create([
                    'balance_code' => $code, 'type' => CustomersMoney::MONEY_TYPE_ORDER, 'total' => $discount->size,
                    'customer_id' => $affiliate->customer->id, 'affiliate_code' => $affiliate->slug
                ]);
                $code = str_random(10);
                $affiliate->update(['balance_code' => $code]);
            }
        }
    }

    static function addCustomerExpiredMoney($customer) {
        if($customer->affiliates) {
            $affiliate = $customer->affiliates()->orderBy('id', 'DESC')->first();
            if ($affiliate && CustomersMoney::where('affiliate_code', $affiliate->slug)->where('type', CustomersMoney::MONEY_TYPE_EXPIRED)->count() == 0) {
                CustomersMoney::create([
                    'balance_code' => $affiliate->balance_code, 'type' => CustomersMoney::MONEY_TYPE_EXPIRED, 'total' => $affiliate->moneyCurrent,
                    'customer_id' => $affiliate->customer->id, 'affiliate_code' => $affiliate->slug
                ]);
            }
        }
    }
}