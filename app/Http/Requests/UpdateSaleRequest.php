<?php
   // app/Http/Requests/UpdateSaleRequest.php 
    namespace App\Http\Requests;
    
    use App\Enums\SaleStatus;
    use Illuminate\Foundation\Http\FormRequest;
    use Illuminate\Validation\Rule;
    use Illuminate\Validation\Rules\Enum;

    class UpdateSaleRequest extends FormRequest
    {
        public function authorize(): bool
        {
            // Add authorization logic if needed, e.g., check if the user can update sales.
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
                'customer_id' => 'nullable|exists:customers,id',
                'sale_date' => 'required|date',
                'discount_percentage' => 'nullable|numeric|min:0|max:100',
                'tax_percentage' => 'nullable|numeric|min:0|max:100',
                'notes' => 'nullable|string|max:1000',
                'status' => ['required', Rule::in(array_column(SaleStatus::cases(), 'value'))],
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|integer|exists:products,id',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.unit_price' => 'required|numeric|min:0',
            ];
        }
    }
?>
