<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->product_name }} の詳細</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">
    
    <div class="flex flex-col items-center border-b border-gray-200 pb-6 mb-6">
        <h1>出品商品詳細</h1>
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
                <!-- TODO: 修正する -->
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

        <div class="space-y-4">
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
                <p class="text-lg font-medium text-gray-900 mt-1">¥{{ $product->price }} </p>
            </div>
        
        
        <div class="flex items-center gap-3 mt-6">
            <a href="/mypage/{{ $product->user_id }}" class="bg-gray-600 text-white px-4 py-1 text-sm rounded hover:bg-gray-300 transition ">
                戻る
            </a>
            <a href="/mypage/{{ $product->user_id }}/products/{{ $product->id }}/edit" class="bg-emerald-700 text-white px-4 py-1 rounded text-sm hover:bg-emerald-800 transition inline-block">
             編集する
            </a>
    
            <form action="/mypage/{{ $product->user_id }}/products/{{ $product->id }}/destroy" method="post" class="inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-1 rounded text-sm hover:bg-red-700 transition" onclick="return confirm('本当に削除しますか？');">
                    削除
                </button>
            </form>
        </div>

    </div>

</body>
</html>