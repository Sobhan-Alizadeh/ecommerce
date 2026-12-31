@extends('admin.panel')
@section('panel')
@section('title' , 'ویرایش اطلاعات کاربر')

<div class="px-8 py-2 bg-red-500 fixed top-10 left-1/2 -translate-x-1/2  z-20  justify-center items-center transition_speed  -translate-y-20 exist_user">{{session ('message_exist_user')}}</div>
<div class="px-8 py-2 bg-green-500 fixed top-10 left-1/2 -translate-x-1/2  z-20  justify-center items-center transition_speed  -translate-y-20 insert_user">{{session ('message_insert_user')}}</div>

<div class="w-full min-h-screen bg-slate-50 p-4 md:p-8" dir="rtl">
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>

                <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                    <span>مدیریت کاربران</span>
                    <svg class="w-3 h-3 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m9 18 6-6-6-6"></path>
                    </svg>
                    <span class="text-[#142033] font-semibold">ویرایش اطلاعات کاربر</span>
                </div>


                <h1 class="md:text-2xl text-lg font-extrabold text-slate-800">
                    ویرایش اطلاعات کاربر
                </h1>

            </div>
            <a href="{{ url('user/list') }}" class="flex items-center gap-2 text-sm text-slate-500 hover:text-blue-600 transition">
                <span>بازگشت</span>
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M15 18l-6-6 6-6"></path>
                </svg>
            </a>
        </div>
        <form action="{{ url('user/update') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
            @csrf
            <input type="hidden" name="id" autocomplete="off" value="{{ $user->id }}">
            <div class="px-5 md:px-8 py-5 border-b border-slate-100 flex items-center gap-3">
                <div class="size-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75A2.25 2.25 0 016 4.5h3l2.25 2.25H18A2.25 2.25 0 0120.25 9v8.25A2.25 2.25 0 0118 19.5H6a2.25 2.25 0 01-2.25-2.25V6.75z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 text-lg">
                        مشخصات کاربر
                    </h2>

                </div>
            </div>
            <div class="p-5 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6">
                    <div class="flex flex-col col-span-full gap-2">
                        <label for="profile_image" class="text-sm font-semibold text-slate-700">
                            عکس پروفایل
                            <!-- <span class="text-red-500">*</span> -->
                        </label>
                        <div class="flex flex-col justify-center items-center gap-1 w-full p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 placeholder:text-right text-left outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 overflow-hidden">
                            <input type="file" name="profile_image" id="profile_image" accept="image/*" class="hidden">
                            <label for="profile_image" class="flex items-center gap-1 font-medium cursor-pointer hover:underline hover:text-blue-500">
                                <span>انتخاب فایل</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="size-5.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z" />
                                </svg>
                            </label>
                            @if($user->profile_image)
                            <span id="profile_image_name" class="w-full text-center text-slate-400">{{ $user->profile_image }}</span>
                            @else
                            <span id="profile_image_name" class="w-full text-center text-slate-400">هیچ فایلی انتخاب نشده</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="name" class="text-sm font-semibold text-slate-700">
                            نام و نام خانوادگی
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" required placeholder="مثلاً  مهدی فلانی" value="{{ $user->name }}" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="email" class="text-sm font-semibold text-slate-700">
                            ایمیل
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" required dir="ltr" placeholder="example@email.com" value="{{ $user->email }}" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 placeholder:text-right text-left outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="password" class="text-sm font-semibold text-slate-700">
                            رمز عبور جدید
                            <!-- <span class="text-red-500">*</span> -->
                        </label>
                        <input type="password" name="password" id="password" minlength="8" dir="ltr" placeholder="حداقل 8 رقم" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 placeholder:text-right text-left outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="role" class="text-sm font-semibold text-slate-700">
                            سطح دسترسی
                            <!-- <span class="text-red-500">*</span> -->
                        </label>
                        @php
                        $selectedId = 0;
                        $selectedName = "کاربر عادی";
                        foreach($roles as $role) {
                        if($role->id == $user->role) {
                        $selectedId = $role->id;
                        $selectedName = $role->name;
                        }
                        }
                        @endphp
                        <select name="role" id="role" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 placeholder:text-right outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            <option value="{{ $selectedId }}" selected>{{ $selectedName }}</option>
                            @foreach($roles as $role)
                            @if($role->id != $selectedId)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endif
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="px-5 md:px-8 py-5 bg-slate-50/80 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-slate-400">
                    <span class="text-red-500">*</span>
                    فیلدهای ستاره‌دار الزامی هستند.
                </p>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <button type="reset" class="flex-1 sm:flex-none px-5 py-3 rounded-xl text-sm font-semibold text-slate-500 bg-white border border-slate-200 hover:bg-slate-100 cursor-pointer transition">
                        پاک کردن
                    </button>
                    <button type="submit" class="flex-1 sm:flex-none px-7 py-3 rounded-xl text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 active:scale-[0.98] shadow-lg shadow-blue-600/20 cursor-pointer transition">
                        ثبت تغییرات
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    let exist_user = document.querySelector('.exist_user')
    @if (session('message_exist_user'))
        setTimeout(() => {
            exist_user.classList.remove('-translate-y-20')
            move_img('sign_up')
        }, 300);
        setTimeout(() => {
            exist_user.classList.add('-translate-y-20')
        }, 3000);
    @endif

    //--------file selected name change--------
    document.querySelector('#profile_image').addEventListener('change', function() {
        if(this.files[0]) {
            document.querySelector('#profile_image_name').textContent = this.files[0].name
        } else {
            document.querySelector('#profile_image_name').textContent = 'هیچ فایلی انتخاب نشده'
        }
    })
</script>




@endsection