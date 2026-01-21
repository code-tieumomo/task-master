<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InlineUpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('task'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $allowedFields = [
            'title',
            'description',
            'phase',
            'priority',
            'status',
            'assignee_id',
            'start_date',
            'due_date',
            'progress',
            'notes',
            'is_client_visible',
        ];

        return [
            'field' => ['required', 'string', Rule::in($allowedFields)],
            'value' => ['nullable', ...$this->getFieldValidationRule()],
        ];
    }

    protected function getFieldValidationRule(): array
    {
        return match ($this->input('field')) {
            'title' => ['required', 'string', 'max:255'],
            'description', 'notes' => ['string'],
            'phase' => ['string', 'max:255'],
            'priority' => [Rule::in(['low', 'medium', 'high'])],
            'status' => [Rule::in(['todo', 'doing', 'review', 'done'])],
            'assignee_id' => ['exists:users,id'],
            'start_date', 'due_date' => ['date'],
            'progress' => ['integer', 'min:0', 'max:100'],
            'is_client_visible' => ['boolean'],
            default => [],
        };
    }

    public function messages(): array
    {
        return [
            'field.required' => 'Field name is required.',
            'field.in' => 'Invalid field name.',
        ];
    }
}
