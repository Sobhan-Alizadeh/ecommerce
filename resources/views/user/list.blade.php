@extends('admin.panel')
@section('panel')
@section('title' , 'لیست کاربران')

<div class="lg:py-8 w-95/100 bg-red-500m mx-auto" dir="rtl">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                <span>مدیریت کاربران</span>
                <svg class="w-3 h-3 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m9 18 6-6-6-6" />
                </svg>
                <span class="text-[#142033] font-semibold">لیست کاربران </span>
            </div>
            <h1 class="text-xl font-black text-[#00143A]">
                لیست کاربران
            </h1>
        </div>

        <form action="{{ url('user/search') }}" method="get" class="relative my-2 flex justify-between items-center gap-2 px-3">
            <div class="flex items-center gap-2 bg-[#F5F7FC] rounded-xl px-3 shadow-md shadow-[#FF8000]/40">
                <svg class="size-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>
                <input type="text" name="search" placeholder="جست‌وجوی کاربر..." class="w-full h-11 bg-[#F5F7FC] border border-transparent outline-none rounded-xl text-sm transition">
            </div>
            <button type="submit" class="flex justify-center items-center px-4 py-2 bg-[#F5F7FC] text-slate-500 rounded-lg font-bold shadow-md shadow-[#FF8000]/40 active:translate-y-0.5 active:shadow-none active:bg-[#f1f5ff] cursor-pointer transition">جستجو</button>
        </form>

        <a href="{{ url('user/create') }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-3
                  rounded-xl bg-[#FF8000] hover:bg-[#e87500]
                  text-white text-sm font-bold transition shadow-lg shadow-orange-500/15">

            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M5 12h14" />
            </svg>

            ایجاد کاربر جدید
        </a>

    </div>


    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white border border-[#E7EBF2] rounded-2xl p-5 flex items-center gap-4">
            <div class="size-8 rounded-xl bg-[#FFF0DF] text-[#FF8000] flex items-center justify-center">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="16" rx="2" />
                    <path d="M8 4v16M3 9h5" />
                </svg>
            </div>

            <div>
                <p class="text-xs text-slate-500">تعداد کل کاربران</p>
                <h3 class="font-black text-[#00143A] mt-1 in-fa" id="few_user"></h3>
            </div>
        </div>

    </div>


    <!-- Main Table Card -->
    <div class="bg-white border border-[#E7EBF2] rounded-2xl overflow-hidden">

        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-right">

                <thead class="bg-[#F8F9FC]">
                    <tr class="text-xs text-slate-500">

                        <th class="px-5 py-4 font-bold">آیدی کاربر</th>
                        <th class="px-5 py-4 font-bold text-center">نام کاربر</th>
                        <th class="px-5 py-4 font-bold text-center">ایمیل</th>
                        <th class="px-5 py-4 font-bold text-center">نوع سطح دسترسی کاربر</th>
                        <th class="px-5 py-4 font-bold text-center">عملیات</th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E7EBF2]" id="users">
                    @if($users)
                    @foreach($users as $user)
                    <tr class="hover:bg-[#FAFBFD] transition">

                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-bold text-[#00143A]">
                                    {{$user -> id}}
                                </span>
                            </div>
                        </td>

                        <td class="px-5 py-4">
                            <div class="text-center">
                                <span class="text-sm font-bold text-[#00143A]">
                                    {{$user -> name}}
                                </span>
                            </div>
                        </td>

                        <td class="px-5 py-4 text-center">
                            <span class="inline-flex px-3 py-1 rounded-full bg-green-50 text-green-600 text-[11px] font-bold">
                                {{$user -> email}}
                            </span>
                        </td>

                        <td class="px-5 py-4 text-center">
                            <span class="inline-flex px-3 py-1 rounded-full bg-gray-200 text-gray-600 text-[11px] font-bold">
                                @foreach($roles as $role)
                                @if($user->role == $role->id)
                                {{$role -> name}}
                                @endif
                                @endforeach
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{url('user/edit/' . $user -> id)}}"
                                    class="size-9 rounded-lg flex justify-center items-center bg-[#FFF0DF] text-[#FF8000]
                                                    hover:bg-[#FFE4C6] transition"
                                    title="ویرایش">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="ml-0.5 size-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </a>

                                <a href="{{url('user/delete/' . $user -> id)}}" class="size-9 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 flex justify-center items-center"
                                    onclick="return confirm('آیا از حذف این کاربر مطمئن هستید؟')">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <div class="text-center py-14">
                        <div
                            class="size-16 rounded-2xl bg-[#F5F7FC] text-slate-400 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-4-4" />
                            </svg>
                        </div>
                        <p class="font-bold text-[#00143A] text-sm">کاربری پیدا نشد!</p>
                    </div>
                    @endif

                </tbody>
            </table>

        </div>


        <!-- Empty State -->
        <div class="hidden text-center py-14">
            <div class="size-16 rounded-2xl bg-[#F5F7FC] text-slate-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
            </div>
            <p class="font-bold text-[#00143A] text-sm">کاربری پیدا نشد!</p>
            <p class="text-xs text-slate-400 mt-2">عبارت دیگری را جست‌وجو کنید.</p>
        </div>

    </div>

</div>

<div class="fixed w-full h-dvh top-0 right-0 bg-black/50 transition-all duration-300 flex justify-center items-center invisible opacity-0 z-99999">
    <div class="w-11/12 lg:w-1/3 p-5 rounded-xl bg-white flex flex-col items-center justify-center gap-4 lg:gap-8">
        <div class="size-16 rounded-full border-4 border-[#FF8000] border-t-4 border-t-white animate-spin"></div>
        <span class="lg:text-lg font-bold text-[#FF8000]">لطفا شکیبا باشید ...</span>
    </div>
</div>






<script>
    let users = document.getElementById('users')
    let few_user = document.getElementById('few_user')
    console.log(users.children.length)
    few_user.innerText = users.children.length
</script>

@endsection