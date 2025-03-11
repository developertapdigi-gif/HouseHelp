<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\{Job,HomeFeed,JobApplication,JobLike,User,UserConnection,Post,JobReviews,PostEndorsement,Notification};
use App\Http\Resources\{JobResource,JobCollection,HomeFeedResource,HomeFeedCollection};
use Carbon\Carbon;
class JobController extends BaseController
{
    public function homeFeeds(Request $request){
        $validator = Validator::make($request->all(), [
            'latitude' => 'required',
            'logitude' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 400);
        }
        $user      = $request->user();  
        $skillId   = $user->skill_category_id;   
        $lat       = $request->latitude;
        $long      = $request->logitude;
        $today     = date('Y-m-d 00:00:00');
        if($long){
            $user->longitude = $long;
            $user->latitude = $lat;
            $user->save();
        }
        /* Find user posts with same location**/            
        $friends = UserConnection::where('status',1)
                ->where('user_id',$user->id)
                ->orWhere('connection_id',$user->id)
                ->selectRaw('CASE WHEN user_id = ? THEN connection_id ELSE user_id END AS user_id',[$user->id])                     
                ->groupBy('user_id')
                ->pluck('user_id')
                ->toArray();
        $endorsementIds = PostEndorsement::where('user_id',$user->id)->pluck('post_id')
        ->toArray();
        $postIds = Post::whereIn('author_id',$friends)
                ->orWhereIn('id',[implode(',',$endorsementIds)])
                ->orWhere('author_id',$user->id)
                ->where('status',1)
                ->pluck('id')
                ->toArray();
                
        
        /**** Find job with same skill *************/
        $pendingApplicationsJobIds  = JobApplication::where('bidder_id',$user->id)
                        ->where('status',0)
                        ->pluck('task_id')
                        ->toArray();              
       
        $jobsids = Job::select( "tasks.id",DB::raw("(6371 * acos(cos(radians(" . $lat . ")) * cos(radians(latitude)) * cos(radians(longitude) - radians(" . $long . ")) + sin(radians(" . $lat . ")) * sin(radians(latitude)))) AS distance")
            )
            ->whereRaw("(DATE(end_date) >= '$today') and status in (1,2)")        
            ->having("distance",'<',50)        
            ->pluck('id')
            ->toArray();
        $allJobIds  = array_merge($pendingApplicationsJobIds, $jobsids);        
        $postIds    = $postIds ? implode(',', $postIds):  0;  
        $jobIds     = $allJobIds ? implode(',', $allJobIds):  0;  
        $condition  = "(job_id in($jobIds) and type=1) or ( post_id in($postIds) and type=2 )";
        $pageSize   = $request->page_size ?? $request->page_size;  
        $posts   = HomeFeed::query()
                    ->whereRaw($condition)
                    ->orderByRaw('premium desc,created_at desc')
                    ->paginate($pageSize);
        return new HomeFeedCollection($posts);
    }
    public function mapListing(Request $request)
    { 
        $validator = Validator::make($request->all(), [
            'latitude' => 'required',
            'logitude' => 'required',
            'address' => 'nullable',          
            'skill_id' => ['nullable','exists:skill_categories,id'],
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 400);
        }
        $user       = $request->user();      
        if($request->logitude){
            $user->longitude = $request->logitude;
            $user->latitude = $request->latitude;
            $user->save();
        } 
        $lat        = $request->latitude;
        $long       = $request->logitude;             
        $today      = date('Y-m-d 00:00:00');        
        $condition  = "(DATE(end_date) >= '$today')";
        if($request->skill_id){
            $condition  .="  and skill_category in({$request->skill_id})";
        }
        if($request->address){
            $condition  .="  and (title like '%{$request->address}%' or location like '%{$request->address}%')";
        }
        $jobsids = Job::select( "tasks.id",DB::raw("(6371 * acos(cos(radians(" . $lat . ")) * cos(radians(latitude)) * cos(radians(longitude) - radians(" . $long . ")) + sin(radians(" . $lat . ")) * sin(radians(latitude)))) AS distance")
        )
        ->whereRaw($condition)        
        ->having("distance",'<',50)        
        ->pluck('id');
        $pageSize  = $request->page_size ?? $request->page_size;        
        $jobs      = Job::query()
                ->whereIn('id',$jobsids)
                ->whereIn('status',[1,2])
                ->orderBy('id','desc')
                ->paginate($pageSize);
        return new JobCollection($jobs);
    }
    public function tradersJob(Request $request)
    { 
        $validator = Validator::make($request->all(), [           
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(),400);
        }
        $user       = $request->user();                          
        $today      = date('Y-m-d 00:00:00');        
        $pendingApplicationsJobIds  = JobApplication::where('bidder_id',$user->id)->where('status',0)->pluck('task_id')->toArray();
        $acceptedApplicationsJobIds = JobApplication::where('bidder_id',$user->id)->where('status',1)->pluck('task_id')->toArray();
        $acids = $acceptedApplicationsJobIds ? implode(',', $acceptedApplicationsJobIds):  0;       
        $condition  = "created_at>0";
        if(strtolower($request->status)=='ongoing'){
            $condition .= " and DATE(start_date) <= '$today' and DATE(end_date) >= '$today' and is_hired=1 and id in($acids) or status=4";
        }else if(strtolower($request->status)=='upcoming'){
            $condition .= " and ('$today' < DATE(start_date) ) and id in($acids)";
        }else if(strtolower($request->status)=='new' || strtolower($request->status)=='open'){
            $ids = $pendingApplicationsJobIds ? implode(',', $pendingApplicationsJobIds):  0;            
           $condition .= " and id in($ids) and (DATE(end_date) >= '$today')";
        }else{ // completed
            $condition .= " and status=6 and DATE(end_date) < '$today' and id in($acids)";           
        }
        $jobsids = Job::whereRaw($condition)->pluck('id');
        $pageSize  = $request->page_size ?? $request->page_size;        
        $jobs   = Job::query()
                ->whereIn('id',$jobsids)
                ->orderBy('id','desc')
                ->paginate($pageSize);
        return new JobCollection($jobs);
    }
    public function bidOnJob(Request $request){        
        $validator = Validator::make($request->all(), [
            'job_id' => ['required','exists:tasks,id'],
            'bid_amount' => 'required|numeric|min:1',
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 400);
        }       
        $bidder = $request->user(); 
        $job    = Job::find($request->job_id);
        $isAlreadyApplied = JobApplication::where('bidder_id',$bidder->id)->where('task_id',$job->id)->first();
        if ($isAlreadyApplied) {
            $isAlreadyApplied->bid_amount = $request->bid_amount;
            $isAlreadyApplied->save();
            return $this->responseApi([], true,"Application Updated", 200);
        }
        JobApplication::create([
            'task_id'=>$job->id,
            'start_date'=>$job->start_date,
            'end_date'=>$job->end_date,
            'bidder_id'=>$bidder->id,
            'bid_amount'=>$request->bid_amount,
            'agency_id'=>$job->agency_id,           
            'status'=>0,
        ]);
        return $this->responseApi([], true, 'Your application accepted successfully', 200);

    }   
    public function markJobComplete($id){
        $bidder = request()->user(); 
        $job    = Job::find(request()->id);
        $bid    = JobApplication::where('task_id',$job->id)->where('bidder_id',$bidder->id)->first();
        if($bid){
            $bid->status =3;
            $bid->save();
            return $this->responseApi([], true, 'Job completed successfully', 200);
        }else{
            return $this->responseApi([], false, 'Your application alredy withdraw or does not exists', 400);
        }
    }   
    public function withdrawBid(Request $request){
        $validator = Validator::make($request->all(), [
            'job_id' => ['required','exists:tasks,id'],
            'reason'=>'required'
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 400);
        } 
        $bidder = $request->user(); 
        $job    = Job::find($request->job_id);
        $bid    = JobApplication::where('task_id',$job->id)
                ->where('bidder_id',$bidder->id)
                ->first();
        $today  = date('Y-m-d 00:00:00');
        $added_hours = date('Y-m-d H:i:s', strtotime($today . ' +48 hours'));        
        
        if($bid){
            if($model->start_date < $added_hours){
                $trader = User::find($bidder->id);
                if($trader->over_all_rating>1){
                    $trader->over_all_rating = $trader->over_all_rating - 0.5 ;
                }else{
                    $trader->over_all_rating = 1;
                }
                $trader->update();
            }
            $bid->withdraw_reason = $request->reason;
            $bid->withdraw_date = $today;
            $bid->update();
            return $this->responseApi([], true, 'Your application withdraw successfully', 200);
        }else{
            return $this->responseApi([], false, 'Your application alredy withdraw or does not exists', 400);
        }
    }
    public function jobReview(Request $request){
        $validator = Validator::make($request->all(), [
            'job_id' => ['required','exists:tasks,id'],
            'over_all_rating' =>['required'],
            'comment'=>'required'
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(), 400);
        } 
        $trader = $request->user();
        $review = JobReviews::where('user_id',$trader->id)->where('job_id',$request->job_id)->first();
        if($review){
            $review->update([              
                'over_all_rating'=>$request->over_all_rating,
                'comment'=>$request->comment,
            ]);
            $message ='Your review updated successfully';
        }else{        
            $review = JobReviews::create([
                'user_id'=>$trader->id,
                'job_id'=>$request->job_id,
                'over_all_rating'=>$request->over_all_rating,
                'comment'=>$request->comment,
                'status'=>1,
            ]);
            $message ='Your review added successfully';
        }
        return $this->responseApi($review, true,$message, 200);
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
            return $this->responseApi([], false,$validator->messages()->first(),400);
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

    public function viewJobDetail($id)
    {
        $job    = Job::find(request()->id);
        if($job){
            $data = new JobResource($job);
            return $this->responseApi($data, true,'Job fetched Successfully', 200);   
        }else{
            return $this->responseApi([],false,'Job not found',400);   
        }
        
    }
    public function needToComplete(Request $request){
        $user     = $request->user();
        $today     = date('Y-m-d 00:00:00');
        $jobsIds  = JobApplication::where('bidder_id',$user->id)
                        ->where('status',1)
                        ->pluck('task_id')
                        ->toArray();
        $job = Job::whereIn('id',$jobsIds)->whereNot('status',6)->first();   
        if($job && $job->end_date == $today){                       
            $data = new JobResource($job);
            return $this->responseApi($data, true,'Job fetched Successfully', 200); 
        }else{
            return $this->responseApi([],false,'Job not found',400);   
        }
    }

    public function extendedJobDate(Request $request){
        $validator = Validator::make($request->all(), [
            'job_id' => ['required','exists:tasks,id'],
            'status' =>['required', 'integer', 'between:1,2'],
        ],[
            'task_id.required'=>'Job id required',
            'status.between'=>'Type field must be 1 or 2'
        ]);
        if ($validator->fails()) {
            return $this->responseApi([], false,$validator->messages()->first(),400);
        } else {
            $user       = $request->user();
            $jobAplication = JobApplication::where('bidder_id',$user->id)->where('task_id',$request->job_id)->first();
            $jobAplication->extended_status = $request->status;
            $jobAplication->is_extended     = 0;            
            if($request->status==1){                
                $job        = Job::find($request->job_id);              
                $bidEndDate = Carbon::parse($jobAplication->extended_date);
                $jobEndDate = Carbon::parse($job->end_date);
                if ($bidEndDate->gt($jobEndDate)) {
                    $jobAplication->end_date     = $jobAplication->extended_date;
                    $jobAplication->extended_date     = '';
                    $job->end_date = $jobAplication->end_date;
                    $job->save();
                }
            }
            $jobAplication->save();
            if($request->status==1){
                $extenstatus = "accepted";
            }else if($request->status==2){
                $extenstatus = "rejected";
            }else{
                $extenstatus = "pending";
            }
            $user      = $request->user();
            $notification = new Notification();
            $savedNotification = $notification->saveNotification([
                'type' => 13,
                'type_text'=>'agency_extend_date_status',
                'sender_id'=>$user->id,
                'receiver_id'=>$jobAplication->agency_id,
                'reference_id'=>$jobAplication->task_id,
                'message'=> $user->first_name.' has been '.$extenstatus.' for extended '.date("d-m-Y", strtotime($jobAplication->end_date)).' your job '.$jobAplication->job->title.'.'
            ]);
            $typeText = [
                1=>'accepted',
                2=>'rejected'
            ]; 
            return $this->responseApi([],true,'Extended date is '.$typeText[$request->status].' Successfully', 200);
        }
    }
}
