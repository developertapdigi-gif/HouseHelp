<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlans extends Model
{
    use HasFactory;
    protected $guarded = [];
    CONST STATUS = [1=>'Enable',0=>'Disable'];
    CONST CLASSNAME = [1=>'Red',2=>'Blue',3=>'Yellow',4=>'Purple',5=>'Brown',6=>'Green'];
}
