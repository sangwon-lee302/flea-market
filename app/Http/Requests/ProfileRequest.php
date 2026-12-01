<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'avatar' => ['nullable', 'mimes:jpeg,png', 'max:5120'],
            'name' => ['required', 'string', 'max:255'],
            'postal_code' => ['required', 'string', 'regex:/\A[0-9]{3}-[0-9]{4}\z/'],
            'address' => ['required', 'string', 'max:255'],
            'building' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // 標準のメッセージでは上限が KB で表示されるので、MB で書く
            'avatar.max' => ':attributeは5MB以下のファイルを選択してください',
        ];
    }
}
