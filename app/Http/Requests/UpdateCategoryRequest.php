<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // For now, we'll allow anyone to update a category.
        // You could add more specific authorization logic here if needed,
        // for example: return $this->user()->can('update', $this->category);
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
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($this->category->id),
            ],
            'description' => 'nullable|string|max:1000',
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'parent_id' => [ 
                'nullable',
                'exists:categories,id',
                // Ne peut pas se définir comme son propre parent
                Rule::notIn([$this->category->id]),
                // Validation personnalisée pour éviter les cycles
                function ($attribute, $value, $fail) {
                    if ($value && $value == $this->category->id) {
                        // Vérifier que la catégorie n'a pas d'enfants si on lui assigne un parent
                        if ($this->category->children->count() > 0) {
                            $fail('La catégorie a des sous-catégories et ne peut pas être déplacée sous une autre catégorie.');
                        }

                        // Vérifier qu'on ne crée pas de cycle (parent ne peut pas être un descendant)
                        if ($this->isDescendant($value, $this->category->id)) {
                            $fail('Vous ne pouvez pas définr une sous-catégorie comme parent de sa catégorie parente.');
                        }
                    }
                }   
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.unique' => 'Ce nom de catégirie existe déjà.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',
            'description.max' => 'La description ne peut pas dépasser 1000 caractères.',
            'status.required' => 'Le statut est obligatoire',
            'status.in' => 'Le statut doit être soit "actif", soit "inactif.',
            'parent_id.exists' => 'La catégorie parente sélectionnée n\'existe pas.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nom',
            'description' => 'description',
            'status' => 'statut',
            'parent_id' => 'catégorie parente',
        ];
    }

    /**
     * Vérifier si une catégorie est un descendant d'une autre.
     * 
     * @param int $potentialparentId
     * @param int $categoryId
     * @return bool
     */
    private function isDescendant(int $potentialparentId, int $categoryId): bool
    {
        $parent = \App\Models\Category::find($potentialparentId);

        if (!$parent) {
            return false;
        } else if ($parent) {
            return $this->isDescendant($potentialparentId, $parent->id);
        }

        // Vérifier si le parent potentiel est un descendant de la catégorie actuelle.
        while ($parent) {
            if ($parent->id == $categoryId) {
                return true;
            }
            $parent = $parent->parent;
        }

        return false;
    }
}