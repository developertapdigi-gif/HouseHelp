<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\SkillCategory;

class Post extends Model
{
    use HasFactory;

    public function SkillCategory()
    {
        return $this->hasOne(SkillCategory::class, 'id', 'skill_id');
    }
}
