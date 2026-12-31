@extends('admin.panel')
@section('panel')
@section('title' , 'پروفایل کاربر ')

<div class="lg:py-8 w-[95%] mx-auto" dir="rtl">
    <!-- Page Header -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
            <span>مدیریت کاربران</span>
            <svg class="size-3 rotate-180" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2">
                <path d="m9 18 6-6-6-6" />
            </svg>
            <span class="text-[#142033] font-semibold">
                پروفایل کاربر
            </span>
        </div>
        <h1 class="text-xl font-black text-[#00143A]">
            پروفایل کاربر
        </h1>
    </div>

    <!-- Profile Card -->
    <div class="bg-white border border-[#E7EBF2] rounded-2xl overflow-hidden">
        <!-- Profile Header -->
        <div class="bg-[#F8F9FC] border-b border-[#E7EBF2] py-9 px-5">
            <div class="flex flex-col items-center text-center">
                <!-- Profile Image -->
                <div class="size-24 rounded-full bg-white border-4 border-white
                    shadow-md overflow-hidden flex items-center justify-center mb-4">
                    <!-- Replace with user's actual profile_image if available -->
                    @if(!empty($user->profile_image))
                    <img src="{{ asset('storage/' . $user->profile_image) }}"
                        alt="Profile"
                        class="w-full h-full object-cover">
                    @else
                    <svg class="size-12 text-slate-300"
                        viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.3">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21a8 8 0 0 1 16 0" />
                    </svg>
                    @endif
                </div>
                <!-- Name -->
                <h2 class="text-lg font-black text-[#00143A] mb-2">
                    {{ $user->name }}
                </h2>
                <!-- Email -->
                <span class="text-xs font-semibold text-slate-500">
                    {{ $user->email }}
                </span>
            </div>
        </div>
        <!-- User Information -->
        <div class="p-5 sm:p-7">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-black text-sm text-[#00143A]">
                    اطلاعات کاربری
                </h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- User ID -->
                <div class="bg-[#F8F9FC] border border-[#E7EBF2]
                    rounded-xl p-4">
                    <span class="text-xs text-slate-400 block mb-2">
                        شناسه کاربر
                    </span>
                    <span class="text-sm font-bold text-[#00143A]">
                        #{{ $user->id }}
                    </span>
                </div>
                <!-- User Name -->
                <div class="bg-[#F8F9FC] border border-[#E7EBF2]
                    rounded-xl p-4">
                    <span class="text-xs text-slate-400 block mb-2">
                        نام و نام خانوادگی
                    </span>
                    <span class="text-sm font-bold text-[#00143A]">
                        {{ $user->name }}
                    </span>
                </div>
                <!-- Email -->
                <div class="bg-[#F8F9FC] border border-[#E7EBF2]
                    rounded-xl p-4">
                    <span class="text-xs text-slate-400 block mb-2">
                        آدرس ایمیل
                    </span>
                    <span class="text-sm font-bold text-[#00143A] break-all">
                        {{ $user->email }}
                    </span>
                </div>
                <!-- Phone (if available) -->
                @if(!empty($user->phone))
                <div class="bg-[#F8F9FC] border border-[#E7EBF2]
                    rounded-xl p-4">
                    <span class="text-xs text-slate-400 block mb-2">
                        شماره موبایل
                    </span>
                    <span class="text-sm font-bold text-[#00143A]">
                        {{ $user->phone }}
                    </span>
                </div>
                @endif
            </div>
            <!-- Account Information -->
            <div class="mt-8 mb-5">
                <h3 class="font-black text-sm text-[#00143A]">
                    اطلاعات حساب
                </h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Role -->
                <div class="bg-[#F8F9FC] border border-[#E7EBF2]
                    rounded-xl p-4">
                    <span class="text-xs text-slate-400 block mb-3">
                        سطح دسترسی
                    </span>
                    <span class="inline-flex px-3 py-1.5 rounded-full
                        bg-gray-200 text-gray-600 text-[11px] font-bold">
                        @foreach($roles as $role)
                        @if($user->role == $role->id)
                        {{ $role->name }}
                        @endif
                        @endforeach
                    </span>
                </div>
                <!-- Registration Date -->
                <div class="bg-[#F8F9FC] border border-[#E7EBF2]
                    rounded-xl p-4">
                    <span class="text-xs text-slate-400 block mb-2">
                        تاریخ عضویت
                    </span>
                    <span class="text-sm font-bold text-[#00143A]">
                        {{ $user->created_at ?? '—' }}
                    </span>
                </div>
            </div>
            <!-- Actions -->
            <div class="flex justify-start mt-8 pt-5 border-t border-[#E7EBF2]">
                <a href="{{ url('user/edit/' . $user->id) }}"
                    class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#FFF0DF] text-[#FF8000] text-xs font-bold hover:bg-[#FFE4C6] transition">
                    <svg class="size-4" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                    </svg>
                    ویرایش اطلاعات کاربر
                </a>
            </div>
        </div>
    </div>
</div>

@endsection