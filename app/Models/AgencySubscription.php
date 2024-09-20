<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
class AgencySubscription extends Model
{
    use HasFactory;
    protected $guarded = [];    

    public function getById($id)
    {
        return self::where('plan_id',$id)->where('agency_id',Auth::user()->id)->first();
    }
    public function getByAgencyId()
    {
        return self::where('agency_id',Auth::user()->id)->first();
    }
}
