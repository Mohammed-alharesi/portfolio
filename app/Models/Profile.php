<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $table = 'profile';

    protected $fillable = [
        'name',
        'job_title',
        'upload_img',
        'bio',
        'gmail_icon',
        'github_icon',
        'year_experience',
        'technical_skills',
        'complete_projects',
        'satisfy_client',
        'cv_link',
    ];
}
