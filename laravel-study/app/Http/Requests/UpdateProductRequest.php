<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'product_name' => ['required', 'string', 'max:100'],
            'price'        => ['required', 'integer', 'min:0'],
            'description'  => ['required', 'string', 'max:1000'],
            'stock'        => ['required', 'integer', 'min:0'],
            'img_path'     => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ];
    }

    /**
     * 💡 ここを追加！ エラーメッセージを日本語に翻訳するルール
     */
    public function messages(): array
    {
        return [
            'product_name.required' => '商品名は必須入力です。',
            'product_name.max'      => '商品名は100文字以内で入力してください。',
            
            'price.required'        => '価格は必須入力です。',
            'price.integer'         => '価格は半角数字で入力してください。',
            'price.min'             => '価格は0以上の数値を入力してください。',
            
            'description.required'  => '商品説明は必須入力です。',
            'description.max'       => '商品説明は1000文字以内で入力してください。',
            
            'stock.required'        => '在庫数は必須入力です。',
            'stock.integer'         => '在庫数は半角数字で入力してください。',
            'stock.min'             => '在庫数は0以上の数値を入力してください。',
            
            // 編集時はrequired（必須）のメッセージは不要
            'img_path.image'        => '指定されたファイルは画像ではありません。',
            'img_path.mimes'        => '画像はjpeg、png、jpg、webp形式のみアップロード可能です。',
            'img_path.max'          => '画像サイズは5MB以内でアップロードしてください。',
        ];
    }
}