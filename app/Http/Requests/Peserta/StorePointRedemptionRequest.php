<?php

namespace App\Http\Requests\Peserta;

use App\Models\PointRedemption;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StorePointRedemptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isPeserta();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'points_used' => [
                'required',
                'integer',
                'min:'.PointRedemption::MIN_POINTS,
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ((int) $value % PointRedemption::POINT_MULTIPLE !== 0) {
                        $fail('Jumlah poin yang ditukar harus kelipatan '.PointRedemption::POINT_MULTIPLE.'.');
                    }
                },
            ],
            'reward_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'points_used.required' => 'Jumlah poin yang akan ditukar wajib diisi.',
            'points_used.integer' => 'Jumlah poin harus berupa angka bulat.',
            'points_used.min' => 'Penukaran minimal '.PointRedemption::MIN_POINTS.' poin.',
        ];
    }
}
