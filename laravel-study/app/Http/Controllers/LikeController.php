<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    // ①お気に入りの登録・解除を切り替える処理
    public function toggleProductLike(Request $request, Product $product)
    {
        // 現在ログインしているユーザーを取得（テスト用ダミー対応も兼ねる）
        $user = Auth::user() ?? \App\Models\User::find(1);

        // ユーザーが既にこの商品に「いいね」しているか確認
        if (!$product->likedBy($user)) {
            
            // 「いいね」していなければ、Likesテーブルに新しいレコードを作成
            Like::create([
                'product_id' => $product->id, // ❌ blog_id から ⭕️ product_id に翻訳
                'user_id'    => $user->id,
            ]);
            $liked = true;

        } else {
            
            // すでに「いいね」していれば、レコードを削除（お気に入り解除）
            Like::where('product_id', $product->id)
                ->where('user_id', $user->id)
                ->delete();
            $liked = false;

        }

        // 非同期（JavaScript）に状態をJSONで返却
        return response()->json([
            'liked' => $liked,
        ]);
    }
}