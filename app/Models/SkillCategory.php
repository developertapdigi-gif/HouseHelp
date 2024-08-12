<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillCategory extends Model
{
    use HasFactory;
    protected $table = 'skill_categories';
    protected $fillable = [
        'name',
        'status',
    ];

    public static function getStatus(){
        $array= [0=>'Disable',1=>'Enable'];
        return $array;
    }

    public function getStatusValue($value){
        if($value == 1)
        return 'Enable';
        else
        return 'Disable';
    }

    public static function getAllSkillCategory(){
        $skillcategory = SkillCategory::where('status','1')->get();
        return $skillcategory;
    }
}
