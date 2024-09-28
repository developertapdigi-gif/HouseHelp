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

    public function Trader()
    {
        return $this->belongsTo(User::class, 'bidder_id');
    }
    public function job()
    {
        return $this->hasOne(Job::class,'id','task_id');
    } 

}
