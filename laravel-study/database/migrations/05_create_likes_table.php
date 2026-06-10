<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table) {//これからデータベースの中に likes という名前の新しいテーブル（表）を作ります！
            $table->id();//データが登録されるたびに、1, 2, 3… と自動で被らない「通し番号（ID）」を付ける箱を作ります。
            $table->foreignId('user_id')->constrained()->onDelete('cascade');//constrained() の意味： 「ここには、実際に products テーブルや us
            $table->foreignId('product_id')->constrained()->onDelete('cascade');//onDelete('cascade') の意味： 連動削除の仕組みです。もし商品やユーザーが削除されたら、その商品に付いていた「いいね」のデータも自動で一緒に消してくれる 賢い設定
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['product_id', 'user_id']);//「同じ人が、同じ商品に、2回以上いいねすることはできない」 という最強のルール（ユニーク制約）をかけます
        }); 
     
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
