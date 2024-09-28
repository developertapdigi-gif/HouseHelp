<?php

namespace App\Observers;

use App\Models\Job;
use App\Models\User;
class JobObserver
{
    /**
     * Handle the Job "created" event.
     */
    public function created(Job $job): void
    {
        $agency = User::find($job->agency_id);
        $agency->completed_jobs = $this->getJobCount($job->agency_id);
        $agency->save();
    }

    /**
     * Handle the Job "updated" event.
     */
    public function updated(Job $job): void
    {
        $agency = User::find($job->agency_id);
        $agency->completed_jobs = $this->getJobCount($job->agency_id);
        $agency->save();
    }

    /**
     * Handle the Job "deleted" event.
     */
    public function deleted(Job $job): void
    {
        $agency = User::find($job->agency_id);
        $agency->completed_jobs = $this->getJobCount($job->agency_id);
        $agency->save();
    }

    /**
     * Handle the Job "restored" event.
     */
    public function restored(Job $job): void
    {
        //
    }

    /**
     * Handle the Job "force deleted" event.
     */
    public function forceDeleted(Job $job): void
    {
        //
    }
    private function getJobCount($agency_id){
        return Job::where('agency_id',$agency_id)->whereIn('status',[1,2,4,5,6])->count();
    }
}
