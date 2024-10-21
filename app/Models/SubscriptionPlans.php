<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlans extends Model
{
    use HasFactory;
    protected $guarded = [];
    CONST STATUS = [1=>'Enable',0=>'Disable'];
    CONST CLASSNAME = ['mustard'=>'Mustard','blue'=>'Blue','yellow'=>'Yellow','purple'=>'Purple','brown'=>'Brown','green'=>'Green'];


    
}
