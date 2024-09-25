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
        'minimum_range',
        'maximum_range'
    ];

    public static function getAllBadges(){
        $badges = Badge::where('status','1')->get();
        return $badges;
    }
}
