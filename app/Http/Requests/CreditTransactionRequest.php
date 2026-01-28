<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class CreditTransactionRequest extends FormRequest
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
            'customer_id' => 'required|exists:customers,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'down_payment' => 'required|numeric|min:0',
            'installment_period' => 'required|integer|min:1|max:36',
            'transaction_date' => 'required|date',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            // Custom validation: Check if stock is sufficient
            if ($this->has('product_id') && $this->has('quantity')) {
                $product = Product::find($this->input('product_id'));
                
                if ($product && $product->stock < $this->input('quantity')) {
                    $validator->errors()->add(
                        'quantity',
                        'Stok produk tidak mencukupi. Stok tersedia: ' . $product->stock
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
            'customer_id.required' => 'Pelanggan wajib dipilih.',
            'customer_id.exists' => 'Pelanggan tidak ditemukan.',
            'product_id.required' => 'Produk wajib dipilih.',
            'product_id.exists' => 'Produk tidak ditemukan.',
            'quantity.required' => 'Jumlah wajib diisi.',
            'quantity.integer' => 'Jumlah harus berupa bilangan bulat.',
            'quantity.min' => 'Jumlah minimal 1.',
            'down_payment.required' => 'Uang muka wajib diisi.',
            'down_payment.numeric' => 'Uang muka harus berupa angka.',
            'down_payment.min' => 'Uang muka tidak boleh negatif.',
            'installment_period.required' => 'Periode cicilan wajib diisi.',
            'installment_period.integer' => 'Periode cicilan harus berupa bilangan bulat.',
            'installment_period.min' => 'Periode cicilan minimal 1 bulan.',
            'installment_period.max' => 'Periode cicilan maksimal 36 bulan.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'transaction_date.date' => 'Tanggal transaksi tidak valid.',
        ];
    }
}
