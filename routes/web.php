<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;
use Illuminate\Http\Request;


Route::get('/', function () {
    return view('welcome'); 
});


Route::get('/teacher', function () { 
    return view('teacher'); 
})->name('teacher.form');


Route::post('/save-teacher', [TeacherController::class, 'store'])->name('teacher.store');




Route::get('/admin/login', function () {
    return view('auth.login'); 
})->name('admin.login');


Route::post('/admin-verify', function (Request $request) {
    
    if ($request->secret_code === 'xcv2390' || $request->password === env('ADMIN_PASSWORD')) { 
        session(['admin_authenticated' => true]); 
        return redirect('/admin-panel');
    }
    return back()->withErrors(['msg' => 'الرمز السري خطأ!']);
})->name('admin.verify');


Route::get('/admin/logout', function() {
    session()->forget('admin_authenticated');
    session()->flush();
    return redirect()->route('admin.login');
});




Route::middleware([\App\Http\Middleware\AdminAuth::class])->group(function () {

    Route::get('/admin-panel', [TeacherController::class, 'managerDashboard'])->name('dashboard');

    Route::get('/manager/teacher/{id}', [TeacherController::class, 'showTeacherDetails']);

   
    Route::get('/admin', function() {
        return redirect('/admin-panel');
    });

});


