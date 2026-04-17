<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_id'   => 'required|exists:users,id',
            'coupon_id' => 'nullable|exists:coupons,id',
            'total'     => 'required|integer|min:0',
            'currency'  => 'required|string|size:3',
            'status'    => 'required|in:pending,paid,failed,refunded',
            'external_ref' => 'nullable|string|max:255'
        ];
    }
}
