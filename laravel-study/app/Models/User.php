<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'name_kanji',
        'name_kana',
        'email',
        'password',
        'company_id',
    ];
    /**
     * @var array<int, string>
     */

     protected $hidden = [
        'password',
     ];

     /** 
     * @var array<string, string>
     */

    protected $casts =[
        'password' => 'hashed'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function likes()
    {
        return $this->hasMany(like::class);//1人のユーザーは、たくさんの『いいね』を持つことができる（1対多の関係）
    }



}