<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Job;
use App\Http\Resources\JobResource;
class JobController extends BaseController
{
    public function homeListing(Request $request)
    { 
        $validator = Validator::make($request->all(), [
            'latitude' => 'required',
            'logitude' => 'required',
        ]);
        if ($validator->fails()) {
            return $this->responseApi($validator->messages()->all(), false, __('Validation Errors'), 400);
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
        return JobResource::collection($jobs);
    }
}
