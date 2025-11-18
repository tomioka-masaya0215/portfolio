<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pets extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    /**
     * petテーブル
     * ホワイトリスト
     *
     */
    protected $primaryKey = 'pet_id';
    protected $table = 'pets';

    protected $casts = [
        'birth_date' => 'date',
    ];

    protected $fillable = [
        'user_id',
        'pet_id',
        'pet_name',
        'type',
        'kind',
        'birth_date',
        'sex',
        'weight',
        'file_path',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function medicines()
    {
        return $this->hasMany(Medicines::class,'pet_id');
    }
}
