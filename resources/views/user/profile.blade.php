@extends('admin.panel')
@section('title', 'پروفایل کاربر')

@section('panel')
<div class="relative isolate min-h-[100vh] overflow-hidden bg-gradient-to-br from-[#d8f3ef] via-[#dce9f8] to-[#f5e8d8] px-4 py-8 sm:px-6 lg:px-8 font-[Yekan_Bakh_FaNum]">
    {{-- Background lights --}}
    <div class="pointer-events-none absolute -right-24 -top-24 -z-10 size-80 rounded-full bg-cyan-300/60 blur-[90px]"></div>
    <div class="pointer-events-none absolute -bottom-28 -left-20 -z-10 size-96 rounded-full bg-emerald-300/50 blur-[100px]"></div>
    <div class="pointer-events-none absolute left-1/3 top-1/3 -z-10 size-64 rounded-full bg-orange-200/60 blur-[90px]"></div>

    <div class="relative z-10 mx-auto w-full max-w-6xl">
        {{-- Page heading --}}
        <div class="mb-7 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="mb-3 flex items-center gap-2 text-xs font-medium text-slate-500">
                    <span>مدیریت کاربران</span>
                    <svg class="size-3 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                    </svg>
                    <span class="font-bold text-[#E9255A]">پروفایل کاربر</span>
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">پروفایل کاربر</h1>
                <p class="mt-2 text-sm text-slate-600">اطلاعات حساب و مشخصات این کاربر را مشاهده کنید.</p>
            </div>

            <a href="{{ url('user/edit/' . $user->id) }}"
               class="inline-flex w-fit items-center justify-center gap-2 rounded-2xl bg-[#E9255A] px-5 py-3 text-sm font-bold text-white shadow-[0_8px_22px_rgba(233,37,90,0.22)] transition hover:-translate-y-0.5 hover:bg-[#d91e50] hover:shadow-[0_12px_26px_rgba(233,37,90,0.28)] active:translate-y-0">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 13v5.25A2.25 2.25 0 0 1 15.75 20.5H5.25A2.25 2.25 0 0 1 3 18.25V7.75A2.25 2.25 0 0 1 5.25 5.5H11" />
                </svg>
                ویرایش اطلاعات کاربر
            </a>
        </div>

        {{-- Main glass layout --}}
        <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(260px,0.78fr)_minmax(0,1.7fr)]">
            {{-- Identity card --}}
            <aside class="relative overflow-hidden rounded-[2rem] border border-white/70 bg-white/30 p-6 shadow-[0_8px_40px_rgba(70,100,120,0.12)] backdrop-blur-2xl sm:p-8">
                <div class="pointer-events-none absolute -left-12 -top-14 size-40 rounded-full bg-white/40 blur-2xl"></div>
                <div class="relative flex flex-col items-center text-center">
                    <div class="relative mb-5">
                        <div class="absolute -inset-2 rounded-full bg-white/50 blur-md"></div>
                        <div class="relative flex size-32 items-center justify-center overflow-hidden rounded-full border-[5px] border-white/90 bg-white/50 shadow-[0_8px_25px_rgba(70,100,120,0.12)] sm:size-36">
                            @if($user->profile_image)
                                <img src="{{ asset('storage/' . $user->profile_image) }}" alt="تصویر پروفایل {{ $user->name }}" class="h-full w-full object-cover">
                            @else
                                <svg class="size-20 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.15">
                                    <circle cx="12" cy="8" r="4" />
                                    <path stroke-linecap="round" d="M4 21a8 8 0 0 1 16 0" />
                                </svg>
                            @endif
                        </div>
                        <span class="absolute bottom-1 left-1 size-5 rounded-full border-[3px] border-white bg-emerald-400" title="حساب کاربری"></span>
                    </div>

                    <h2 class="max-w-full break-words text-xl font-extrabold text-slate-800">{{ $user->name }}</h2>
                    <p class="mt-2 max-w-full break-all text-sm text-slate-600">{{ $user->email }}</p>

                    <div class="mt-5 flex flex-wrap items-center justify-center gap-2">
                        <span class="rounded-full border border-[#E9255A]/10 bg-[#E9255A]/10 px-3 py-1.5 text-xs font-bold text-[#D91E50]">
                            @forelse($roles as $role)
                                @if($user->role == $role->id)
                                    {{ $role->name }}
                                    @break
                                @endif
                            @empty
                                کاربر
                            @endforelse
                        </span>
                    </div>

                    <div class="my-7 h-px w-full bg-white/70"></div>

                    <div class="grid w-full grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-white/70 bg-white/25 p-3">
                            <span class="mb-1 block text-[11px] text-slate-500 text-right">وضعیت حساب</span>
                            <span class="flex justify-center items-center gap-1.5 text-sm font-bold text-slate-700 text-center">
                                <span class="size-2 rounded-full bg-emerald-400"></span>
                                ثبت‌شده
                            </span>
                        </div>
                        <div class="rounded-2xl border border-white/70 bg-white/25 p-3">
                            <span class="mb-1 block text-[11px] text-slate-500 text-right">شناسه</span>
                            <span class="text-sm font-bold text-slate-700">#{{ $user->id }}</span>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Information card --}}
            <section class="rounded-[2rem] border border-white/70 bg-white/30 p-5 shadow-[0_8px_40px_rgba(70,100,120,0.12)] backdrop-blur-2xl sm:p-7 lg:p-8">
                <div class="mb-6 flex items-center gap-3">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-[#E9255A]/10 text-[#E9255A]">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0A17.9 17.9 0 0 1 12 21.75c-2.7 0-5.25-.6-7.5-1.65Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-800">اطلاعات کاربری</h3>
                        <p class="mt-0.5 text-xs text-slate-500">مشخصات ثبت‌شده برای این حساب</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-white/80 bg-white/35 p-4 transition hover:bg-white/50">
                        <span class="mb-2 block text-xs text-slate-500">نام و نام خانوادگی</span>
                        <span class="block text-center break-words text-sm font-bold text-slate-800">{{ $user->name ?: '—' }}</span>
                    </div>
                    <div class="rounded-2xl border border-white/80 bg-white/35 p-4 transition hover:bg-white/50">
                        <span class="mb-2 block text-xs text-slate-500">شناسه کاربر</span>
                        <span class="block text-center text-sm font-bold text-slate-800">#{{ $user->id }}</span>
                    </div>
                    <div class="rounded-2xl border border-white/80 bg-white/35 p-4 transition hover:bg-white/50">
                        <span class="mb-2 block text-xs text-slate-500">آدرس ایمیل</span>
                        <span class="block break-all text-center text-sm font-bold text-slate-800">{{ $user->email ?: '—' }}</span>
                    </div>
                    @if(!empty($user->phone))
                    <div class="rounded-2xl border border-white/80 bg-white/35 p-4 transition hover:bg-white/50">
                        <span class="mb-2 block text-xs text-slate-500">شماره موبایل</span>
                        <span class="block text-center text-sm font-bold text-slate-800">{{ $user->phone }}</span>
                    </div>
                    @endif
                </div>

                <div class="mb-5 mt-8 flex items-center gap-3">
                    <div class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-[#E9255A]/10 text-[#E9255A]">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m5-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-800">اطلاعات حساب</h3>
                        <p class="mt-0.5 text-xs text-slate-500">جزئیات عضویت و سطح دسترسی</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-white/80 bg-white/35 p-4">
                        <span class="mb-2 block text-xs text-slate-500">سطح دسترسی</span>
                        <span class="flex justify-center items-center">
                            <div class="inline-flex rounded-full border border-[#E9255A]/10 bg-[#E9255A]/10 px-3 py-1.5 text-xs font-bold text-[#D91E50]">
                                @forelse($roles as $role)
                                    @if($user->role == $role->id)
                                        {{ $role->name }}
                                        @break
                                    @endif
                                @empty
                                    —
                                @endforelse
                            </div>
                        </span>
                    </div>
                    <div class="rounded-2xl border border-white/80 bg-white/35 p-4">
                        <span class="mb-2 block text-xs text-slate-500">تاریخ عضویت</span>
                        @if($user->created_at)
                        @php
                        $created_at = explode(' ', $user->created_at);
                        $date = explode('-', $created_at[0]);
                        $formatedDate = implode('/', $date);
                        @endphp
                        <span class="block text-center text-sm font-bold text-slate-800">{{ $formatedDate }}</span>
                        <span class="block text-center text-sm font-bold text-slate-800">{{ $created_at[1] }}</span>
                        @else
                        <span class="block text-center text-sm font-bold text-slate-800">{{ '—' }}</span>
                        @endif
                    </div>
                </div>

                <div class="mt-7 flex flex-col-reverse gap-3 border-t border-white/70 pt-6 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs leading-6 text-slate-500">برای تغییر مشخصات یا اطلاعات حساب، از دکمه ویرایش استفاده کنید.</p>
                    <a href="{{ url('user/edit/' . $user->id) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white/50 px-4 py-2.5 text-sm font-bold text-[#E9255A] ring-1 ring-white/80 transition hover:bg-white/80">
                        ویرایش پروفایل
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                        </svg>
                    </a>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
