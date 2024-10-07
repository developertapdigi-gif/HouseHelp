<?php
namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Job;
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
        ->paginate(10);
        $jobList = [];
        foreach ($jobs as  $row) {
            $job = Job::find($row->id);
            $jobList[] = [
                'id'=>$job->id,
                'title'=>$job->title,
                'location'=>$job->location,
                'experiance_range'=>$job->experiance_range,
                'number_of_employees'=>$job->number_of_employees,
                'minimum_price'=>$job->minimum_price,
                'maximum_price'=>$job->maximum_price,
                'start_date'=>$job->start_date,
                'end_date'=>$job->end_date,
                'note'=>$job->note,
                'image'=>url($job->image),
                'skill_category'=>$job->skill->name ?? '',
                'agency'=>$job->agency
            ];
        }
        $response = [
            'jobs'=>$jobList
        ];
        return $this->responseApi($response, true, 'Job Fetched Successfully', 200);
    }
}
