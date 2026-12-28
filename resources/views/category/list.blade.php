@extends('admin.panel')
@section('panel')
@section('title' , 'لیست دسته‌بندی ها')

<div class="lg:py-8 w-95/100 bg-red-500m mx-auto" dir="rtl">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                <span>مدیریت دسته‌بندی ها</span>
                <svg class="w-3 h-3 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m9 18 6-6-6-6" />
                </svg>
                <span class="text-[#142033] font-semibold">لیست دسته‌بندی ها </span>
            </div>
            <h1 class="text-xl font-black text-[#00143A]">
                لیست دسته‌بندی ها
            </h1>
        </div>

        <form action="{{ url('category/search') }}" method="get" class="relative my-2 flex justify-between items-center gap-2 px-3">
            <div class="flex items-center gap-2 bg-[#F5F7FC] rounded-xl px-3 shadow-md shadow-[#FF8000]/40">
                <svg class="size-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>
                <input type="text" name="search" placeholder="جست‌وجوی نام دسته‌بندی..." class="w-full h-11 bg-[#F5F7FC] border border-transparent outline-none rounded-xl text-sm transition">
            </div>
            <button type="submit" class="flex justify-center items-center px-4 py-2 bg-[#F5F7FC] text-slate-500 rounded-lg font-bold shadow-md shadow-[#FF8000]/40 active:translate-y-0.5 active:shadow-none active:bg-[#f1f5ff] cursor-pointer transition">جستجو</button>
        </form>

        <a href="{{ url('category/create') }}"
            class="inline-flex items-center justify-center gap-2 px-5 py-3
                  rounded-xl bg-[#FF8000] hover:bg-[#e87500]
                  text-white text-sm font-bold transition shadow-lg shadow-orange-500/15">

            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M5 12h14" />
            </svg>

            ایجاد دسته‌بندی جدید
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
                <p class="text-xs text-slate-500">تعداد کل دسته‌بندی ها</p>
                <h3 class="font-black text-[#00143A] mt-1 in-fa" id="few_category"></h3>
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

                        <th class="px-5 py-4 font-bold">آیدی دسته‌بندی</th>
                        <th class="px-5 py-4 font-bold text-center">نام دسته‌بندی</th>
                        <th class="px-5 py-4 font-bold text-center">دسته‌بندی والد</th>
                        <th class="px-5 py-4 font-bold text-center">عملیات</th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E7EBF2]" id="categories">
                    @if($categories)
                    @foreach($categories as $category)
                    <tr class="hover:bg-[#FAFBFD] transition">

                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-bold text-[#00143A]">
                                    {{$category -> id}}
                                </span>
                            </div>
                        </td>

                        <td class="px-5 py-4">
                            <div class="text-center">
                                <span class="text-sm font-bold text-[#00143A]">
                                    {{$category -> name}}
                                </span>
                            </div>
                        </td>

                        <td class="px-5 py-4">
                            <div class="text-center">
                                <span class="inline-flex px-3 py-1 rounded-full bg-gray-200 text-gray-600 text-[11px] font-bold">
                                    @php
                                        $isFound = false;
                                    @endphp
                                    @foreach($categories as $parentCategory)
                                        @if($parentCategory->id == $category->parent_id)
                                            {{$parentCategory -> name}}
                                            @php
                                                $isFound = true;
                                            @endphp
                                        @endif
                                    @endforeach
                                    @if(!$isFound)
                                        بدون دسته‌بندی
                                    @endif
                                </span>
                            </div>
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">

                                @if($category->id != 0)
                                <a href="{{url('category/edit/' . $category -> id)}}"
                                    class="size-9 rounded-lg flex justify-center items-center bg-[#FFF0DF] text-[#FF8000]
                                                    hover:bg-[#FFE4C6] transition"
                                    title="ویرایش">

                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="m16 4 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 16l-.8 4Z" />
                                    </svg>
                                </a>

                                <a href="{{url('category/delete/' . $category -> id)}}" class="size-9 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 flex justify-center items-center"
                                onclick="return confirm('آیا از حذف این دسته‌بندی مطمئن هستید؟')">
                                    <svg class="w-4 h-4 mx-auto" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14" />
                                        <path d="M10 11v5M14 11v5" />
                                    </svg>
                                </a>
                                @endif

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
                        <p class="font-bold text-[#00143A] text-sm">دسته‌بندی‌ای پیدا نشد!</p>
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
            <p class="font-bold text-[#00143A] text-sm">دسته‌بندی‌ای پیدا نشد!</p>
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
    let categories = document.getElementById('categories')
    let few_category = document.getElementById('few_category')
    console.log(categories.children.length)
    few_category.innerText = categories.children.length - 1
</script>

@endsection