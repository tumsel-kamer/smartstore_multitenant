<?php

namespace App\Http\Requests;

use App\Models\SaleReturn;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateSaleReturnStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Basic authorization: user must be logged in.
        // More specific role/permission checks can be added here.
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var SaleReturn $return */
        $return = $this->route('return');

        // Determine the allowed next statuses based on the current status.
        $allowedStatuses = [];
        if ($return) {
            switch ($return->status) {
                case 'pending':
                    $allowedStatuses = ['approved', 'rejected'];
                    break;
                case 'approved':
                    // This fixes an issue where a return couldn't be marked as refunded.
                    $allowedStatuses = ['refunded'];
                    break;
            }
        }

        return [
            'status' => ['required', Rule::in($allowedStatuses)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.in' => 'La transition de statut demandée n\'est pas autorisée pour ce retour.',
        ];
    }
}