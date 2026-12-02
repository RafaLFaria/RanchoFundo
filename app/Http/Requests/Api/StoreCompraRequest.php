<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompraRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'produto_id' => 'required|integer|exists:produto,id',
            'fornecedor_id' => 'required|integer|exists:fornecedor,id',
            'quantidade' => 'required|numeric|min:0.01',
            'valor' => 'required|numeric|min:0.01',
        ];
    }
}