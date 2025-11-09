<?php

namespace App\Http\Requests;

use App\OrdersSetting;
use Illuminate\Foundation\Http\FormRequest;

use \Cart;
use Illuminate\Http\Request;


class ContactRequest extends FormRequest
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
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ];
        return $rules;
    }
}