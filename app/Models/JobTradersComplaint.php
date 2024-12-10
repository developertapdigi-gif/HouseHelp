<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobTradersComplaint extends Model
{
    use HasFactory;
    protected $table = 'task_traders_complaints';
    protected $guarded = [];
}
