<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWellMeasurementRequest extends FormRequest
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
        $wellMeasurement = $this->route('well_measurement');

        return [
            'well_id' => ['required', 'integer', Rule::exists('wells', 'id')],
            'measured_on' => [
                'required',
                'date',
                Rule::unique('well_measurements', 'measured_on')
                    ->where('well_id', $this->integer('well_id'))
                    ->ignore($wellMeasurement?->id),
            ],
            'measurement' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * Prepare data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('measurement') && is_string($this->input('measurement'))) {
            $this->merge([
                'measurement' => str_replace(',', '.', $this->input('measurement')),
            ]);
        }
    }
}
