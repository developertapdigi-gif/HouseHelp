<?php

namespace App\Observers;

use App\Models\{JobApplication,User,Notification};
class JobApplicationObserver
{
    /**
     * Handle the JobApplication "created" event.
     */
    public function created(JobApplication $application): void
    {
        $bidder = User::find($application->bidder_id);
        $bidder->completed_jobs = $this->getHireCount('bidder_id',$application->bidder_id);
        $bidder->save();
        #agency count
        $agency = User::find($application->agency_id);
        $agency->hiring_count = $this->getHireCount('agency_id',$agency->id);
        $agency->save();

        # Add Notification
        Notification::create([
            'message'=>ucfirst($application->trader->first_name.' applied on your job '.$application->job->title),
            'sender_id'=>$application->bidder_id,
            'receiver_id'=>$application->agency_id,
            'reference_id'=>$application->task_id,
            'type'=>2,
            'is_viewed'=>0
        ]);
    }

    /**
     * Handle the JobApplication "updated" event.
     */
    public function updated(JobApplication $application): void
    {
        $bidder = User::find($application->bidder_id);
        $bidder->completed_jobs = $this->getHireCount('bidder_id',$application->bidder_id);
        $bidder->save();
        #agency count
        $agency = User::find($application->agency_id);
        $agency->hiring_count = $this->getHireCount('agency_id',$agency->id);
        $agency->save();

        if($application->status==1){
             Notification::create([
                'message'=>ucfirst($application->trader->first_name.' your application accepted by '.$agency->agency_name),
                'sender_id'=>$agency->id,
                'receiver_id'=>$application->bidder_id,
                'reference_id'=>$application->task_id,
                'type'=>3,
                'is_viewed'=>0
            ]);
        }else if($application->status==2){
            Notification::create([
                'message'=>ucfirst($application->trader->first_name.' your application rejected by '.$agency->agency_name),
                'sender_id'=>$agency->id,
                'receiver_id'=>$application->bidder_id,
                'reference_id'=>$application->task_id,
                'type'=>4,
                'is_viewed'=>0
            ]);
        }
    }

    /**
     * Handle the JobApplication "deleted" event.
     */
    public function deleted(JobApplication $application): void
    {
        $bidder = User::find($application->bidder_id);
        $bidder->completed_jobs = $this->getHireCount('bidder_id',$application->bidder_id);
        $bidder->save();
        #agency count
        $agency = User::find($application->agency_id);
        $agency->hiring_count = $this->getHireCount('agency_id',$agency->id);
        $agency->save();
    }   

    private function getHireCount($filed,$value){
        return JobApplication::where($filed,$value)->where('status',1)->count();
    }
}
