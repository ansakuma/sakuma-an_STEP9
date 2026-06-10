<!DOCTYPE html> 
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>出品商品編集</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">

    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">出品商品を編集</h1>
        <form action="/mypage/{{ $product->user_id }}/products/{{ $product->id }}/update" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">商品名</label>
                <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">価格(¥)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">在庫数</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full border border-gray-300 rounded px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">商品説明</label>
                <textarea name="description" rows="3" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">商品画像（変更する場合のみ選択）</label>
                @if($product->img_path)
                    <div class="mb-2">
                        <p class="text-xs text-gray-500 mb-1">現在の画像：</p>
                        <img src="{{ asset('storage/' . $product->img_path) }}" class="h-20 w-auto rounded border">
                    </div>
                @endif
                
                <input type="file" name="img_path" class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
                
                @error('img_path')
                    <p class="text-red-500 text-sm mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="flex items-center gap-3 mt-6">
                <a href="/mypage/{{ $product->user_id }}/products/{{ $product->id }}" class="bg-gray-600 text-white px-4 py-1 text-sm rounded hover:bg-gray-300 transition ">
                    戻る
                </a>

                <button type="submit" class="bg-indigo-600 text-white px-4 py-1 text-sm rounded hover:bg-indigo-700 transition duration-200">
                    更新する！
                </button>
            </div> </form>

    </div>

</body>
</html>