<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'game_id',
        'package_id',
        'current_rank_id',
        'desired_rank_id',
        'hours',
        'price',
        'status',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function currentRank()
    {
        return $this->belongsTo(Rank::class, 'current_rank_id');
    }

    public function desiredRank()
    {
        return $this->belongsTo(Rank::class, 'desired_rank_id');
    }

    public function paymentProof()
    {
        return $this->hasOne(PaymentProof::class);
    }
}
