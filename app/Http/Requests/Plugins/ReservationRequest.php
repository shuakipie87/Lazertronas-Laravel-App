<?php

namespace App\Http\Requests;

use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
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
            'calendar_id' => 'required',
            'data' => 'required|date_format:Y-m-d',
            'time_from' => 'required|date_format:H:i',
            'time_to' => 'required|date_format:H:i',

            'name' => 'required',
            'phone' => 'required|size:12|regex:/(^[0-9+ ]+$)+/',
            'email' => 'required|email'
        ];
        if(substr($this->input('phone'), 0, 4)!="+370") {
            $rules['phone'] = 'required|regex:/^[0-9+ ]{20}/';
        }
        return $rules;
    }

    public function messages()
    {

        $messages = array(
            'phone.regex' => "Netinkamas lauko \":attribute\" formatas.",
        );
        return $messages;
    }
}