<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;
    protected $table = 'tasks';
    protected $guarded = [];
    CONST STATUS = ['Pending','Approved','Rejected'];
    CONST EXPERIENCE_RANGE = ['Beginner','Intermediate','Experienced'];
}
