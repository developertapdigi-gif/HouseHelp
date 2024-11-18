<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Observers\JobObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
#[ObservedBy([\App\Observers\JobObserver::class])]
class Job extends Model
{
    use HasFactory;
    protected $table = 'tasks';
    protected $guarded = [];
    CONST STATUS = [
        0=>'Approved',
        1=>'Approved',
        2=>'Approved',
        3=>'Rejected',
        4=>'Ongoing',
        5=>'Upcoming',
        6=>'Completed',
    ];
    CONST JOBLABEL=[
        1=> 'Open',
        2=> 'Upcoming',
        3=> 'Ongoing',
        4=> 'Completed'
    ];
    CONST EXPERIENCE_RANGE = ['Beginner','Intermediate','Experienced'];

    public function skill(){
        return $this->hasOne(SkillCategory::class,'id','skill_category');
    }
    public function getStatusValue($value){
        if($value == 1)
        return '<span class="skill-activate">Submit for approval</span>';
        elseif($value== 2)
        return '<span class="skill-activate">Approved</span>';
        elseif($value== 3)
        return '<span class="skill-red-warning">Rejected</span>';
        elseif($value== 4)
        return '<span class="skill-yellow-warning">Ongoing</span>';
        elseif($value== 5)
        return '<span class="skill-deactivate skill-grey-warninng">Upcoming</span>';
        elseif($value== 6)
        echo '<span class="skill-activate">Completed</span>';
        else
        return 'Draft';

    }
    public function agency()
    {
        return $this->hasOne(User::class, 'id', 'agency_id');
    }
    public function likes(){
        return $this->hasMany(JobLike::class,'task_id','id');
    }
    public function agent(){
        return $this->hasOne(User::class,'id','created_by');
    }
    public function trader(){
        return $this->hasOne(User::class,'id','bidder_id');
    }
    public function applications()
    {
        return $this->hasMany(JobApplication::class,'task_id','id')->where('task_applications.status',1);
    } 
}
