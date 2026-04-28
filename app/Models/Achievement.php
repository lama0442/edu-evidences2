<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    // تأكدي أن الإملاء صحيح هنا (بدون كلمة البيانات)
    protected $fillable = [
        'teacher_name', 
        'school', 
        'subject', 
        'rank', 
        'indicator_title', // أضفت هذا لأنه موجود في الكنترولر
        'evidences_data', 
        'file_paths', 
        'strategies',
        'evidence_link'    // أضفت هذا أيضاً
    ];

    protected $casts = [
        'evidences_data' => 'array',
        'file_paths'     => 'array',
        'strategies'     => 'array',
    ];
}