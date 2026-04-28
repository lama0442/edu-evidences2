<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Achievement; // تأكدي أن الموديل موجود بهذا الاسم
use Illuminate\Support\Facades\Log;

class AchievementController extends Controller
{
    public function store(Request $request)
    {
        // التحقق من البيانات المرسلة من JavaScript
        $request->validate([
            'teacher_name' => 'required|string|max:255',
            'file_path'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);

        try {
            $path = null;
            if ($request->hasFile('file_path')) {
                $path = $request->file('file_path')->store('achievements', 'public');
            }

            // إنشاء السجل في قاعدة البيانات
            Achievement::create([
                'teacher_name'   => $request->teacher_name,
                'school'         => $request->school,
                'subject'        => $request->subject,
                'rank'           => $request->rank,
                'indicator_title'=> $request->indicator_index,
                'file_paths'     => $path ? [$path] : [], 
                'evidence_link'  => $request->link,
            ]);

            return response()->json(['success' => true, 'message' => 'تم الحفظ بنجاح! 🎉']);

        } catch (\Exception $e) {
            Log::error("خطأ في الحفظ: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'حدث خطأ: ' . $e->getMessage()], 500);
        }
    }
}