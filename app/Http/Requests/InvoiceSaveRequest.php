<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvoiceSaveRequest extends FormRequest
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
        // $id = $request->invoiceID;
        // $mrc = $request->mrc_no;
        // $fs = $request->fs_no;
        // $rcn = $request->receipt_no;

        // return [
        //     'invoice_type' => ['required'],
        //     'payment_order' => ['required_if:invoice_type,'.config('dn_constants.payment_order_invoice_reference')],
        //     'patient' => ['required'],
        //     'pos' => ['required'],
        //     'process_type' => ['required'],
        //     'receipt_type' => ['required_if:process_type,'.config('dn_constants.with_process_type')],
        //     'mrc_no' => Rule::requiredIf(function () use ($request) {
        //         return ($request->process_type == config('dn_constants.with_process_type')) && ($request->receipt_type == config('dn_constants.fiscal_receipt_type'));
        //     }),
        //     'fs_no' => Rule::requiredIf(function () use ($request) {
        //         return ($request->process_type == config('dn_constants.with_process_type')) && ($request->receipt_type == config('dn_constants.fiscal_receipt_type'));
        //     }),
        //     'receipt_no' => Rule::requiredIf(function () use ($request) {
        //         return ($request->process_type == config('dn_constants.with_process_type')) && ($request->receipt_type == config('dn_constants.fiscal_receipt_type'));
        //     }),
        //     'doc_no' => Rule::requiredIf(function () use ($request) {
        //         return ($request->process_type == config('dn_constants.with_process_type')) && ($request->receipt_type == config('dn_constants.manual_receipt_type'));
        //     }),
        //     'fs_no' => [
        //         Rule::unique('dn_invoices')->where(function ($query) use($mrc, $fs, $rcn) {
        //             return $query
        //                 ->where('mrc_no', $mrc)
        //                 ->where('fs_no', $fs)
        //                 ->where('receipt_no', $rcn);
        //         })->ignore($id, 'id')],
        //     'receipt_no' => [
        //         Rule::unique('dn_invoices')->where(function ($query) use($mrc, $fs, $rcn) {
        //             return $query
        //                 ->where('mrc_no', $mrc)
        //                 ->where('fs_no', $fs)
        //                 ->where('receipt_no', $rcn);
        //         })->ignore($id, 'id')],

        //     'payment_type' => ['required'],
        //     'invoice_date' => ['required'],
        //     'service' => ['required', 'array', 'min:1'],
        //     'service.*'  => ['required', 'numeric', 'distinct'],
        //     'qty' => ['required', 'array', 'min:1'],
        //     'qty.*'  => ['required', 'numeric'],
        //     'discount' => ['required', 'array', 'min:0'],
        //     'discount.*'  => ['required', 'numeric'],
        // ];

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
        })->ignore($request->invoiceID, 'id')
    ];

    return [
        'invoice_type' => ['required'],
        'payment_order' => ['required_if:invoice_type,'.config('dn_constants.payment_order_invoice_reference')],
        'patient' => ['required'],
        'pos' => ['required'],
        'process_type' => ['required'],
        'receipt_type' => ['required_if:process_type,'.config('dn_constants.with_process_type')],

        // Conditional rules
        'mrc_no' => Rule::requiredIf($isFiscalProcess),
        'fs_no' => array_merge(
            [Rule::requiredIf($isFiscalProcess)],
            $isFiscalProcess ? $commonUniqueRule : []
        ),
        'receipt_no' => array_merge(
            [Rule::requiredIf($isFiscalProcess)],
            $isFiscalProcess ? $commonUniqueRule : []
        ),
        'doc_no' => Rule::requiredIf($isManualProcess),
        // Common rules
        'payment_type' => ['required'],
        'invoice_date' => ['required'],
        // 'service' => ['required', 'array', 'min:1'],
        // 'service.*' => ['required', 'numeric', 'distinct'],
        // 'qty' => ['required', 'array', 'min:1'],
        // 'qty.*' => ['required', 'numeric'],
    ];
    }
}
