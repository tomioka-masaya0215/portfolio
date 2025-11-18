<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Medicines extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    /**
     * medicinesテーブル
     * ホワイトリスト
     *
     */
    protected $primaryKey = 'medicine_id';
    protected $table = 'medicines';

    protected $casts = [
        'medic_start_date' => 'date',
        'medic_end_date' => 'date',
    ];

    protected $fillable = [
        'user_id',
        'pet_id',
        'medicine_name',
        'hospital_name',
        'dose',
        'dosing_freq',
        'usage',
        'medic_start_date',
        'medic_end_date',
        'memo',
        'file_path',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function pets(){
        return $this->belongsTo(Pets::class,'pet_id');
    }
}
