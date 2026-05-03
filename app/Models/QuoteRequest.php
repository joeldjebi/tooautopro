<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    protected $fillable = [
        'company',
        'name',
        'email',
        'phone',
        'fleet_size',
        'timeline',
        'modules',
        'message',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'modules' => 'array',
        ];
    }
}
