<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExpenseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // This check is based on the 'update' method in your ExpensePolicy.
        // It ensures the user can only update their own expenses.
        return $this->user()->can('update', $this->expense);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'expense_date' => 'required|date',
            'expense_category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'required|string|max:500',
            'payment_method' => 'nullable|string|in:cash,card,bank_transfer,check',
            'receipt_number' => 'nullable|string|max:100',
            'vendor_name' => 'nullable|string|max:255',
            'is_recurring' => 'boolean',
            'recurring_frequency' => 'nullable|required_if:is_recurring,true|string|in:daily,weekly,monthly,yearly',
            'tags' => 'nullable|array',
            'notes' => 'nullable|string|max:1000',
            'proof_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120', // 5MB max
            'remove_proof_document' => 'nullable|boolean',
        ];
    }

    /**
     * Prepare the data for validation.
     * This ensures that checkbox values are correctly cast to booleans.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('is_recurring')) {
            $this->merge([
                'is_recurring' => $this->boolean('is_recurring'),
            ]);
        }
        if ($this->has('remove_proof_document')) {
            $this->merge([
                'remove_proof_document' => $this->boolean('remove_proof_document'),
            ]);
        }
    }
}
