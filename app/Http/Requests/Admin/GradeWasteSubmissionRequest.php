<?php

namespace App\Http\Requests\Admin;

use App\Models\WasteSubmission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GradeWasteSubmissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var WasteSubmission|null $submission */
        $submission = $this->route('submission');

        return self::gradingRules($submission);
    }

    /**
     * Get custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return self::gradingMessages();
    }

    /**
     * Build shared grading validation rules according to the submission's waste type.
     *
     * @return array<string, array<int, mixed>>
     */
    public static function gradingRules(?WasteSubmission $submission): array
    {
        $rules = [
            'grade' => ['required', Rule::in(WasteSubmission::GRADES)],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ];

        if ($submission?->waste_type === WasteSubmission::TYPE_BOTOL) {
            $rules['actual_quantity'] = ['required', 'integer', 'min:1', 'max:100000'];
        } else {
            $rules['actual_weight_grams'] = ['required', 'integer', 'min:1', 'max:1000000'];
        }

        return $rules;
    }

    /**
     * Build shared Indonesian validation messages for grading fields.
     *
     * @return array<string, string>
     */
    public static function gradingMessages(): array
    {
        return [
            'grade.required' => 'Grade wajib dipilih (A, B, C, atau D).',
            'grade.in' => 'Grade harus berupa A, B, C, atau D.',
            'actual_quantity.required' => 'Jumlah botol aktual (pcs) wajib diisi.',
            'actual_quantity.integer' => 'Jumlah botol aktual harus berupa angka bulat.',
            'actual_quantity.min' => 'Jumlah botol aktual minimal 1 pcs.',
            'actual_weight_grams.required' => 'Berat kaleng aktual (gram) wajib diisi.',
            'actual_weight_grams.integer' => 'Berat kaleng aktual harus berupa angka bulat.',
            'actual_weight_grams.min' => 'Berat kaleng aktual minimal 1 gram.',
        ];
    }
}
