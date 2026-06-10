<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Like;

class Product extends Model
{
    use HasFactory;  //HasFactoryっていう上のファイルつかうよ

    //@var string

    protected $table = 'products';

    //@var array<int,string>

    protected $fillable = [
        'user_id',
        'company_id',
        'product_name',
        'price', 
        'stock',
        'description',
        'img_path',
    ];

    //@return \Illuminate\Database\Eloquent\Relations\BelongsTo

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function purchase($id)
    {
        // 指定されたIDの商品を取得
        $product = Product::findOrFail($id);

        // 'products.purchase' という名前のBladeファイルにデータを渡して表示
        return view('products.purchase', compact('product'));
    }

    public function likes(): HasMany
    {
        // 紐づくLikeモデルと、外部キーとして product_id を指定します
        return $this->hasMany(Like::class, 'product_id');
    }


    public function likedBy($user): bool
    {
           // この商品に付いているいいねの中から、そのユーザーのIDがあるか探す
        return $this->likes()->where('user_id', $user->id)->exists();
    }

}
