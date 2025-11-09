<?php

namespace App\Http\Requests;

use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;

class DiscountRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {

        $rules = [
            'size' => 'required|numeric',
            //'count_max' => 'numeric',
            //'active_from' => 'date_format:Y-m-d',
            //s'active_to' => 'date_format:Y-m-d'
        ];
        //rules if update
        if ($this->method() == 'PATCH') {
            $id = Request::segment(3);
            $rules['code'] = 'required|unique:discounts,code,' . $id;
        } else {
            //rules if create
            $rules['code'] = 'required|unique:discounts,code';
        }
        return $rules;
    }

    public function attributes()
    {
        return [
            'size' => 'Dydis',
            'count_max' => 'Panaudojimų kartai',
            'active_from' => 'Galioja nuo',
            'active_to' => 'Galioja iki'
        ];
    }
}