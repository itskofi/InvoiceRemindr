<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EarlyAccessSignup extends Model
{
    use HasFactory;

    protected $table = 'early_access_signups';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'agreed',
        'agreed_at',
    ];

    protected $casts = [
        'agreed' => 'boolean',
        'agreed_at' => 'datetime',
    ];
}
