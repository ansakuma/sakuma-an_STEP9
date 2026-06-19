<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth; // 💡 Authを使うために追加
use App\Models\Like;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'user_id',
        'company_id',
        'product_name',
        'price', 
        'stock',
        'description',
        'img_path',
    ];

    // 指摘対策：トリプル検索＆自分以外の出品絞り込みロジックをModelに集約
    public function scopeSearchProducts($query, $search, $min_price, $max_price)
    {
        // ログイン中なら、自分以外の出品商品に絞り込む
        if (Auth::check()) {
            $query->where('user_id', '!=', Auth::id());
        }

        // 【条件①】商品名（部分一致）
        if (!empty($search)) {
            $query->where('product_name', 'LIKE', '%' . $search . '%');
        }

        // 【条件②】最低価格
        if (!empty($min_price)) {
            $query->where('price', '>=', $min_price);
        }

        // 【条件③】最高価格
        if (!empty($max_price)) {
            $query->where('price', '<=', $max_price);
        }

        // 仕様書の指定通り「商品番号の昇順」で並び替えてクエリを返す
        return $query->orderBy('id', 'asc');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class, 'product_id');
    }

    public function likedBy($user): bool
    {
        if (!$user) {
            return false;
        }
        // この商品に付いているいいねの中から、そのユーザーのIDがあるか探す
        return $this->likes()->where('user_id', $user->id)->exists();
        
    }


    public function toggleLikeBy($userId)
    {
        // 💡 Modelの中で直接likesテーブルをチェックします
        $already_liked = \Illuminate\Support\Facades\DB::table('likes')
            ->where('product_id', $this->id)
            ->where('user_id', $userId)
            ->first();

        if (!$already_liked) {
            // まだいいねしてなければ登録
            \Illuminate\Support\Facades\DB::table('likes')->insert([
                'product_id' => $this->id,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return true; // いいねした状態（♥）
        } else {
            // すでにいいねしてれば削除
            \Illuminate\Support\Facades\DB::table('likes')
                ->where('product_id', $this->id)
                ->where('user_id', $userId)
                ->delete();
            return false; // いいねを外した状態（♡）
        }
    }


    public function purchase($quantity)
    {
        // $this（この商品自身）を使ってトランザクションを実行
        \Illuminate\Support\Facades\DB::transaction(function () use ($quantity) {
            
            // ① sales テーブルにデータを登録する
            \Illuminate\Support\Facades\DB::table('sales')->insert([
                'product_id' => $this->id, // $product->id ではなく $this->id になります
                'quantity'   => $quantity,
                'user_id'    => \Illuminate\Support\Facades\Auth::id(), // ログイン中のユーザーID
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ② この商品の在庫を減らす（$this を使って直接decrement）
            $this->decrement('stock', $quantity);
        });
    }
}