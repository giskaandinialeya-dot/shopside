<?php

namespace App\Http\Requests;

use App\Models\Installment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'installment_id' => 'required|exists:installments,id',
            'amount' => 'required|numeric|min:1',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            // Custom validation: Check if amount does not exceed installment amount
            if ($this->has('installment_id') && $this->has('amount')) {
                $installment = Installment::find($this->input('installment_id'));
                
                if ($installment && $this->input('amount') > $installment->amount) {
                    $validator->errors()->add(
                        'amount',
                        'Jumlah pembayaran tidak boleh melebihi jumlah cicilan. Jumlah cicilan: Rp ' . number_format($installment->amount, 0, ',', '.')
                    );
                }
            }
        });
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'installment_id.required' => 'Cicilan wajib dipilih.',
            'installment_id.exists' => 'Cicilan tidak ditemukan.',
            'amount.required' => 'Jumlah pembayaran wajib diisi.',
            'amount.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'amount.min' => 'Jumlah pembayaran minimal 1.',
            'payment_date.required' => 'Tanggal pembayaran wajib diisi.',
            'payment_date.date' => 'Tanggal pembayaran tidak valid.',
            'notes.string' => 'Catatan harus berupa teks.',
        ];
    }
}
