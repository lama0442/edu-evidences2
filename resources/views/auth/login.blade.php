<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول الإدارة | إنجاز</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Tajawal', sans-serif; 
            background: radial-gradient(circle at top right, #1e1b4b, #0f172a);
            min-height: screen;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .glass-login {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 3rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .pin-input {
            letter-spacing: 0.5em;
            text-align: center;
            font-weight: 900;
        }
    </style>
</head>
<body class="antialiased p-6">

    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-indigo-600 rounded-3xl shadow-lg shadow-indigo-500/50 mb-4">
                <i class="fas fa-user-shield text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-black text-white">دخول الإدارة</h1>
            <p class="text-indigo-300 mt-2 font-bold">يرجى إدخال الرمز السري للوصول للوحة</p>
        </div>

        <div class="glass-login p-10">
            @if($errors->has('msg'))
                <div class="bg-red-50 border-r-4 border-red-500 text-red-700 p-4 rounded-xl mb-6 text-sm font-bold flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $errors->first('msg') }}
                </div>
            @endif

            <form action="{{ route('admin.verify') }}" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-indigo-950 font-black mb-3 mr-1 text-right">الرمز السري الخاص بك</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400">
                            <i class="fas fa-key"></i>
                        </span>
                        <input type="password" 
                               name="secret_code" 
                               required 
                               autofocus
                               class="w-full pr-12 pl-4 py-4 rounded-2xl border-2 border-slate-100 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 outline-none transition-all pin-input text-2xl text-indigo-900"
                               placeholder="••••••">
                    </div>
                </div>

                <button type="submit" class="w-full bg-indigo-950 hover:bg-indigo-800 text-white font-black py-4 rounded-2xl shadow-xl transition-all flex items-center justify-center gap-3 text-lg group">
                    <span>فتح اللوحة</span>
                    <i class="fas fa-chevron-left group-hover:-translate-x-1 transition-transform"></i>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                <a href="{{ url('/teacher') }}" class="text-slate-400 hover:text-indigo-600 text-sm font-bold transition-colors">
                    <i class="fas fa-arrow-right ml-1"></i> العودة لصفحة المعلم
                </a>
            </div>
        </div>

        <p class="text-center text-indigo-400/50 text-xs mt-10 font-bold tracking-widest uppercase">
            Injaz Platform &copy; 2026
        </p>
    </div>

</body>
</html>
