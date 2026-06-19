<?php

namespace App\Http\Requests; // 1行目あたり：今いる場所の宣言

use Illuminate\Foundation\Http\FormRequest; // もともとあるやつ
use Illuminate\Validation\Rule;             // もともとあるやつ
use Illuminate\Support\Facades\Auth;       // 💡ここ！必ずこのエリア（namespaceの下）に書いてください！

class UpdateAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // 💡 これで Auth::id() の赤線も、上部の Auth の赤線も両方消えます！
        $user_id = $this->route('user_id') ?? Auth::id();

        return [
            'name'       => ['required', 'string', 'max:50'],
            'name_kanji' => ['required', 'string', 'max:50'],
            'name_kana'  => ['required', 'string', 'max:50', 'regex:/^[ア-ンヴー─々〆〤ヶ]+$/u'],
            'email'      => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user_id)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'       => 'ユーザ名は必須入力です。',
            'name.max'            => 'ユーザ名は50文字以内で入力してください。',
            
            'name_kanji.required' => '名前（漢字）は必須入力です。',
            'name_kanji.max'      => '名前（漢字）は50文字以内で入力してください。',
            
            'name_kana.required'  => '名前（カナ）は必須入力です。',
            'name_kana.regex'     => '名前（カナ）は全角カタカナで入力してください。',
            'name_kana.max'       => '名前（カナ）は50文字以内で入力してください。',
            
            'email.required'      => 'Eメールは必須入力です。',
            'email.email'         => '正しいEメールアドレスの形式で入力してください。',
            'email.max'           => 'Eメールは100文字以内で入力してください。',
            'email.unique'        => 'このEメールアドレスは既に他のアカウントで使用されています。',
        ];
    }
}