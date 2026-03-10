<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageTrack extends Model
{
    use HasFactory;

   protected $fillable = [
    'user_id',
    'session_id',
    'page_url',
    'page_title',
    'time_spent',
    'date'
];


    protected $casts = [
        'date' => 'date',
        'time_spent' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}