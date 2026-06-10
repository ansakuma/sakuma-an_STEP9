<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アカウント情報編集</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            color: #333;
            margin: 40px;
            background-color: #fff;
        }
        h1 {
            font-size: 32px;
            font-weight: normal;
            margin-bottom: 24px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
            color: #333;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            max-width: 800px;
            padding: 10px 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 100px;
            box-sizing: border-box;
            background-color: #fff;
        }
        input:focus {
            outline: none;
            border-color: #6366f1;
        }
        /* 💡 エラーメッセージ用の赤文字スタイルを追加 */
        .error-message {
            color: #ef4444;
            font-size: 14px;
            margin-top: 6px;
            font-weight: bold;
        }
        .btn-group {
            margin-top: 24px;
            display: flex;
            gap: 12px;
        }
        .btn {
            padding: 10px 24px;
            font-size: 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }
        .btn-back {
            background-color: #6b7280;
            color: white;
        }
        .btn-back:hover {
            background-color: #4b5563;
        }
        .btn-update {
            background-color: #4f46e5;
            color: white;
        }
        .btn-update:hover {
            background-color: #4338ca;
        }
    </style>
</head>
<body>
    <h1>アカウント情報編集</h1>
    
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
</body>
</html>