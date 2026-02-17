<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMobileRepairReportRequest extends FormRequest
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
            'vehicle_id' => ['required', 'integer', Rule::exists('vehicles', 'id')],
            'driver_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'receiving_mechanic_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'entry_at' => ['nullable', 'date'],
            'reported_issue' => ['nullable', 'string'],
            'service_type' => ['nullable', Rule::in(['preventive', 'corrective'])],
            'revision' => ['nullable', 'string'],
            'observations' => ['nullable', 'string'],
            'exit_at' => ['nullable', 'date', 'after_or_equal:entry_at'],
        ];
    }
}
