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
                <input type="text" name="name" placeholder="نام شما" required class="w-full px-4 py-3 border outline-none rounded-xl bg-white/20 border-white/70 text-slate-800 placeholder-slate-500 placeholder:text-sm focus:placeholder-transparent focus:bg-white/35 focus:border-white">
            </div>

            <!-- ایمیل -->
            <div class="mb-4">
                <label class="block mb-2 text-slate-700">
                    ایمیل:
                </label>
                <input type="email" name="email" placeholder="example@email.com" required dir="ltr" class="w-full px-4 py-3 border outline-none rounded-xl bg-white/20 border-white/70 text-slate-800 placeholder-slate-500 placeholder:text-sm text-left focus:placeholder-transparent focus:bg-white/35 focus:border-white">
            </div>

            <!-- رمز عبور -->
            <div class="mb-10">
                <label for="password" class="block mb-2 text-slate-700">
                    رمز عبور:
                </label>
                <div class="relative flex justify-between items-center w-full group">
                    <input type="password" name="password" id="password" placeholder="حداقل 8 کاراکتر" minlength="8" required dir="ltr" class="w-full px-4 py-3 border outline-none rounded-xl bg-white/20 border-white/70 text-slate-800 placeholder-slate-500 placeholder:text-sm placeholder:text-right text-left focus:placeholder-transparent focus:bg-white/35 focus:border-white">
                    <button type="button" id="show" class="justify-center items-center hidden size-12 absolute text-slate-500 cursor-pointer group-focus-within:flex" onclick="togglePassword()">
                        <!-- open eye svg -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-4" id="eye">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <!-- closed eye svg -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="hidden size-4" id="closed-eye">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- دکمه ثبت نام -->
            <button type="submit" class="w-full p-3 rounded-xl bg-white/35 backdrop-blur-xl border border-white/80 text-slate-800 font-extrabold shadow-[0_4px_20px_rgba(80,110,130,0.12)] active:translate-y-0.5 active:shadow-none active:bg-white cursor-pointer transition">
            ثبت نام
            </button>
            <p class="mt-4 text-sm text-center text-slate-600">
                قبلاً حساب کاربری ساختی؟
                <a href="login" class="font-extrabold text-slate-900 hover:underline">
                    وارد شو
                </a>
            </p>
        </form>
    </div>
    

    <script>
        //--------PASSWORD SHOW & HIDE BUTTON--------
        const password = document.querySelector('#password')
        const showBtn = document.querySelector('#show')
        const eye = document.querySelector('#eye')
        const closedEye = document.querySelector('#closed-eye')
        function togglePassword() {
            if (password.type == "password") {
                password.type = "text"
            } else {
                password.type = "password"
            }
            eye.classList.toggle('hidden')
            closedEye.classList.toggle('hidden')
        }
    </script>
@include('footer')