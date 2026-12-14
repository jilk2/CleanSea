<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FishRequest extends FormRequest
{
    /**
     * Only administrators may manage the fish of the fishdex.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('access-admin') ?? false;
    }

    /**
     * A new fish needs an icon and an image; when editing, the current ones are kept unless new ones are uploaded.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $imageRequirement = $this->isMethod('POST') ? 'required' : 'nullable';

        return [
            'name' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'criteria' => ['required', 'string', 'max:255'],
            'icon' => [$imageRequirement, 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image' => [$imageRequirement, 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'criteria' => 'unlock criteria',
        ];
    }
}
