<?php

namespace App\Observers;

use App\Models\JobApplication;
use App\Models\User;
class JobApplicationObserver
{
    /**
     * Handle the JobApplication "created" event.
     */
    public function created(JobApplication $jobApplication): void
    {
        $bidder = User::find($jobApplication->bidder_id);
        $bidder->completed_jobs = $this->getHireCount('bidder_id',$jobApplication->bidder_id);
        $bidder->save();
        #agency count
        $agency = User::find($jobApplication->agency_id);
        $agency->hiring_count = $this->getHireCount('agency_id',$agency->id);
        $agency->save();
    }

    /**
     * Handle the JobApplication "updated" event.
     */
    public function updated(JobApplication $jobApplication): void
    {
        $bidder = User::find($jobApplication->bidder_id);
        $bidder->completed_jobs = $this->getHireCount('bidder_id',$jobApplication->bidder_id);
        $bidder->save();
        #agency count
        $agency = User::find($jobApplication->agency_id);
        $agency->hiring_count = $this->getHireCount('agency_id',$agency->id);
        $agency->save();
    }

    /**
     * Handle the JobApplication "deleted" event.
     */
    public function deleted(JobApplication $jobApplication): void
    {
        $bidder = User::find($jobApplication->bidder_id);
        $bidder->completed_jobs = $this->getHireCount('bidder_id',$jobApplication->bidder_id);
        $bidder->save();
        #agency count
        $agency = User::find($jobApplication->agency_id);
        $agency->hiring_count = $this->getHireCount('agency_id',$agency->id);
        $agency->save();
    }

    /**
     * Handle the JobApplication "restored" event.
     */
    public function restored(JobApplication $jobApplication): void
    {
        //
    }

    /**
     * Handle the JobApplication "force deleted" event.
     */
    public function forceDeleted(JobApplication $jobApplication): void
    {
        //
    }

    private function getHireCount($filed,$value){
        return JobApplication::where($filed,$value)->where('status',1)->count();
    }
}
