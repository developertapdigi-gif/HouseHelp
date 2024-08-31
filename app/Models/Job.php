<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;
    protected $table = 'tasks';
    protected $guarded = [];
    CONST STATUS = [
        0=>'Draft',
        1=>'Pending approval',
        2=>'Approved',
        3=>'Rejected'
    ];
    CONST EXPERIENCE_RANGE = ['Beginner','Intermediate','Experienced'];

    public function skill(){
        return $this->hasOne(SkillCategory::class,'id','skill_category');
    }
    public function getStatusValue($value){
        if($value == 1)
        return 'Pending approval';
        elseif($value== 2)
        return 'Approved';
        elseif($value== 2)
        return 'Rejected';
        else
        return 'Draft';

    }
    public function agency()
    {
        return $this->hasOne(User::class, 'id', 'agency_id');
    }
}
