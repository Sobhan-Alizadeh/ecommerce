@include('header')
<title>صفحه ثبت‌نام</title>
</head>
<body class="font-[Yekan_Bakh_FaNum]">
    <div dir="rtl" class="min-h-screen relative overflow-hidden flex items-center justify-center p-5 bg-gradient-to-br from-[#d8f3ef] via-[#dce9f8] to-[#f5e8d8]">
        <!-- error messages display -->
        @if(session('signUp-failed'))
            <div class="fixed top-5 left-5 flex flex-col justify-center items-center bg-[#E9255A] text-white px-4 py-2 rounded-xl shadow-xl shadow-[#E9255A]/20 animate-[fade-down-up_700ms_ease-in-out_1]" onclick="makeHidden(this)">
                <span>{{ session('signUp-failed') }}</span>
                <a href="login" class="text-lg font-bold hover:underline">ورود</a>
            </div>
        @endif
        
        @if(session('login-failed'))
            <div class="fixed top-5 left-5 flex flex-col justify-center items-center bg-[#E9255A] text-white px-4 py-2 rounded-xl shadow-xl shadow-[#E9255A]/20 animate-[fade-down-up_700ms_ease-in-out_1]" onclick="makeHidden(this)">
                <span>{{ session('login-failed') }}</span>
            </div>
        @endif
        
        <!-- نورهای پس زمینه -->
        <div class="absolute -top-20 -right-20 w-96 h-96 rounded-full bg-cyan-300/70 blur-[90px]"></div>
        <div class="absolute -bottom-20 -left-20 w-96 h-96 rounded-full bg-emerald-300/60 blur-[90px]"></div>
        <div class="absolute top-1/3 left-1/3 w-64 h-64 rounded-full bg-orange-200/70 blur-[90px]"></div>
        
        <!-- form -->
        <form action="store" method="POST" class="relative z-10 w-full max-w-sm p-8 rounded-3xl bg-white/25 backdrop-blur-2xl border border-white/70 shadow-[0_8px_40px_rgba(70,100,120,0.15)]">
            @csrf
            <!-- close X button -->
            <a href="{{ url('/') }}" class="absolute flex justify-center items-center -right-3 -top-3 bg-[#E9255A] rounded-full size-10 text-white shadow-[0px_5px_15px_0px] shadow-[#E9255A]/25 active:translate-y-0.5 active:shadow-none cursor-pointer transition" id="user-panel-x-button">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="size-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </a>

            <!-- عنوان صفحه -->
            <h1 class="text-[27px] font-extrabold text-slate-800
            text-center mb-8">
                ایجاد حساب کاربری
            </h1>

            <!-- نام -->
            <div class="mb-4">
                <label class="block mb-2 text-slate-700">
                    نام و نام خانوادگی:
                </label>
                <input type="text" name="name" placeholder="نام شما" required class="w-full p-3 border outline-none rounded-xl bg-white/20 border-white/70 text-slate-800 placeholder-slate-500 placeholder:text-sm focus:bg-white/35 focus:border-white">
            </div>

            <!-- ایمیل -->
            <div class="mb-4">
                <label class="block mb-2 text-slate-700">
                    ایمیل:
                </label>
                <input type="email" name="email" placeholder="example@email.com" required class="w-full p-3 border outline-none rounded-xl bg-white/20 border-white/70 text-slate-800 placeholder-slate-500 placeholder:text-sm focus:bg-white/35 focus:border-white">
            </div>

            <!-- رمز عبور -->
            <div class="mb-10">
                <label class="block mb-2 text-slate-700">
                    رمز عبور:
                </label>
                <input type="password" name=password placeholder="حداقل 8 کاراکتر" minlength="8" required class="w-full p-3 border outline-none rounded-xl bg-white/20 border-white/70 text-slate-800 placeholder-slate-500 placeholder:text-sm focus:bg-white/35 focus:border-white">
            </div>

            <!-- دکمه ثبت نام -->
            <button type="submit" class="w-full p-3 rounded-xl bg-white/35 backdrop-blur-xl border border-white/80 text-slate-800 font-extrabold shadow-[0_4px_20px_rgba(80,110,130,0.12)] active:translate-y-0.5 active:shadow-none active:bg-white cursor-pointer transition">
            ثبت نام
            </button>
            <p class="mt-6 text-sm text-center text-slate-600">
                قبلاً حساب کاربری ساختی؟
                <a href="login" class="font-extrabold text-slate-900 hover:underline">
                    وارد شو
                </a>
            </p>
        </form>
    </div>
    @include('footer')