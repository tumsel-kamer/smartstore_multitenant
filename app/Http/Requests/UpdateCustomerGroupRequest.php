<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerGroupRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user()->can('edit-customers');
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:customer_groups,name,'.$this->route('customerGroup')->id,
            'description' => 'nullable|string|max:500',
            'discount_rate' => 'nullable|numeric|between:0,100',
            'is_active' => 'boolean'
        ];
    }
}
