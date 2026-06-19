{{-- 1. 親ファイルを呼び出す --}}
@extends('layouts.app')

{{-- 2. タブに表示するタイトルを設定 --}}
@section('title', '商品一覧')

{{-- 3. メインコンテンツの開始 --}}
@section('content')
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-3xl font-bold mb-6">商品一覧</h1>
    
    @if (session('success'))
    <div style="background-color: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
    
    @endif
        <form id="search-form" action="/products" method="GET" class="flex items-center gap-4 mb-8 justify-center">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="商品名を入力" class="border border-gray-300 rounded px-4 py-2 w-64">
            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="最低価格" class="border border-gray-300 rounded px-4 py-2 w-32">
            <span>〜</span>
            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="最高価格" class="border border-gray-300 rounded px-4 py-2 w-32">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">検索</button>
        </form>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b-2 border-gray-200 text-gray-600">
                    <th class="pb-3 font-bold">商品番号</th>
                    <th class="pb-3 font-bold">商品名</th>
                    <th class="pb-3 font-bold">商品説明</th>
                    <th class="pb-3 font-bold">画像</th>
                    <th class="pb-3 font-bold">料金(¥)</th>
                    <th class="pb-3"></th>
                </tr>
            </thead>
            <tbody id="product-list">
                @foreach ($products as $product)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-4">{{ $product->id }}</td>
                        <td class="py-4 font-semibold">{{ $product->product_name }}</td>
                        <td class="py-4 text-gray-600">{{ $product->description }}</td>
                        
                        <td class="py-4">
                            @if($product->img_path)
                                <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->name }}" class="h-12 w-16 object-cover rounded shadow-sm">
                            @else
                                <span class="text-gray-400 text-sm">No Image</span>
                            @endif
                        </td>

                        <td class="py-4 font-bold">{{ number_format($product->price) }}</td>
                        <td class="py-4 text-right">
                            <a href="/products/{{ $product->id }}" class="bg-emerald-700 text-white px-4 py-1.5 rounded hover:bg-emerald-800 text-sm">
                                詳細
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
{{-- 4. メインコンテンツの終了 --}}
@endsection