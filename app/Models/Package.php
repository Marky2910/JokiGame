<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'name',
        'type',
        'hours',
        'rank_start_id',
        'rank_end_id',
        'price',
        'description',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function rankStart()
    {
        return $this->belongsTo(Rank::class, 'rank_start_id');
    }

    public function rankEnd()
    {
        return $this->belongsTo(Rank::class, 'rank_end_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
