<?php

namespace App\Http\Requests\Admin;

use App\Models\WasteSubmission;
use Illuminate\Foundation\Http\FormRequest;

class ApproveWasteSubmissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * Determine whether inline grading fields were submitted with the approval request.
     */
    public function hasInlineGrading(): bool
    {
        return $this->filled('grade')
            || $this->filled('actual_quantity')
            || $this->filled('actual_weight_grams');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        if (! $this->hasInlineGrading()) {
            return [
                'admin_notes' => ['nullable', 'string', 'max:500'],
            ];
        }

        /** @var WasteSubmission|null $submission */
        $submission = $this->route('submission');

        return GradeWasteSubmissionRequest::gradingRules($submission);
    }

    /**
     * Get custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return GradeWasteSubmissionRequest::gradingMessages();
    }
}
