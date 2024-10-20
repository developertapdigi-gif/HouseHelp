<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\{Job,HomeFeed,JobApplication,JobLike};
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
        $pageSize  = $request->page_size ?? $request->page_size;  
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
        $pageSize  = $request->page_size ?? $request->page_size;        
        $jobs      = Job::query()
                #->whereIn('id',$jobs)
                ->orderBy('id','desc')
                ->paginate($pageSize);
        return new JobCollection($jobs);
    }
    /*
    * 
    * 
    */
    public function jobLikeDislike(Request $request){
        $validator = Validator::make($request->all(), [
            'job_id' => ['required','exists:tasks,id'],
            'type' =>['required', 'integer', 'between:1,2'],
        ],[
            'task_id.required'=>'Job id required',
            'type.between'=>'Type field must be 1 or 2'
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 417);
        } else {
            $user       = $request->user();  
            $isExists   = JobLike::where('user_id',$user->id)                      
                        ->where('task_id',$request->job_id)
                        ->first();
            if($isExists){
                $isExists->delete();
            }                        
            $typeText = [
                1=>'Like',
                2=>'Dislike'
            ];         
            $likes    = JobLike::create([
                'user_id'=>$user->id,
                'task_id'=>$request->job_id,
                'type'=>$request->type,
            ]);    
            return $this->responseApi($likes, true, $typeText[$request->type].' added Successfully', 200);
            
        }
    }
}
