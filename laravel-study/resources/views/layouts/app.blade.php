<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cytech EC')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- 💡 bodyタグに flex や flex-row、items-center などが入っていると横並びになってしまうので、シンプルな指定に直します --}}
<body class="bg-gray-50 text-gray-900 font-sans antialiased">

    {{-- 💡 header自体は幅いっぱいのブロック（縦並びの1段目）にします --}}
    <header class="bg-white shadow-sm w-full">
        {{-- 💡 ロゴとナビゲーションメニューを「横並び」にするための flex は、この中のコンテナだけに適用します --}}
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="text-xl font-bold text-gray-800">
                <a href="{{ route('products.index') }}">Cytech EC</a>
            </div>

            <div class="flex items-center space-x-6">
                <a href="{{ route('products.index') }}" class="text-blue-600 hover:underline text-sm font-semibold">Home</a>
                
                @auth
                    <a href="{{ route('mypage.index', ['user_id' => Auth::id()]) }}" class="text-blue-600 hover:underline text-sm font-semibold">マイページ</a>
                    <span class="text-gray-600 text-sm">ログインユーザー: <strong class="text-gray-800">{{ Auth::user()->name }}</strong></span>
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-sm font-bold px-4 py-2 rounded shadow transition duration-200">
                            ログアウト
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-gray-600 hover:underline text-sm font-semibold">ログイン</a>
                    <a href="{{ route('register') }}" class="text-gray-600 hover:underline text-sm font-semibold">新規登録</a>
                @endguest
            </div>
        </div>
    </header>

    {{-- 💡 ここが縦並びの2段目になります --}}
    <main class="max-w-7xl mx-auto px-6 py-8 w-full">
        @yield('content')
    </main>

    {{-- 💡 ここが縦並びの3段目になります --}}
    <footer class="bg-white border-t border-gray-200 py-8 text-center w-full">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-4">
                <a href="{{ route('contact.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-6 py-2 rounded shadow inline-block transition duration-200">
                    お問い合わせ
                </a>
            </div>
            
            <div class="space-x-4 mb-4 text-sm text-blue-600 font-semibold">
                <a href="{{ route('products.index') }}" class="hover:underline">Home</a>
                @auth
                    <a href="{{ route('mypage.index', ['user_id' => Auth::id()]) }}" class="hover:underline">マイページ</a>
                @endauth
            </div>
            
            <p class="text-xs text-gray-500">&copy; 2026 Company, Inc</p>
        </div>
    </footer>

</body>
</html>