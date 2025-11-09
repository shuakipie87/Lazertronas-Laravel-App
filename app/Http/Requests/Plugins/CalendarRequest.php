<?php

namespace App\Http\Requests;

use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;

class CalendarRequest extends FormRequest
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
            'city' => 'required',
            'name' => 'required',
            'prices.*' => 'required|numeric'
        ];
        //rules if update
        if ($this->method() == 'PATCH') {
            $id = Request::segment(3);
            $rules['slug'] = 'required|unique:calendars,slug,' . $id;
        } else {
            //rules if create
            $rules['slug'] = 'required|unique:calendars,slug';
        }
        return $rules;
    }

    public function all($keys = null)
    {
        $input = parent::all();
        //if slug is empty, slug = name
        if (empty($input['slug']) && !empty($input['name'])) {
            $input['slug'] = $input['name'];
        }
        $this->replace($input);
        return parent::all();
    }
}