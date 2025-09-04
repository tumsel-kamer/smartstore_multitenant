<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Centralize the permission check here
        return $this->user()->can('gerer-utilisateurs');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // The user model is available from route model binding for update actions
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user?->id),
            ],
            'password' => [
                // Password is required on create, but nullable on update
                $user ? 'nullable' : 'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'roles' => ['sometimes', 'array'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Ensure 'is_active' is a boolean, even if the checkbox is unchecked (and thus not present in the request)
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
