@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-sm">
        <h1 class="text-4xl font-bold mb-8 text-gray-800">商品詳細</h1>

        <div class="space-y-6 text-xl text-gray-700">
            <div>
                <span class="font-medium">商品名：</span>
                <span>{{ $product->product_name }}</span>
            </div>

            <div>
                <span class="font-medium">説明：</span>
                <span>{{ $product->description }}</span>
            </div>

            <div class="flex items-start gap-4 py-4">
                <span class="font-medium pt-2 whitespace-nowrap">画像：</span>
                <div class="flex-1 max-w-sm">
                    @if($product->img_path)
                        <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="w-full h-auto object-cover rounded shadow-sm">
                    @else
                        <span class="text-gray-400">No Image</span>
                    @endif
                </div>
            </div>

            <div>
                <span class="font-medium">金額：</span>
                <span>¥{{ number_format($product->price) }}</span>
            </div>

            <div>
                <span class="font-medium">会社：</span>
                <span>{{ $product->company->company_name }}</span>
            </div>

            <div class="pt-2">
                <button id="like-btn" data-id="{{ $product->id }}" onclick="toggleLike(this)" class="text-3xl text-red-500 focus:outline-none transition transform active:scale-90">
                <span id="like-icon">{{ empty($is_liked) ? '♡' : '♥' }}</span>
                </button>
            </div>
        </div>

        <div class="flex gap-4 mt-8">
            <a href="/products/{{ $product->id }}/purchase" class="bg-indigo-600 text-white px-6 py-3 rounded-md font-medium hover:bg-indigo-700 transition shadow-sm inline-block text-center">
                カートに追加する
            </a>
            <a href="/products" class="bg-gray-500 text-white px-6 py-3 rounded-md font-medium hover:bg-gray-600 transition shadow-sm inline-block">
                戻る
            </a>
        </div>
    </div>
@endsection