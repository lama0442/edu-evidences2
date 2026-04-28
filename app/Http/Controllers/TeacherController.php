<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Achievement; 
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function index()
    {
        return view('teacher_page'); 
    }

    public function store(Request $request)
{
    try {
        $achievement = new \App\Models\Achievement();
        
        $achievement->teacher_name = $request->teacher_name;
        $achievement->school       = $request->school;
        $achievement->subject      = $request->subject;
        
        // استقبال البيانات التي تم تحويلها لـ JSON في الجافاسكريبت
        $achievement->evidences_data = $request->evidences_data; 
        $achievement->strategies     = $request->strategies;

        // معالجة الملفات (إذا كنتِ ترفعين ملفات فعلياً)
        if ($request->hasFile('files')) {
            $paths = [];
            foreach ($request->file('files') as $file) {
                $paths[] = $file->store('evidences', 'public');
            }
            $achievement->file_paths = $paths;
        }

        $achievement->save();

        return response()->json(['success' => true, 'message' => 'تم الحفظ بنجاح!']);

    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'حدث خطأ: ' . $e->getMessage()], 500);
    }
}
    
    

    public function managerDashboard()
    {
        $teachers = Achievement::orderBy('created_at', 'desc')->get(); 
        return view('manager', compact('teachers'));
    }

    public function showTeacherDetails($id)
    {
        $teacher = Achievement::findOrFail($id);
        return view('teacher_details', compact('teacher'));
    }

    public function welcome() {
        return view('welcome');
    }
}