@extends('layouts.app')
@section('title', 'マイページ')
@section('content')    

    <div class="max-w-6xl mx-auto bg-white p-8 rounded-lg shadow my-8">
        
        <h1 class="text-3xl font-bold text-gray-800 mb-8 border-b pb-4">マイページ</h1>
    @if (session('success'))
        <div style="background-color: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

        <div class="mb-12">
            <div class="mb-6">
                <a href="/mypage/{{ $user->id }}/edit", class="bg-blue-600 text-white font-bold px-4 py-2 rounded text-sm hover:bg-blue-700 transition mb-4">
                    アカウント編集
                </a>
            </div>
            <div class="grid grid-cols-2 gap-x-8 gap-y-2 max-w-2xl text-gray-700">
                <!-- MypageControllerのcompact（）の中身が＄userのこと、受け取ったuserのnameや漢字などのカラムを表示する -->
                <div><span class="font-medium">ユーザ名：</span>{{ $user->name }}</div>  
                <div><span class="font-medium">名前：</span>{{ $user->name_kanji }}</div>
                <div><span class="font-medium">Eメール：</span>{{ $user->email }}</div>
                <div><span class="font-medium">カナ：</span>{{ $user->name_kana }}</div>
            </div>
        </div>

        <div class="mb-12">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">＜出品商品＞</h2>
                <a href="/mypage/{{ $user->id }}/products/create" class="bg-blue-600 text-white font-bold px-4 py-2 rounded text-sm hover:bg-blue-700 transition">
                    新規登録
                </a>
            </div>







            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-300 text-gray-600 font-bold bg-gray-50 text-sm">
                        <th class="p-3 w-20">商品番号</th>
                        <th class="p-3 w-40">商品名</th>
                        <th class="p-3">商品説明</th>
                        <th class="p-3 w-32">価格(¥)</th>
                        <th class="p-3 w-24"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($my_products as $product)
                        <tr class="border-b border-gray-200 hover:bg-gray-50 text-gray-700">
                            <td class="p-3">{{ $product->id }}</td>
                            <td class="p-3 font-semibold">{{ $product->product_name }}</td>
                            <td class="p-3 text-sm text-gray-600">{{ $product->description }}</td>
                            <td class="p-3 font-bold">{{ number_format($product->price) }}</td>
                            <td class="p-3 text-center">
                                <a href="/mypage/{{ $product->user_id }}/products/{{ $product->id }}" class="bg-emerald-700 text-white px-4 py-1 rounded text-sm hover:bg-emerald-800 transition inline-block">
                                    詳細
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>
            <h2 class="text-xl font-bold text-gray-800 mb-4">＜購入した商品＞</h2>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-300 text-gray-600 font-bold bg-gray-50 text-sm">
                        <th class="p-3 w-40">商品名</th>
                        <th class="p-3">商品説明</th>
                        <th class="p-3 w-32">料金(¥)</th>
                        <th class="p-3 w-24">個数</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($sales as $sale)
                        <tr class="border-b border-gray-200 hover:bg-gray-50 text-gray-700">
                            <td class="p-3 font-semibold">{{ $sale->product->product_name }}</td>
                            <td class="p-3 text-sm text-gray-600">{{ $sale->product->description }}</td>
                            <td class="p-3 font-bold">{{ number_format($sale->product->price) }}</td>   
                            <td class="p-3 font-bold">{{ number_format($sale->quantity) }}</td>  
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
    @endsection