{{-- 1. 共通の親ファイルを呼び出す --}}
@extends('layouts.app')

{{-- 2. ブラウザのタブタイトルを設定 --}}
@section('title', 'お問い合わせフォーム | Cytech EC')

{{-- 3. メインコンテンツ --}}
@section('content')

    {{-- 中央に綺麗に収まるカード型のフォームデザイン --}}
    <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow my-8">
        
        <h1 class="text-3xl font-bold text-gray-800 mb-8 pb-2 border-b">お問い合わせフォーム</h1>
        
        {{-- 💡 送信処理のルート（後ほどweb.phpにPOSTを追加します） --}}
        <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">名前</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-gray-300 rounded-md px-3 py-2.5 focus:outline-none focus:border-blue-500 shadow-sm">
                @error('name')
                    <p class="text-red-500 text-sm mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">メールアドレス</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-gray-300 rounded-md px-3 py-2.5 focus:outline-none focus:border-blue-500 shadow-sm">
                @error('email')
                    <p class="text-red-500 text-sm mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">お問い合わせ内容</label>
                <textarea name="message" rows="6" required class="w-full border border-gray-300 rounded-md px-3 py-2.5 focus:outline-none focus:border-blue-500 shadow-sm">{{ old('message') }}</textarea>
                @error('message')
                    <p class="text-red-500 text-sm mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 pt-4">
                {{-- ⭕ 変更条件：送信ボタン --}}
                <button type="submit" class="bg-blue-600 text-white font-bold px-6 py-2.5 rounded shadow hover:bg-blue-700 transition duration-200">
                    送信
                </button>

                {{-- ⭕ 変更条件：戻るボタン（商品一覧画面へ遷移する） --}}
                <a href="{{ route('products.index') }}" class="bg-gray-500 text-white font-bold px-6 py-2.5 rounded shadow hover:bg-gray-600 transition duration-200 block text-center">
                    戻る
                </a>
            </div>
        </form>
    </div>

@endsection