<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'white_name',
        'black_name',
        'start',
        'winner',
    ];

    protected function casts(): array
    {
        return [
            'start' => 'datetime',
        ];
    }

    public function moves(): HasMany
    {
        return $this->hasMany(Move::class);
    }

    public function user(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'game_user');
    }
}
