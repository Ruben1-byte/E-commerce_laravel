<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in(['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan']),
            ],
            'tracking_number' => [
                'nullable',
                'string',
                'max:100',
                'required_if:status,dikirim',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tracking_number.required_if' => 'Nomor resi wajib diisi ketika status pesanan "dikirim".',
        ];
    }
}