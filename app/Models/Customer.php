<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    protected $primaryKey = 'user_id';
    public $incrementing = false; // Karena 'user_id' adalah string, bukan auto-increment
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'status',
    ];
}
