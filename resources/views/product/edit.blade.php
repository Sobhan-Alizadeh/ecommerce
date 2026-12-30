@extends('admin.panel')
@section('panel')
@section('title' , 'ویرایش محصولات')

<div class="px-8 py-2 bg-red-500 fixed top-10 left-1/2 -translate-x-1/2  z-20  justify-center items-center transition_speed  -translate-y-20 exist_product">{{session ('message_exist_product')}}</div>
<div class="px-8 py-2 bg-green-500 fixed top-10 left-1/2 -translate-x-1/2  z-20  justify-center items-center transition_speed  -translate-y-20 insert_product">{{session ('message_insert_product')}}</div>

<div class="w-full min-h-screen bg-slate-50 p-4 md:p-8" dir="rtl">
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>

                <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                    <span>مدیریت محصولات</span>
                    <svg class="w-3 h-3 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m9 18 6-6-6-6"></path>
                    </svg>
                    <span class="text-[#142033] font-semibold">ویرایش اطلاعات محصول</span>
                </div>


                <h1 class="md:text-2xl text-lg font-extrabold text-slate-800">
                    ویرایش اطلاعات محصول
                </h1>

            </div>
            <a href="{{ url('product/list') }}" class="flex items-center gap-2 text-sm text-slate-500 hover:text-blue-600 transition">
                <span>بازگشت</span>
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M15 18l-6-6 6-6"></path>
                </svg>
            </a>
        </div>
        <form action="{{ url('product/update') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
            @csrf
            <input type="hidden" name="id" autocomplete="off" value="{{ $product->id }}">
            <div class="px-5 md:px-8 py-5 border-b border-slate-100 flex items-center gap-3">
                <div class="size-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75A2.25 2.25 0 016 4.5h3l2.25 2.25H18A2.25 2.25 0 0120.25 9v8.25A2.25 2.25 0 0118 19.5H6a2.25 2.25 0 01-2.25-2.25V6.75z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 text-lg">
                        مشخصات محصول
                    </h2>

                </div>
            </div>
            <div class="p-5 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6">
                    <div class="flex flex-col gap-2">
                        <label for="name" class="text-sm font-semibold text-slate-700">
                            نام محصول
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" required placeholder="مثلا گوشی شیائومی 11 T Pro" value="{{ $product->name }}" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="description" class="text-sm font-semibold text-slate-700">
                            توضیحات محصول
                            <!-- <span class="text-red-500">*</span> -->
                        </label>
                        <input type="text" name="description" id="description" placeholder="مدل، رنگ، کشور ساخت و ..." value="{{ $product->description }}" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 placeholder:text-right outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="price" class="text-sm font-semibold text-slate-700">
                            قیمت (تومان)
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="price" id="price" required dir="ltr" placeholder="به تومان و فقط ارقام" value="{{ $product->price }}" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 placeholder:text-right text-left outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="discount" class="text-sm font-semibold text-slate-700">
                            تخفیف (درصد)
                            <!-- <span class="text-red-500">*</span> -->
                        </label>
                        <input type="number" name="discount" id="discount" dir="ltr" placeholder="فقط رقم وارد شود (برای مثال 30)" value="{{ $product->discount }}" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 placeholder:text-right text-left outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="stock" class="text-sm font-semibold text-slate-700">
                            تعداد موجود
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="stock" id="stock" required dir="ltr" placeholder="تعداد محصول موجود در انبار" value="{{ $product->stock }}" minlength="8" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 placeholder:text-right text-left outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="category_id" class="text-sm font-semibold text-slate-700">
                            دسته‌بندی
                            <!-- <span class="text-red-500">*</span> -->
                        </label>
                        @php
                        $selectedId = 0;
                        $selectedName = "بدون دسته‌بندی";
                        foreach($categories as $category) {
                        if($category->id == $product->category_id) {
                        $selectedId = $category->id;
                        $selectedName = $category->name;
                        }
                        }
                        @endphp
                        <select name="category_id" id="category_id" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 placeholder:text-right outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                            <option value="{{ $selectedId }}" selected>{{ $selectedName }}</option>
                            @foreach($categories as $category)
                            @if($category->id != $selectedId && $category->id != $product->category_id)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="main_image" class="text-sm font-semibold text-slate-700">
                            عکس اصلی محصول
                            <!-- <span class="text-red-500">*</span> -->
                        </label>
                        <div class="flex flex-col justify-center items-center gap-1 w-full p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 placeholder:text-right text-left outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 overflow-hidden">
                            <input type="file" name="main_image" id="main_image" accept="image/png, image/jpeg, image/webp" class="hidden">
                            <label for="main_image" class="flex items-center gap-1 font-medium cursor-pointer hover:underline hover:text-blue-500">
                                <span>انتخاب فایل</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="size-5.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z" />
                                </svg>
                            </label>
                            @if($product->main_image)
                            <span id="main_image_name" class="w-full text-center text-slate-400">{{ $product->main_image }}</span>
                            @else
                            <span id="main_image_name" class="w-full text-center text-slate-400">هیچ فایلی انتخاب نشده</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="image_gallery" class="text-sm font-semibold text-slate-700">
                            گالری تصاویر محصول
                            <!-- <span class="text-red-500">*</span> -->
                        </label>
                        <div class="flex flex-col justify-center items-center gap-1 w-full p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 placeholder:text-right text-left outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 overflow-hidden">
                            <input type="file" name="image_gallery[]" id="image_gallery" multiple accept="image/png, image/jpeg, image/webp" class="hidden">
                            <label for="image_gallery" class="flex items-center gap-1 font-medium cursor-pointer hover:underline hover:text-blue-500">
                                <span>انتخاب فایل ها</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" class="size-5.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z" />
                                </svg>
                            </label>
                            <span id="image_gallery_name" class="w-full text-center text-slate-400">هیچ فایلی انتخاب نشده</span>
                        </div>
                    </div>
                    <div class="flex justify-center items-center gap-2">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" @checked($product->isActive) name="isActive" value="1" class="sr-only peer">
                            <div dir="ltr" class="relative w-9 h-5 bg-slate-300 ring-1 ring-slate-400/50 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-buffer after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                            <span class="select-none ms-3 text- font-medium text-heading">نمایش در صفحه اصلی</span>
                        </label>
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
    let exist_product = document.querySelector('.exist_product')
    @if (session('message_exist_product'))
        setTimeout(() => {
            exist_product.classList.remove('-translate-y-20')
            move_img('sign_up')
        }, 300);
        setTimeout(() => {
            exist_product.classList.add('-translate-y-20')
        }, 3000);
    @endif

    //--------file selected name change--------
    document.querySelector('#main_image').addEventListener('change', function() {
        if(this.files[0]) {
            document.querySelector('#main_image_name').textContent = this.files[0].name
        } else {
            document.querySelector('#main_image_name').textContent = 'هیچ فایلی انتخاب نشده'
        }
    })
    document.querySelector('#image_gallery').addEventListener('change', function() {
        if(this.files.length == 1) {
            document.querySelector('#image_gallery_name').textContent = this.files[0].name
        } else if(this.files.length > 1) {
            document.querySelector('#image_gallery_name').textContent = 'چند فایل باهم انتخاب شده‌اند'
        } else {
            document.querySelector('#image_gallery_name').textContent = 'هیچ فایلی انتخاب نشده'
        }
    })
</script>




@endsection