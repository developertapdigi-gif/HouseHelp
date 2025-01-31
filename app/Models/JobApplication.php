<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Observers\JobApplicationObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
#[ObservedBy([\App\Observers\JobApplicationObserver::class])]
class JobApplication extends Model
{
    use HasFactory;
    protected $table = 'task_applications';
    protected $guarded = [];
  
    public function trader()
    {
        return $this->belongsTo(User::class, 'bidder_id');
    }
    public function agency()
    {
        return $this->belongsTo(User::class, 'agency_id');
    }
    public function job()
    {
        return $this->belongsTo(Job::class,'id','task_id');
    } 
    public function jobTraderCompleted()
    {
        return $this->hasOne(Job::class,'id','task_id')->where('tasks.status',6);
    }
}
