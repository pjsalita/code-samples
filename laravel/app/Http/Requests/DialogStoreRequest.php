<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DialogStoreRequest extends FormRequest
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
            'member_id' => ['required'],
            'type' => ['required', 'string'],
            'date' => ['nullable', 'string'],
            'edited_by' => ['nullable', 'string'],
            'follow_up_date' => ['nullable', 'string'],
            'followed_up_by' => ['nullable', 'string'],
            'goal' => ['required', 'string'],
            'discussion' => ['required', 'string'],
        ];
    }
}
