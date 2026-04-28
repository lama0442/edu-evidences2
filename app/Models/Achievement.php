<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'teacher_name', 
        'school', 
        'subject', 
        'rank', 
        'indicator_title',
        'evidences_data', 
        'file_paths', 
        'strategies',
        'evidence_link'    
    ];

    protected $casts = [
        'evidences_data' => 'array',
        'file_paths'     => 'array',
        'strategies'     => 'array',
    ];
}