<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\{Job,JobLike,JobApplication};
class JobResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {      
        $user       = $request->user();   
        if(array_key_exists($this->experiance_range, Job::EXPERIENCE_RANGE)){
           $range = Job::EXPERIENCE_RANGE[$this->experiance_range];
        }else{
            $range = Job::EXPERIENCE_RANGE[1];
        }
        $likes      = $this->likes;
        $isOwner    = false;
        if($user->id==$this->author_id){
            $isOwner    = true;
        }
        $jobLike   = JobLike::where('task_id',$this->id)->where('user_id',$user->id)->first(); 
        $isAlreadyApplied = JobApplication::where('bidder_id',$user->id)->where('task_id',$this->id)->first();
        $is_applied = 0;
        if($isAlreadyApplied){
            $is_applied = 1;
        }
        return [
            'id'=>$this->id,
            'is_owner'=>$isOwner,
            'title'=>$this->title,
            'location'=>$this->location,
            'latitude'=>$this->latitude,
            'longitude'=>$this->longitude,
            'experiance_range'=>$range,
            'number_of_employees'=>$this->number_of_employees,
            'minimum_price'=>$this->minimum_price,
            'maximum_price'=>$this->maximum_price,
            'start_date'=>$this->start_date,
            'end_date'=>$this->end_date,
            'status'=>'Open',
            'is_applied'=>$is_applied,
            'note'=>$this->note,      
            'like_count'=>$likes->count(),
            'user_likes'=>new JobLikeResource($jobLike),           
            'image'=>$this->image ? url($this->image): '',
            'skill_category'=>$this->skill->name ?? '',
            'agency'=>new UserResource($this->agency)
        ];
    }
}
