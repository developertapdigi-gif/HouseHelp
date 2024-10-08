<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Job;
class JobResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'title'=>$this->title,
            'location'=>$this->location,
            'latitude'=>$this->latitude,
            'longitude'=>$this->longitude,
            'experiance_range'=>Job::EXPERIENCE_RANGE[$this->experiance_range],
            'number_of_employees'=>$this->number_of_employees,
            'minimum_price'=>$this->minimum_price,
            'maximum_price'=>$this->maximum_price,
            'start_date'=>$this->start_date,
            'end_date'=>$this->end_date,
            'note'=>$this->note,      
            'image'=>$this->image ? url($this->image): '',
            'skill_category'=>$this->skill->name ?? '',
            'agency'=>new UserResource($this->agency)
        ];
    }
}
