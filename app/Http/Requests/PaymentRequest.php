<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;


class PaymentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'order_id'     => 'required|exists:orders,id',
            'provider'     => 'required|string|max:50',
            'provider_ref' => 'nullable|string|max:255',
            'amount'       => 'required|integer|min:0',
            'currency'     => 'required|string|size:3',
            'status'       => 'required|in:pending,succeeded,failed,refunded',
            'payload_json' => 'nullable|array',
        ];
    }
}