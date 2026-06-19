@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-sm">
        
        <div class="flex flex-col items-center border-b border-gray-200 pb-6 mb-6">
            <h1 class="text-4xl font-bold text-gray-800">出品商品詳細</h1>
        </div>

        @if (session('success'))
            <div style="background-color: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="flex flex-col items-center border-b border-gray-200 pb-6 mb-6"> 
            <div class="mb-4">
                @if($product->img_path && !empty($product->img_path))
                    <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="max-h-64 w-auto object-cover rounded-lg shadow-sm">
                @else
                    @if($product->product_name == '鉛筆')
                        <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEifmoZhuzZDRgWAeU-ulwawsrOsKwWNu_QF4DI4ad106NRfv3sjan03F30gPerwAHCimnCq3cwZbm_EcfHvrWzJR_3VObQCwQKqkSXyhB8zgFu85E7pcGa3XqzURCF73RVNkPGKmkf0Mvcu/s800/gunyagunya_enpitsu.png" alt="鉛筆" class="h-32 w-auto">
                    @elseif($product->product_name == 'イヤホン')
                        <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEiuyOYHGXVH4LcN3Dg1N3fd6t4bA9sClYr8YSbLPB-kV1fLfWNzvaDIWqvoneQISB5ePHNQM4nAmebcq8zM0uwGAlFyriOmRL_BvSoAEJEuDuSZu-es0rM74NQmqew2TXfzTsGttt4hCv5I/s800/music_earphone.png" alt="イヤホン" class="h-32 w-auto">
                    @elseif($product->product_name == 'タブレット')
                        <img src="https://illustrations.popsy.co/white/remote-work.svg" alt="タブレット" class="h-32 w-auto">
                    @elseif($product->product_name == 'デスク')
                        <img src="https://illustrations.popsy.co/white/work-from-home.svg" alt="デスク" class="h-32 w-auto">
                    @else
                        <span class="text-gray-400">No Image</span>
                    @endif
                @endif
            </div>
        </div>

        <div class="space-y-4 w-full max-w-md mx-auto">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">商品名</h3>
                <p class="text-lg font-medium text-gray-900 mt-1">{{ $product->product_name }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">商品説明</h3>
                <p class="text-lg text-gray-700 mt-1 leading-relaxed">{{ $product->description }}</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">価格</h3>
                <p class="text-lg font-medium text-gray-900 mt-1">¥{{ number_format($product->price) }} </p>
            </div>
            
            <div class="flex items-center gap-3 pt-6 border-t border-gray-100">
                <a href="/mypage/{{ $product->user_id }}" class="bg-gray-600 text-white px-4 py-2 text-sm font-medium rounded hover:bg-gray-500 transition shadow-sm">
                    戻る
                </a>
                <a href="/mypage/{{ $product->user_id }}/products/{{ $product->id }}/edit" class="bg-emerald-700 text-white px-4 py-2 rounded text-sm font-medium hover:bg-emerald-800 transition shadow-sm inline-block">
                    編集する
                </a>
        
                <form action="/mypage/{{ $product->user_id }}/products/{{ $product->id }}/destroy" method="post" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-red-700 transition shadow-sm" onclick="return confirmDelete()">
                        削除
                    </button>
                </form>
            </div>
        </div>

    </div>
@endsection