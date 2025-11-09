<?php

namespace App\Http\Requests;

use Request;

use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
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
            'name' => 'required'
        ];
        //rules if update
        if ($this->method() == 'PATCH') {
            $id = Request::segment(3);
            $rules['email'] = 'required|email|unique:admins,email,' . $id;
        } else {
            //rules if create
            $rules = ['pass' => 'required'];
            $rules['email'] = 'required|email|unique:admins,email';
        }
        return $rules;
    }
}