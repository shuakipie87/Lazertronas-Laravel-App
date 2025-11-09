<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable
{
    use Notifiable;
    //no guarded, cause multi lang has unnecessary fields
    protected $fillable = ['name', 'email', 'surname', 'phone', 'newsletter'];

    //RALATIONSHIPS. each img has one product
    public function reservations()
    {
        return $this->hasMany('App\Reservation');
    }

    //RALATIONSHIPS. each img has one product
    public function affiliates()
    {
        return $this->hasMany('App\CustomersAffiliate');
    }

    public function money()
    {
        return $this->hasMany('App\CustomersMoney');
    }

    public function shares()
    {
        return $this->hasMany('App\CustomersShare');
    }

    const SITE_CATEGORY_ID = 103;

    const MODULE_CATEGORIES = [
        'index' => [
            'name' => 'Mano paskyros informacija', 'slug' => ''
        ],
        'register' => [
            'name' => 'Registruotis', 'slug' => 'registracija'
        ],
        'forgot' => [
            'name' => 'Pamiršau slaptažodį', 'slug' => 'pamirsau'
        ],
        'logout' => [
            'name' => 'Atsijungti', 'slug' => 'atsijungti'
        ],
        'reset' => [
            'name' => 'Slaptažodžio keitimas', 'slug' => 'pakeisti'
        ],
        'reservations' => [
            'name' => 'Mano rezervacijos', 'slug' => 'rezervacijos'
        ],
        'affiliate' => [
            'name' => 'Lojalumo programa', 'slug' => 'lojalumas'
        ],
        'affiliate_money' => [
            'name' => 'Mano uždirbta lojalumo suma', 'slug' => 'lojalumas-suma'
        ],
        'affiliate_reservations' => [
            'name' => 'Rezervacijos per mano lojalumo nuorodą', 'slug' => 'lojalumas-rezervacijos'
        ]
    ];

    public function getFullNameAttribute()
    {
        return $this->name . ' ' . $this->surname;
    }

    public function getActiveAffiliateAttribute()
    {
        $data = Carbon::now()->subMonth(CustomersAffiliate::AFFILIATE_MONTHS);
        return $this->affiliates()->where('created_at', '>', $data->format('Y-m-d H:i:s'))->first();
    }

    public function getAffiliateMoneyAttribute()
    {
        if ($this->activeAffiliate) {
            return $this->activeAffiliate->moneyTotal;
        }
        return 0;
    }
}

class CustomerHelper
{
    public function getModuleCategories()
    {
        $items = [];
        foreach (Customer::MODULE_CATEGORIES as $categoryId => $item) {
            $items[$categoryId] = $this->getModuleCategoryPage($categoryId);
        }
        return $items;
    }

    public function getModuleCategoryPage($categoryId)
    {
        $moduleCategories = Customer::MODULE_CATEGORIES;
        $item = Category::find(Customer::SITE_CATEGORY_ID)->translate();
        $item->category_id = $categoryId;
        if ($categoryId == 'index' && !\Auth::guard('customer')->check()) {
            $customerPage = Category::find(Customer::SITE_CATEGORY_ID)->translate();
            $item->name = $customerPage->name;
        } else {
            $item->name = $moduleCategories[$categoryId]['name'];
        }
        $item->category_link = $item->link . '/' . $moduleCategories[$categoryId]['slug'];
        return $item;
    }


    public function getModuleCurrent($request = false)
    {
        $moduleCategories = Customer::MODULE_CATEGORIES;
        $segments = ($request) ? $request->segments() : \Request::segments();
        $slug = last($segments);
        foreach ($moduleCategories as $category => $item) {
            if ($slug == $item['slug']) {
                return $this->getModuleCategoryPage($category);
            }
        }
        return $this->getModuleCategoryPage('index');
    }
}