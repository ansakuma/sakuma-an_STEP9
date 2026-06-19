@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-sm">
        <h1 class="text-4xl font-bold mb-8 text-gray-800">購入画面</h1>

        <form action="{{ route('products.buy', $product->id) }}" method="POST" onsubmit="return confirmPurchase()">
            @csrf

            <div class="space-y-6 text-xl text-gray-700">
                <div>
                    <span class="font-medium">商品名：</span>
                    <span>{{ $product->product_name }}</span>
                </div>

                <div>
                    <span class="font-medium">説明：</span>
                    <span>{{ $product->description }}</span>
                </div>

                <div class="py-4 max-w-sm">
                    @if($product->img_path)
                        <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="w-full h-auto object-cover rounded shadow-sm">
                    @else
                        <span class="text-gray-400">No Image</span>
                    @endif
                </div>

                <div>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="border border-gray-300 rounded px-4 py-2 w-32 text-center" required>
                </div>

                <div>
                    <span class="font-medium">金額：</span>
                    <span>¥{{ number_format($product->price) }}</span>
                </div>

                <div>
                    <span class="font-medium">残り：</span>
                    <span>{{ $product->stock }}</span>
                </div>

                <div>
                    <span class="font-medium">会社：</span>
                    <span>{{ $product->company->company_name ?? '会社情報なし' }}</span>
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-md font-medium hover:bg-indigo-700 transition shadow-sm">
                    購入する
                </button>
                <a href="/products/{{ $product->id }}" class="bg-gray-500 text-white px-6 py-3 rounded-md font-medium hover:bg-gray-600 transition shadow-sm inline-block">
                    戻る
                </a>
            </div>
        </form>
    </div>
@endsection