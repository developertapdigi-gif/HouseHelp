<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    use HasFactory;
    protected $table = 'badges';
    CONST STATUS = [0=>'Deactivate',1=>'Activate'];
    protected $fillable = [
        'name',
        'status',
    ];
}
