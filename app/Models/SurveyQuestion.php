<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SurveyQuestion extends Model
{
    protected $table = 'survey_questions';

    protected $fillable = ['survey', 'question', 'scale', 'live'];

    protected $casts = ['live' => 'boolean'];
}
