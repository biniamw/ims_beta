<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentOrderSaveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(Request $request)
    {
        $cashCreditType = config('dn_constants.cash_credit_payment_type');

            $isFiscalProcess = $request->process_type == config('dn_constants.with_process_type')
            && $request->receipt_type == config('dn_constants.fiscal_receipt_type');
        $isManualProcess = $request->process_type == config('dn_constants.with_process_type')
            && $request->receipt_type == config('dn_constants.manual_receipt_type');
        $commonUniqueRule = [
            Rule::unique('dn_invoices')->where(function ($query) use ($request) {
                return $query
                    ->where('mrc_no', $request->mrc_no)
                    ->where('fs_no', $request->fs_no)
                    ->where('receipt_no', $request->receipt_no);
            })->ignore($request->paymentOrderID, 'id')
        ];
        return [
        'patient' => ['required'],
        'invoice_type' => ['required'],
        'percentamount' => [
            'required_if:invoice_type,' . $cashCreditType,
            'nullable',
            'numeric',
            Rule::when($request->invoice_type == $cashCreditType, ['min:1', 'max:99']),
        ],
        'creditpercentamount' => [
            'required_if:invoice_type,' . $cashCreditType,
            'nullable',
            'numeric',
            Rule::when($request->invoice_type == $cashCreditType, ['min:1', 'max:99']),
        ],
    ];
    }
}