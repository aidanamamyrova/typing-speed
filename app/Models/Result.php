<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Result extends Model
{
    protected $fillable = [
        'user_id','mode','wpm','accuracy','errors','duration_sec','meta'
    ];
}

