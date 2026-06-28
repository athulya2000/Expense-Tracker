<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateExpenseRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required','exists:categories,id'
            ],

            'amount' => ['required','numeric','min:0.01','max:999999.99'
            ],

            'description' => ['required','string','max:500'
            ],

            'expense_date' => ['required','date','before_or_equal:today'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Please select a category.',
            'category_id.exists' => 'Selected category is invalid.',

            'amount.required' => 'Amount is required.',
            'amount.numeric' => 'Amount must be a number.',
            'amount.min' => 'Amount must be greater than zero.',

            'description.required' => 'Description is required.',
            'description.max' => 'Description cannot exceed 500 characters.',

            'expense_date.required' => 'Expense date is required.',
            'expense_date.date' => 'Please enter a valid date.',
            'expense_date.before_or_equal' => 'Future dates are not allowed.',
        ];
    }
}
