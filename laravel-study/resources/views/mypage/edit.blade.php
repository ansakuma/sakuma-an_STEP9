@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-sm">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">アカウント情報編集</h1>
        
        @if ($errors->any())
            <div style="background-color: #fee2e2; color: #b91c1c; padding: 16px; margin-bottom: 20px; border-radius: 6px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/mypage/{{ $user->id }}/update" method="POST">
            @csrf
            @method('PUT') 
            
            <div class="form-group">
                <label for="name">ユーザー名</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}">
                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Eメール</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}">
                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="name_kanji">名前（漢字）</label>
                <input type="text" id="name_kanji" name="name_kanji" value="{{ old('name_kanji', $user->name_kanji) }}">
                @error('name_kanji')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="name_kana">カナ（全角カタカナ）</label>
                <input type="text" id="name_kana" name="name_kana" value="{{ old('name_kana', $user->name_kana) }}">
                @error('name_kana')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="btn-group">
                <a href="/mypage/{{ $user->id }}" class="btn btn-back">戻る</a>
                <button type="submit" class="btn btn-update">更新</button>
            </div>
        </form>
    </div>
@endsection