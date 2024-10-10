<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\{Job,HomeFeed};
use App\Http\Resources\{JobResource,JobCollection,HomeFeedResource,HomeFeedCollection};
class JobController extends BaseController
{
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
