<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>出品商品を新規登録</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow">
        
        <h1 class="text-2xl font-bold text-gray-800 mb-6">商品を新規登録</h1>
        <form action="/mypage/{{ $user->id }}/products/store" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">商品名</label>
                <input type="text" name="product_name" value="{{ old('product_name') }}" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-indigo-500">
                @error('product_name')
                    <p class="text-red-500 text-sm mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">料金(¥)</label>
                <input type="number" name="price" value="{{ old('price') }}" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-indigo-500">
                @error('price')
                    <p class="text-red-500 text-sm mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">在庫数</label>
                <input type="number" name="stock" value="{{ old('stock') }}" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-indigo-500">
                @error('stock')
                    <p class="text-red-500 text-sm mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">商品説明</label>
                <textarea name="description" rows="3" required class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-indigo-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">商品画像</label>
                <input type="file" name="img_path" class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:outline-none focus:border-indigo-500">
                @error('img_path')
                    <p class="text-red-500 text-sm mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 pt-4">
                <a href="/mypage/{{ $user->id }}" class="w-1/4 text-center bg-gray-400 text-white font-bold py-2.5 rounded hover:bg-gray-300 transition duration-200 block">
                戻る
                </a>
    
                <button type="submit" class="w-1/4 bg-indigo-600 text-white font-bold py-2.5 rounded hover:bg-indigo-700 transition duration-200">
                登録
                </button>
            </div>
        </form>
    </div>
</body>
</html>