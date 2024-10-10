<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\{Job,HomeFeed,JobApplication};
use App\Http\Resources\{JobResource,JobCollection,HomeFeedResource,HomeFeedCollection};
class JobController extends BaseController
{
    public function bidOnJob(Request $request){        
        $validator = Validator::make($request->all(), [
            'job_id' => ['required','exists:tasks,id'],
            'bid_amount' => 'required|numeric|min:1',
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 417);
        }       
        $bidder = $request->user(); 
        $job    = Job::find($request->job_id);
        $isAlreadyApplied = JobApplication::where('bidder_id',$bidder->id)->where('task_id',$job->id)->first();
        if ($isAlreadyApplied) {
            return $this->responseApi([], false,"You already applied on this job", 417);
        }
        JobApplication::create([
            'task_id'=>$job->id,
            'bidder_id'=>$bidder->id,
            'bid_amount'=>$request->bid_amount,
            'agency_id'=>$job->agency_id,           
            'status'=>0,
        ]);
        return $this->responseApi([], true, 'Your application accepted successfully', 200);

    }
    public function homeFeeds(Request $request){
        $validator = Validator::make($request->all(), [
            'latitude' => 'required',
            'logitude' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 417);
        }
        $pageSize  = $request->page_size ?? 20;  
        $posts   = HomeFeed::query()
                    ->orderBy('created_at','desc')
                    ->paginate($pageSize);
        return new HomeFeedCollection($posts);
    }
    public function homeListing(Request $request)
    { 
        $validator = Validator::make($request->all(), [
            'latitude' => 'required',
            'logitude' => 'required',
            'address' => 'nullable',
            'status' => 'nullable',
            'skill_id' => ['nullable','exists:skill_categories,id'],
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 417);
        }
        $lat    = $request->latitude;
        $long   = $request->logitude;
        $jobs = Job::select( "tasks.id",DB::raw("(6371 * acos(cos(radians(" . $lat . ")) * cos(radians(latitude)) * cos(radians(longitude) - radians(" . $long . ")) + sin(radians(" . $lat . ")) * sin(radians(latitude)))) AS distance")
        )        
        ->having("distance",'<',101)        
        ->pluck('id');
        $pageSize  = $request->page_size ?? 20;        
        $jobs      = Job::query()
                #->whereIn('id',$jobs)
                ->orderBy('id','desc')
                ->paginate($pageSize);
        return new JobCollection($jobs);
    }
}
