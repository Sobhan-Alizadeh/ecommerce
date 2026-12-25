@include('header')
<title>قالب فروشگاهی مهرنوش</title>
<!-- <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}" type="image/png"> -->
</head>

<body class="text-gray-800 font-[Yekan_Bakh_FaNum]">
    @include('menu')
    <!-- SLIDESHOW BANNERS -->
    <div class="flex items-start w-full h-full gap-5 my-8 overflow-hidden max-lg:flex-col">
        <!-- right slideshow -->
        <div class="relative w-full aspect-[25/12] overflow-hidden lg:w-78/100 rounded-tr-3xl rounded-bl-3xl max-sm:rounded-br-3xl">
            <!-- '<-' & '->' buttons -->
            <div class="absolute left-0 flex items-center justify-center w-32 gap-2 bg-white h-15 rounded-br-3xl z-1">
                <button class="p-1.5 border border-gray-200 bg-white rounded-full cursor-pointer hover:text-[#E9255A] hover:border-[#E9255A] transition-color duration-300 ease-in-out" id="next1">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
                <button class="p-1.5 border border-gray-200 bg-white rounded-full cursor-pointer hover:text-[#E9255A] hover:border-[#E9255A] transition-color duration-300 ease-in-out" id="prev1">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute top-0 rotate-180 size-5 -right-5">
                    <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute left-0 rotate-180 size-5 top-15">
                    <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                </svg>
            </div>
            <!-- images -->
            <div class="flex w-full h-full transition-transform ease-in-out duration-400" id="slider1">
                <a href="" class="flex items-center justify-center w-full h-full overflow-hidden shrink-0">
                    <img class="w-full h-full object-cover aspect-[49/22]" src="{{ asset('img/banner1.jpg') }}" alt="honor-phone-banner">
                </a>

                <a href="" class="flex items-center justify-center w-full h-full overflow-hidden shrink-0">
                    <img class="w-full h-full object-cover aspect-[49/22]" src="{{ asset('img/banner2.jpg') }}" alt="honor-phone-banner">
                </a>

                <a href="" class="flex items-center justify-center w-full h-full overflow-hidden shrink-0">
                    <img class="w-full h-full object-cover aspect-[49/22]" src="{{ asset('img/banner3.jpg') }}" alt="honor-phone-banner">
                </a>
            </div>

            <!-- slider indicators -->
            <div class="absolute bottom-0 right-0 items-center justify-center hidden gap-2 bg-white sm:flex w-35 h-17 rounded-tl-2xl">
                <button class="w-5 h-[0.3rem] cursor-pointer bg-[#E1E7f0] rounded-2xl"></button>
                <button class="w-5 h-[0.3rem] cursor-pointer bg-[#E1E7f0] rounded-2xl"></button>
                <button class="w-5 h-[0.3rem] cursor-pointer bg-[#E1E7f0] rounded-2xl"></button>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute right-0 size-5 -top-5">
                    <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute bottom-0 size-5 -left-5">
                    <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                </svg>
            </div>
        </div>

        <!-- left slideshow -->
        <div class="w-full h-full lg:aspect-[1/1.7] lg:w-22/100 relative max-md:flex hidden lg:flex items-center overflow-hidden bg-[#FFEDF2] rounded-3xl">
            <!-- '<-' & '->' buttons -->
            <div class="absolute right-0 flex flex-col items-center justify-center gap-2 bg-white w-15 h-22 top-12 z-1 rounded-l-2xl">
                <button class="p-1.5 border border-gray-200 bg-white rounded-full cursor-pointer hover:text-[#E9255A] hover:border-[#E9255A] transition-color duration-300 ease-in-out" id="next2">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
                <button class="p-1.5 border border-gray-200 bg-white rounded-full cursor-pointer hover:text-[#E9255A] hover:border-[#E9255A] transition-color duration-300 ease-in-out" id="prev2">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute right-0 size-5 -top-5">
                    <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute right-0 -rotate-90 size-5 -bottom-5">
                    <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                </svg>
            </div>
            <!-- content -->
            <div class="flex w-full h-full transition-transform duration-500 ease-in-out" id="slider2">

                <div class="relative flex flex-col items-center h-full min-w-full">
                    <!-- top content-->
                    <div class="absolute flex items-center justify-end w-full left-8 top-8">
                        <p class="bg-white px-2.5 py-1 rounded-full text-sm font-[900]">
                            <span class="text-[#E9255A]">50 %</span>
                            تخفیف
                        </p>
                    </div>
                    <div class="flex flex-col items-center pt-8">
                        <div class="flex items-center justify-center object-cover">
                            <a href="" class="w-45 h-50">
                                <img class="w-full" src="{{ asset('img/re1.png') }}" alt="hp-mobile-image">
                            </a>
                        </div>
                        <h3 class="px-8 font-bold text-center whitespace-pre-wrap">لپ‌تاپ 13.5 اینچی hp مدل thinkbook z15 8gb</h3>
                    </div>
                    <!-- bottom content -->
                    <div class="">
                        <div class="flex items-center justify-center mt-5 mb-3">
                            <div class="size-4 bg-[#E9255A] rounded-full"></div>
                            <div class="w-full overflow-hidden sm:w-80 lg:w-45">
                                <p class="text-[#E9255A] text-[7px]">------------------------------------------------------------------------------</p>
                            </div>
                            <div class="size-4 bg-[#E9255A] rounded-full"></div>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="flex justify-center items-center px-2.5 pt-0.5 bg-[#E9255A] rounded-full text-2xl text-white font-[900]">200,000</p>
                            <p class="text-[#E9255A] font-bold">تومان</p>
                        </div>
                    </div>
                </div>

                <div class="relative flex flex-col items-center h-full min-w-full">
                    <!-- top content-->
                    <div class="absolute flex items-center justify-end w-full left-8 top-8">
                        <p class="bg-white px-2.5 py-1 rounded-full text-sm font-[900]">
                            <span class="text-[#E9255A]">98 %</span>
                            تخفیف
                        </p>
                    </div>
                    <div class="flex flex-col items-center pt-8">
                        <div class="flex items-center justify-center object-cover">
                            <a href="" class="w-45 h-50">
                                <img class="w-full" src="{{ asset('img/re2.png') }}" alt="hp-laptop-image">
                            </a>
                        </div>
                        <h3 class="px-8 font-bold text-center whitespace-pre-wrap">گوشی موبایل اپل مدل iphone 11 ZPA تک سیم</h3>
                    </div>
                    <!-- bottom content -->
                    <div class="">
                        <div class="flex items-center justify-center mt-5 mb-3">
                            <div class="size-4 bg-[#E9255A] rounded-full"></div>
                            <div class="w-full overflow-hidden sm:w-80 lg:w-45">
                                <p class="text-[#E9255A] text-[7px]">------------------------------------------------------------------------------</p>
                            </div>
                            <div class="size-4 bg-[#E9255A] rounded-full"></div>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="flex justify-center items-center px-2.5 pt-0.5 bg-[#E9255A] rounded-full text-2xl text-white font-[900]">400</p>
                            <p class="text-[#E9255A] font-bold">هزار تومان</p>
                        </div>
                    </div>
                </div>

                <div class="relative flex flex-col items-center h-full min-w-full">
                    <!-- top content-->
                    <div class="absolute flex items-center justify-end w-full left-8 top-8">
                        <p class="bg-white px-2.5 py-1 rounded-full text-sm font-[900]">
                            <span class="text-[#E9255A]">27 %</span>
                            تخفیف
                        </p>
                    </div>
                    <div class="flex flex-col items-center pt-8">
                        <div class="flex items-center justify-center object-cover">
                            <a href="" class="w-45 h-50">
                                <img class="w-full" src="{{ asset('img/re3.png') }}" alt="hp-laptop-image">
                            </a>
                        </div>
                        <h3 class="px-8 font-bold text-center whitespace-pre-wrap">گوشی موبایل سامسونگ مدل Galaxy S23 FE دو</h3>
                    </div>
                    <!-- bottom content -->
                    <div class="">
                        <div class="flex items-center justify-center mt-5 mb-3">
                            <div class="size-4 bg-[#E9255A] rounded-full"></div>
                            <div class="w-full overflow-hidden sm:w-80 lg:w-45">
                                <p class="text-[#E9255A] text-[7px]">------------------------------------------------------------------------------</p>
                            </div>
                            <div class="size-4 bg-[#E9255A] rounded-full"></div>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="flex justify-center items-center px-2.5 pt-0.5 bg-[#E9255A] rounded-full text-2xl text-white font-[900]">200</p>
                            <p class="text-[#E9255A] font-bold">میلیون تومان</p>
                        </div>
                    </div>
                </div>

                <div class="relative flex flex-col items-center h-full min-w-full">
                    <!-- top content-->
                    <div class="absolute flex items-center justify-end w-full left-8 top-8">
                        <p class="bg-white px-2.5 py-1 rounded-full text-sm font-[900]">
                            <span class="text-[#E9255A]">95 %</span>
                            تخفیف
                        </p>
                    </div>
                    <div class="flex flex-col items-center pt-8">
                        <div class="flex items-center justify-center object-cover">
                            <a href="" class="w-45 h-50">
                                <img class="w-full" src="{{ asset('img/re4.png') }}" alt="hp-laptop-image">
                            </a>
                        </div>
                        <h3 class="px-8 font-bold text-center whitespace-pre-wrap">لپ تاپ 13.3 اینچی اپل مدل MacBook Air MGN63</h3>
                    </div>
                    <!-- bottom content -->
                    <div class="">
                        <div class="flex items-center justify-center mt-5 mb-3">
                            <div class="size-4 bg-[#E9255A] rounded-full"></div>
                            <div class="w-full overflow-hidden sm:w-80 lg:w-45">
                                <p class="text-[#E9255A] text-[7px]">------------------------------------------------------------------------------</p>
                            </div>
                            <div class="size-4 bg-[#E9255A] rounded-full"></div>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="flex justify-center items-center px-2.5 pt-0.5 bg-[#E9255A] rounded-full text-2xl text-white font-[900]">150</p>
                            <p class="text-[#E9255A] font-bold">میلیون تومان</p>
                        </div>
                    </div>
                </div>

            </div>
            <!-- slider indicators -->
            <div class="absolute bottom-0 left-0 items-center justify-center hidden w-32 gap-2 bg-white sm:flex h-15 rounded-tr-2xl">
                <button class="w-3 h-[0.3rem] cursor-pointer bg-[#E1E7f0] rounded-2xl"></button>
                <button class="w-3 h-[0.3rem] cursor-pointer bg-[#E1E7f0] rounded-2xl"></button>
                <button class="w-3 h-[0.3rem] cursor-pointer bg-[#E1E7f0] rounded-2xl"></button>
                <button class="w-3 h-[0.3rem] cursor-pointer bg-[#E1E7f0] rounded-2xl"></button>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute left-0 rotate-90 size-5 -top-5">
                    <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute bottom-0 rotate-90 size-5 -right-5">
                    <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                </svg>
            </div>
        </div>
    </div>
    </section>
    <!-- BEST CATEGORIES SECTION -->
    <section class="mx-6 my-10">
        <!-- title of the section -->
        <div class="w-full mb-8">
            <div class="relative flex items-center">
                <div class="size-10 absolute right-3 -bottom-0.5 -z-1 bg-[#FFEDF2] rounded-full"></div>
                <svg class="size-12" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                </svg>
            </div>
            <h3 class="relative text-[22px]">
                برترین
                <span class="font-black text-[#E9255A]">دسته‌بندی</span>
                <div class="w-24 h-5 absolute right-15 bottom-1 -z-1 bg-[#FAD2DD] rounded-full -rotate-5"></div>
                های مهرنوش
            </h3>
        </div>
        <!-- best categories slideshow -->
        <div class="relative flex flex-col items-center">
            <!-- '<-' & '->' buttons -->
            <div class="absolute right-0 flex items-center justify-center w-32 gap-2 bg-white h-15 rounded-bl-3xl z-1">
                <button class="p-1.5 border border-gray-200 bg-white rounded-full cursor-pointer hover:text-[#E9255A] hover:border-[#E9255A] transition-color duration-300 ease-in-out" id="next3">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
                <button class="p-1.5 border border-gray-200 bg-white rounded-full cursor-pointer hover:text-[#E9255A] hover:border-[#E9255A] transition-color duration-300 ease-in-out" id="prev3">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                    </svg>
                </button>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute top-0 -rotate-90 size-5 -left-5">
                    <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute right-0 -rotate-90 size-5 -bottom-5">
                    <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                </svg>
            </div>
            <!-- off-center gray background  -->
            <div class="w-full h-38 -mb-20 bg-[#F2F6FC] rounded-3xl"></div>
            <!-- slider -->
            <div class="w-[calc(100%-50px)] mx-auto overflow-hidden mb-10 px-3">
                <div class="flex items-center w-full gap-8 py-5 transition-transform ease-in-out justify-evenly duration-400" id="slider3">
                    <a href="" class="w-[calc((100%-130px)/5)] h-55 relative flex flex-col justify-center items-center gap-6 shrink-0 bg-white shadow-lg shadow-gray-200/80 rounded-3xl overflow-hidden group">
                        <!-- top -->
                        <div class="flex items-center">
                            <div class="size-25 flex justify-center items-center bg-[#FDE2E9] rounded-full"></div>
                            <div class="flex items-center justify-center bg-white rounded-full shadow-md size-25 left-3 -mr-22 z-1">
                                <img class="p-2 rounded-full" src="{{ asset('img/d1.jpg') }}" alt="category-image">
                            </div>
                        </div>
                        <!-- bottom -->
                        <div class="flex flex-col items-center gap-1 transition-all duration-200 ease-out z-3 group-hover:text-white">
                            <p class="font-black">موبایل</p>
                            <p>
                                <span class="text-[#E9255A] font-black">120</span>
                                کالا
                            </p>
                        </div>
                        <div class="w-full h-55 absolute -bottom-55 bg-[url('{{ asset('img/db1.jpg') }}')] bg-cover bg-center group-hover:bottom-0 z-1 transition-all duration-500 ease-out">
                        </div>
                        <div class="absolute w-full transition-all duration-500 ease-out bg-center bg-cover h-55 -bottom-55 hover-linear-gradient group-hover:bottom-0 z-2">
                            <p class="m-4 text-center text-[15px] font-extrabold text-white">این توضیحات برای نمونه قرار داده شده است و می‌توانید آن را تغییر بدهید</p>
                        </div>
                    </a>
                    <a href="" class="w-[calc((100%-130px)/5)] h-55 relative flex flex-col justify-center items-center gap-6 shrink-0 bg-white shadow-lg shadow-gray-200/80 rounded-3xl overflow-hidden group">
                        <!-- top -->
                        <div class="flex items-center">
                            <div class="size-25 flex justify-center items-center bg-[#FDE2E9] rounded-full"></div>
                            <div class="flex items-center justify-center bg-white rounded-full shadow-md size-25 left-3 -mr-22 z-1">
                                <img class="p-2 rounded-full" src="{{ asset('img/re1.png') }}" alt="category-image">
                            </div>
                        </div>
                        <!-- bottom -->
                        <div class="flex flex-col items-center gap-1 transition-all duration-200 ease-out z-3 group-hover:text-white">
                            <p class="font-black">نوستالژی</p>
                            <p>
                                <span class="text-[#E9255A] font-black">9</span>
                                کالا
                            </p>
                        </div>
                        <div class="w-full h-55 absolute -bottom-55 bg-[url('{{ asset('img/db2.jpg') }}')] bg-cover bg-center group-hover:bottom-0 z-1 transition-all duration-500 ease-out">
                        </div>
                        <div class="absolute w-full transition-all duration-500 ease-out bg-center bg-cover h-55 -bottom-55 hover-linear-gradient group-hover:bottom-0 z-2">
                            <p class="m-4 text-center text-[15px] font-extrabold text-white">این توضیحات برای نمونه قرار داده شده است و می‌توانید آن را تغییر بدهید</p>
                        </div>
                    </a>
                    <a href="" class="w-[calc((100%-130px)/5)] h-55 relative flex flex-col justify-center items-center gap-6 shrink-0 bg-white shadow-lg shadow-gray-200/80 rounded-3xl overflow-hidden group">
                        <!-- top -->
                        <div class="flex items-center">
                            <div class="size-25 flex justify-center items-center bg-[#FDE2E9] rounded-full"></div>
                            <div class="flex items-center justify-center bg-white rounded-full shadow-md size-25 left-3 -mr-22 z-1">
                                <img class="p-2 rounded-full" src="{{ asset('img/a1.jpg') }}" alt="category-image">
                            </div>
                        </div>
                        <!-- bottom -->
                        <div class="flex flex-col items-center gap-1 transition-all duration-200 ease-out z-3 group-hover:text-white">
                            <p class="font-black">لپ‌تاپ</p>
                            <p>
                                <span class="text-[#E9255A] font-black">24</span>
                                کالا
                            </p>
                        </div>
                        <div class="w-full h-55 absolute -bottom-55 bg-[url('{{ asset('img/db3.jpg') }}')] bg-cover bg-center group-hover:bottom-0 z-1 transition-all duration-500 ease-out">
                        </div>
                        <div class="absolute w-full transition-all duration-500 ease-out bg-center bg-cover h-55 -bottom-55 hover-linear-gradient group-hover:bottom-0 z-2">
                            <p class="m-4 text-center text-[15px] font-extrabold text-white">این توضیحات برای نمونه قرار داده شده است و می‌توانید آن را تغییر بدهید</p>
                        </div>
                    </a>
                    <a href="" class="w-[calc((100%-130px)/5)] h-55 relative flex flex-col justify-center items-center gap-6 shrink-0 bg-white shadow-lg shadow-gray-200/80 rounded-3xl overflow-hidden group">
                        <!-- top -->
                        <div class="flex items-center">
                            <div class="size-25 flex justify-center items-center bg-[#FDE2E9] rounded-full"></div>
                            <div class="flex items-center justify-center bg-white rounded-full shadow-md size-25 left-3 -mr-22 z-1">
                                <img class="p-2 rounded-full" src="{{ asset('img/e1.jpg') }}" alt="category-image">
                            </div>
                        </div>
                        <!-- bottom -->
                        <div class="flex flex-col items-center gap-1 transition-all duration-200 ease-out z-3 group-hover:text-white">
                            <p class="font-black">کنسول بازی</p>
                            <p>
                                <span class="text-[#E9255A] font-black">54</span>
                                کالا
                            </p>
                        </div>
                        <div class="w-full h-55 absolute -bottom-55 bg-[url('{{ asset('img/db4.jpg') }}')] bg-cover bg-center group-hover:bottom-0 z-1 transition-all duration-500 ease-out">
                        </div>
                        <div class="absolute w-full transition-all duration-500 ease-out bg-center bg-cover h-55 -bottom-55 hover-linear-gradient group-hover:bottom-0 z-2">
                            <p class="m-4 text-center text-[15px] font-extrabold text-white">این توضیحات برای نمونه قرار داده شده است و می‌توانید آن را تغییر بدهید</p>
                        </div>
                    </a>
                    <a href="" class="w-[calc((100%-130px)/5)] h-55 relative flex flex-col justify-center items-center gap-6 shrink-0 bg-white shadow-lg shadow-gray-200/80 rounded-3xl overflow-hidden group">
                        <!-- top -->
                        <div class="flex items-center">
                            <div class="size-25 flex justify-center items-center bg-[#FDE2E9] rounded-full"></div>
                            <div class="flex items-center justify-center bg-white rounded-full shadow-md size-25 left-3 -mr-22 z-1">
                                <img class="p-2 rounded-full" src="{{ asset('img/c1.jpg') }}" alt="category-image">
                            </div>
                        </div>
                        <!-- bottom -->
                        <div class="flex flex-col items-center gap-1 transition-all duration-200 ease-out z-3 group-hover:text-white">
                            <p class="font-black">اسپیکر</p>
                            <p>
                                <span class="text-[#E9255A] font-black">5</span>
                                کالا
                            </p>
                        </div>
                        <div class="w-full h-55 absolute -bottom-55 bg-[url('{{ asset('img/db4.jpg') }}')] bg-cover bg-center group-hover:bottom-0 z-1 transition-all duration-500 ease-out">
                        </div>
                        <div class="absolute w-full transition-all duration-500 ease-out bg-center bg-cover h-55 -bottom-55 hover-linear-gradient group-hover:bottom-0 z-2">
                            <p class="m-4 text-center text-[15px] font-extrabold text-white">این توضیحات برای نمونه قرار داده شده است و می‌توانید آن را تغییر بدهید</p>
                        </div>
                    </a>
                    <a href="" class="w-[calc((100%-130px)/5)] h-55 relative flex flex-col justify-center items-center gap-6 shrink-0 bg-white shadow-lg shadow-gray-200/80 rounded-3xl overflow-hidden group">
                        <!-- top -->
                        <div class="flex items-center">
                            <div class="size-25 flex justify-center items-center bg-[#FDE2E9] rounded-full"></div>
                            <div class="flex items-center justify-center bg-white rounded-full shadow-md size-25 left-3 -mr-22 z-1">
                                <img class="p-2 rounded-full" src="{{ asset('img/b1.jpg') }}" alt="category-image">
                            </div>
                        </div>
                        <!-- bottom -->
                        <div class="flex flex-col items-center gap-1 transition-all duration-200 ease-out z-3 group-hover:text-white">
                            <p class="font-black">ساعت هوشمند</p>
                            <p>
                                <span class="text-[#E9255A] font-black">10</span>
                                کالا
                            </p>
                        </div>
                        <div class="w-full h-55 absolute -bottom-55 bg-[url('{{ asset('img/db1.jpg') }}')] bg-cover bg-center group-hover:bottom-0 z-1 transition-all duration-400 ease-out">
                        </div>
                        <div class="absolute w-full transition-all ease-out bg-center bg-cover h-55 -bottom-55 hover-linear-gradient group-hover:bottom-0 z-2 duration-400">
                            <p class="m-4 text-center text-[15px] font-extrabold text-white">این توضیحات برای نمونه قرار داده شده است و می‌توانید آن را تغییر بدهید</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- LAPTOP & PC / PHONE & TABLET -->
    <section class="mx-6 my-10">
        <!-- title -->
        <div class="flex flex-col items-start w-full mb-10">
            <div class="w-full h-1 bg-[#EDF2F9] mt-2 -mb-5.5"></div>
            <div class="flex items-center gap-5 px-5 mr-6 text-[15px] font-bold bg-white">
                <div class="px-5 py-2 bg-[#E9255A] text-white rounded-full cursor-pointer" onclick="openCategory1(this)" id="laptop-btn">لپ‌تاپ و کامپیوتر</div>
                <div class="px-5 py-2 rounded-full cursor-pointer" onclick="openCategory2(this)" id="mobile-btn">موبایل و تبلت</div>
            </div>
        </div>
        <!-- laptop content -->
        <div class="flex items-center w-full gap-4 mt-5 justify-evenly" id="laptop-content">
            <div class="w-[calc((100%-80px)/5)] flex flex-col">
                <!-- product card -->
                <a href="product/single" class="relative flex flex-col items-center justify-center w-full overflow-hidden shadow-[0px_0px_10px_3px] shadow-gray-100 h-90 shrink-0 rounded-3xl">
                    <!-- top -->
                    <div class="flex flex-col items-center justify-center w-full px-5 pt-5">
                        <div class="flex items-center justify-center size-45 z-1">
                            <img class="w-full" src="{{ asset('img/laptop-600x600.jpg') }}" alt="category-image">
                        </div>
                        <p class="h-10 overflow-hidden text-sm font-bold text-center whitespace-pre-wrap">لپ‌تاپ 15.6 اینچی لنوو مدل LPDDR5 256GB SSD</p>
                    </div>
                    <!-- bottom -->
                    <div class="flex flex-col items-center justify-center w-full p-2 h-40/100">
                        <p class="bg-[#E9255A] z-1 -mb-2.5 mt-5 px-2 rounded-full text-white font-black">تومان</p>
                        <div class="w-full h-25 flex flex-col justify-center items-center rounded-4xl shadow-[0px_-2px_0px_0px] shadow-[#EDF2F9]">
                            <del class="text-gray-400 ">10,000,000</del>
                            <p class="font-black">3,000,000</p>
                        </div>
                    </div>
                </a>
                <!-- product buttons -->
                <div class="flex items-center justify-between my-5">
                    <button class="flex items-center justify-between gap-1 p-2.5 text-[15px] text-[#E9255A] font-bold border rounded-2xl cursor-pointer hover:bg-[#E9255A] hover:text-white transition-all duration-300 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <p>افزودن</p>
                    </button>
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-bold">65%</p>
                        <button class="flex relative justify-center items-center p-3.5 bg-[#EDF2F9] text-[#3B5573] rounded-2xl cursor-pointer hover:bg-[#6589bb] hover:text-white transition-all duration-200 ease-out group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <!-- tool tip -->
                            <p class="w-30 absolute -top-11 left-0 opacity-0 p-2 bg-[#6589bb] text-white text-sm rounded-full group-hover:opacity-100 transition-all duration-200 ease-out">مشاهده سریع</p>
                        </button>
                    </div>
                </div>
            </div>

            <div class="w-[calc((100%-80px)/5)] flex flex-col">
                <!-- product card -->
                <a href="product/single" class="relative flex flex-col items-center justify-center w-full overflow-hidden shadow-[0px_0px_10px_3px] shadow-gray-100 h-90 shrink-0 rounded-3xl">
                    <!-- top -->
                    <div class="flex flex-col items-center justify-center w-full px-5 pt-5">
                        <div class="flex items-center justify-center size-45 z-1">
                            <img class="w-full" src="{{ asset('img/laptop2-600x600.jpg') }}" alt="category-image">
                        </div>
                        <p class="h-10 overflow-hidden text-sm font-bold text-center whitespace-pre-wrap">لپ تاپ 15.6 اینچی اچ‌ پی مدل 8GB 512SSD RTX2050</p>
                    </div>
                    <!-- bottom -->
                    <div class="flex flex-col items-center justify-center w-full p-2 h-40/100">
                        <p class="bg-[#E9255A] z-1 -mb-2.5 mt-5 px-2 rounded-full text-white font-black">تومان</p>
                        <div class="w-full h-25 flex flex-col justify-center items-center rounded-4xl shadow-[0px_-2px_0px_0px] shadow-[#EDF2F9]">
                            <del class="text-gray-400"></del>
                            <p class="font-black">6,000,000</p>
                        </div>
                    </div>
                </a>
                <!-- product buttons -->
                <div class="flex items-center justify-between my-5">
                    <button class="flex items-center justify-between gap-1 p-2.5 text-[15px] text-[#E9255A] font-bold border rounded-2xl cursor-pointer hover:bg-[#E9255A] hover:text-white transition-all duration-300 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <p>افزودن</p>
                    </button>
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-bold">70%</p>
                        <button class="flex relative justify-center items-center p-3.5 bg-[#EDF2F9] text-[#3B5573] rounded-2xl cursor-pointer hover:bg-[#6589bb] hover:text-white transition-all duration-200 ease-out group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <!-- tool tip -->
                            <p class="w-30 absolute -top-11 left-0 opacity-0 p-2 bg-[#6589bb] text-white text-sm rounded-full group-hover:opacity-100 transition-all duration-200 ease-out">مشاهده سریع</p>
                        </button>
                    </div>
                </div>
            </div>

            <div class="w-[calc((100%-80px)/5)] flex flex-col">
                <!-- product card -->
                <a href="product/single" class="relative flex flex-col items-center justify-center w-full overflow-hidden shadow-[0px_0px_10px_3px] shadow-gray-100 h-90 shrink-0 rounded-3xl">
                    <!-- top -->
                    <div class="flex flex-col items-center justify-center w-full px-5 pt-5">
                        <div class="flex items-center justify-center size-45 z-1">
                            <img class="w-full" src="{{ asset('img/laptop3-600x600.jpg') }}" alt="category-image">
                        </div>
                        <p class="h-10 overflow-hidden text-sm font-bold text-center whitespace-pre-wrap">لپ تاپ 13.3 اینچی اپل مدل MacBook Air MGN63 2020 ZPA</p>
                    </div>
                    <!-- bottom -->
                    <div class="flex flex-col items-center justify-center w-full p-2 h-40/100">
                        <p class="bg-[#E9255A] z-1 -mb-2.5 mt-5 px-2 rounded-full text-white font-black">تومان</p>
                        <div class="w-full h-25 flex flex-col justify-center items-center rounded-4xl shadow-[0px_-2px_0px_0px] shadow-[#EDF2F9]">
                            <del class="text-gray-400 ">40,000,000</del>
                            <p class="font-black">2,000,000</p>
                        </div>
                    </div>
                </a>
                <!-- product buttons -->
                <div class="flex items-center justify-between my-5">
                    <button class="flex items-center justify-between gap-1 p-2.5 text-[15px] text-[#E9255A] font-bold border rounded-2xl cursor-pointer hover:bg-[#E9255A] hover:text-white transition-all duration-300 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <p>افزودن</p>
                    </button>
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-bold">95%</p>
                        <button class="flex relative justify-center items-center p-3.5 bg-[#EDF2F9] text-[#3B5573] rounded-2xl cursor-pointer hover:bg-[#6589bb] hover:text-white transition-all duration-200 ease-out group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <!-- tool tip -->
                            <p class="w-30 absolute -top-11 left-0 opacity-0 p-2 bg-[#6589bb] text-white text-sm rounded-full group-hover:opacity-100 transition-all duration-200 ease-out">مشاهده سریع</p>
                        </button>
                    </div>
                </div>
            </div>

            <div class="w-[calc((100%-80px)/5)] flex flex-col">
                <!-- product card -->
                <a href="product/single" class="relative flex flex-col items-center justify-center w-full overflow-hidden shadow-[0px_0px_10px_3px] shadow-gray-100 h-90 shrink-0 rounded-3xl">
                    <!-- top -->
                    <div class="flex flex-col items-center justify-center w-full px-5 pt-5">
                        <div class="flex items-center justify-center size-45 z-1">
                            <img class="w-full" src="{{ asset('img/laptop4-600x600.jpg') }}" alt="category-image">
                        </div>
                        <p class="h-10 overflow-hidden text-sm font-bold text-center whitespace-pre-wrap">لپ تاپ 15.6 اینچی لنوو مدل DDR4-512GB SSD-MX550-IPS</p>
                    </div>
                    <!-- bottom -->
                    <div class="flex flex-col items-center justify-center w-full p-2 h-40/100">
                        <p class="bg-[#E9255A] z-1 -mb-2.5 mt-5 px-2 rounded-full text-white font-black">تومان</p>
                        <div class="w-full h-25 flex flex-col justify-center items-center rounded-4xl shadow-[0px_-2px_0px_0px] shadow-[#EDF2F9]">
                            <del class="text-gray-400 ">4,000,000</del>
                            <p class="font-black">200,000</p>
                        </div>
                    </div>
                </a>
                <!-- product buttons -->
                <div class="flex items-center justify-between my-5">
                    <button class="flex items-center justify-between gap-1 p-2.5 text-[15px] text-[#E9255A] font-bold border rounded-2xl cursor-pointer hover:bg-[#E9255A] hover:text-white transition-all duration-300 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <p>افزودن</p>
                    </button>
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-bold">92%</p>
                        <button class="flex relative justify-center items-center p-3.5 bg-[#EDF2F9] text-[#3B5573] rounded-2xl cursor-pointer hover:bg-[#6589bb] hover:text-white transition-all duration-200 ease-out group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <!-- tool tip -->
                            <p class="w-30 absolute -top-11 left-0 opacity-0 p-2 bg-[#6589bb] text-white text-sm rounded-full group-hover:opacity-100 transition-all duration-200 ease-out">مشاهده سریع</p>
                        </button>
                    </div>
                </div>
            </div>

            <div class="w-[calc((100%-80px)/5)] flex flex-col">
                <!-- product card -->
                <a href="product/single" class="relative flex flex-col items-center justify-center w-full overflow-hidden shadow-[0px_0px_10px_3px] shadow-gray-100 h-90 shrink-0 rounded-3xl">
                    <!-- top -->
                    <div class="flex flex-col items-center justify-center w-full px-5 pt-5">
                        <div class="flex items-center justify-center size-45 z-1">
                            <img class="w-full" src="{{ asset('img/laptop5-600x600.jpg') }}" alt="category-image">
                        </div>
                        <p class="h-10 overflow-hidden text-sm font-bold text-center whitespace-pre-wrap">لپ تاپ 15.6 اینچی ایسوس مدل T512SSD RTX3050Ti کاستوم شده</p>
                    </div>
                    <!-- bottom -->
                    <div class="flex flex-col items-center justify-center w-full p-2 h-40/100">
                        <p class="bg-[#E9255A] z-1 -mb-2.5 mt-5 px-2 rounded-full text-white font-black">تومان</p>
                        <div class="w-full h-25 flex flex-col justify-center items-center rounded-4xl shadow-[0px_-2px_0px_0px] shadow-[#EDF2F9]">
                            <del class="text-gray-400 ">1,200,000</del>
                            <p class="font-black">100,000</p>
                        </div>
                    </div>
                </a>
                <!-- product buttons -->
                <div class="flex items-center justify-between my-5">
                    <button class="flex items-center justify-between gap-1 p-2.5 text-[15px] text-[#E9255A] font-bold border rounded-2xl cursor-pointer hover:bg-[#E9255A] hover:text-white transition-all duration-300 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <p>افزودن</p>
                    </button>
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-bold">95%</p>
                        <button class="flex relative justify-center items-center p-3.5 bg-[#EDF2F9] text-[#3B5573] rounded-2xl cursor-pointer hover:bg-[#6589bb] hover:text-white transition-all duration-200 ease-out group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <!-- tool tip -->
                            <p class="w-30 absolute -top-11 left-0 opacity-0 p-2 bg-[#6589bb] text-white text-sm rounded-full group-hover:opacity-100 transition-all duration-200 ease-out">مشاهده سریع</p>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- mobile content --> <!-- hidden at start -->
        <div class="items-center hidden w-full gap-4 mt-5 justify-evenly" id="mobile-content">
            <div class="w-[calc((100%-80px)/5)] flex flex-col">
                <!-- product card -->
                <a href="product/single" class="relative flex flex-col items-center justify-center w-full overflow-hidden shadow-[0px_0px_10px_3px] shadow-gray-100 h-90 shrink-0 rounded-3xl">
                    <!-- top -->
                    <div class="flex flex-col items-center justify-center w-full px-5 pt-5">
                        <div class="flex items-center justify-center size-45 z-1">
                            <img class="w-full" src="{{ asset('img/mobile-600x600.jpg') }}" alt="category-image">
                        </div>
                        <p class="h-10 overflow-hidden text-sm font-bold text-center whitespace-pre-wrap">گوشی موبایل اپل مدل iPhone 15 CH دو سیم‌ کارت ظرفیت 500</p>
                    </div>
                    <!-- bottom -->
                    <div class="flex flex-col items-center justify-center w-full p-2 h-40/100">
                        <p class="bg-[#E9255A] z-1 -mb-2.5 mt-5 px-2 rounded-full text-white font-black">تومان</p>
                        <div class="w-full h-25 flex flex-col justify-center items-center rounded-4xl shadow-[0px_-2px_0px_0px] shadow-[#EDF2F9]">
                            <del class="text-gray-400 ">1,300,000</del>
                            <p class="font-black">500,000</p>
                        </div>
                    </div>
                </a>
                <!-- product buttons -->
                <div class="flex items-center justify-between my-5">
                    <button class="flex items-center justify-between gap-1 p-2.5 text-[15px] text-[#E9255A] font-bold border rounded-2xl cursor-pointer hover:bg-[#E9255A] hover:text-white transition-all duration-300 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <p>افزودن</p>
                    </button>
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-bold">62%</p>
                        <button class="flex relative justify-center items-center p-3.5 bg-[#EDF2F9] text-[#3B5573] rounded-2xl cursor-pointer hover:bg-[#6589bb] hover:text-white transition-all duration-200 ease-out group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <!-- tool tip -->
                            <p class="w-30 absolute -top-11 left-0 opacity-0 p-2 bg-[#6589bb] text-white text-sm rounded-full group-hover:opacity-100 transition-all duration-200 ease-out">مشاهده سریع</p>
                        </button>
                    </div>
                </div>
            </div>

            <div class="w-[calc((100%-80px)/5)] flex flex-col">
                <!-- product card -->
                <a href="product/single" class="relative flex flex-col items-center justify-center w-full overflow-hidden shadow-[0px_0px_10px_3px] shadow-gray-100 h-90 shrink-0 rounded-3xl">
                    <!-- top -->
                    <div class="flex flex-col items-center justify-center w-full px-5 pt-5">
                        <div class="flex items-center justify-center size-45 z-1">
                            <img class="w-full" src="{{ asset('img/mobile2-600x600.jpg') }}" alt="category-image">
                        </div>
                        <p class="h-10 overflow-hidden text-sm font-bold text-center whitespace-pre-wrap">گوشی موبایل شیائومی مدل Redmi Note 13 Pro 5G</p>
                    </div>
                    <!-- bottom -->
                    <div class="flex flex-col items-center justify-center w-full p-2 h-40/100">
                        <p class="bg-[#E9255A] z-1 -mb-2.5 mt-5 px-2 rounded-full text-white font-black">تومان</p>
                        <div class="w-full h-25 flex flex-col justify-center items-center rounded-4xl shadow-[0px_-2px_0px_0px] shadow-[#EDF2F9]">
                            <del class="text-gray-400 ">650,000</del>
                            <p class="font-black">40,000</p>
                        </div>
                    </div>
                </a>
                <!-- product buttons -->
                <div class="flex items-center justify-between my-5">
                    <button class="flex items-center justify-between gap-1 p-2.5 text-[15px] text-[#E9255A] font-bold border rounded-2xl cursor-pointer hover:bg-[#E9255A] hover:text-white transition-all duration-300 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <p>افزودن</p>
                    </button>
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-bold">94%</p>
                        <button class="flex relative justify-center items-center p-3.5 bg-[#EDF2F9] text-[#3B5573] rounded-2xl cursor-pointer hover:bg-[#6589bb] hover:text-white transition-all duration-200 ease-out group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <!-- tool tip -->
                            <p class="w-30 absolute -top-11 left-0 opacity-0 p-2 bg-[#6589bb] text-white text-sm rounded-full group-hover:opacity-100 transition-all duration-200 ease-out">مشاهده سریع</p>
                        </button>
                    </div>
                </div>
            </div>

            <div class="w-[calc((100%-80px)/5)] flex flex-col">
                <!-- product card -->
                <a href="product/single" class="relative flex flex-col items-center justify-center w-full overflow-hidden shadow-[0px_0px_10px_3px] shadow-gray-100 h-90 shrink-0 rounded-3xl">
                    <!-- top -->
                    <div class="flex flex-col items-center justify-center w-full px-5 pt-5">
                        <div class="flex items-center justify-center size-45 z-1">
                            <img class="w-full" src="{{ asset('img/mobile3-600x600.jpg') }}" alt="category-image">
                        </div>
                        <p class="h-10 overflow-hidden text-sm font-bold text-center whitespace-pre-wrap">گوشی موبایل سامسونگ مدل Galaxy S23 FE دو سیم کارت</p>
                    </div>
                    <!-- bottom -->
                    <div class="flex flex-col items-center justify-center w-full p-2 h-40/100">
                        <p class="bg-[#E9255A] z-1 -mb-2.5 mt-5 px-2 rounded-full text-white font-black">تومان</p>
                        <div class="w-full h-25 flex flex-col justify-center items-center rounded-4xl shadow-[0px_-2px_0px_0px] shadow-[#EDF2F9]">
                            <del class="text-gray-400 ">12,000,000</del>
                            <p class="font-black">6,000,000</p>
                        </div>
                    </div>
                </a>
                <!-- product buttons -->
                <div class="flex items-center justify-between my-5">
                    <button class="flex items-center justify-between gap-1 p-2.5 text-[15px] text-[#E9255A] font-bold border rounded-2xl cursor-pointer hover:bg-[#E9255A] hover:text-white transition-all duration-300 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <p>افزودن</p>
                    </button>
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-bold">40%</p>
                        <button class="flex relative justify-center items-center p-3.5 bg-[#EDF2F9] text-[#3B5573] rounded-2xl cursor-pointer hover:bg-[#6589bb] hover:text-white transition-all duration-200 ease-out group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <!-- tool tip -->
                            <p class="w-30 absolute -top-11 left-0 opacity-0 p-2 bg-[#6589bb] text-white text-sm rounded-full group-hover:opacity-100 transition-all duration-200 ease-out">مشاهده سریع</p>
                        </button>
                    </div>
                </div>
            </div>

            <div class="w-[calc((100%-80px)/5)] flex flex-col">
                <!-- product card -->
                <a href="product/single" class="relative flex flex-col items-center justify-center w-full overflow-hidden shadow-[0px_0px_10px_3px] shadow-gray-100 h-90 shrink-0 rounded-3xl">
                    <!-- top -->
                    <div class="flex flex-col items-center justify-center w-full px-5 pt-5">
                        <div class="flex items-center justify-center size-45 z-1">
                            <img class="w-full" src="{{ asset('img/mobile4-600x600.jpg') }}" alt="category-image">
                        </div>
                        <p class="h-10 overflow-hidden text-sm font-bold text-center whitespace-pre-wrap">گوشی موبایل سامسونگ مدل Galaxy A55 دو سیم کارت</p>
                    </div>
                    <!-- bottom -->
                    <div class="flex flex-col items-center justify-center w-full p-2 h-40/100">
                        <p class="bg-[#E9255A] z-1 -mb-2.5 mt-5 px-2 rounded-full text-white font-black">تومان</p>
                        <div class="w-full h-25 flex flex-col justify-center items-center rounded-4xl shadow-[0px_-2px_0px_0px] shadow-[#EDF2F9]">
                            <p class="font-black">550,000</p>
                        </div>
                    </div>
                </a>
                <!-- product buttons -->
                <div class="flex items-center justify-between my-5">
                    <button class="flex items-center justify-between gap-1 p-2.5 text-[15px] text-[#E9255A] font-bold border rounded-2xl cursor-pointer hover:bg-[#E9255A] hover:text-white transition-all duration-300 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <p>بیشتر</p>
                    </button>
                    <div class="flex items-center justify-between gap-3">
                        <button class="flex relative justify-center items-center p-3.5 bg-[#EDF2F9] text-[#3B5573] rounded-2xl cursor-pointer hover:bg-[#6589bb] hover:text-white transition-all duration-200 ease-out group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <!-- tool tip -->
                            <p class="w-30 absolute -top-11 left-0 opacity-0 p-2 bg-[#6589bb] text-white text-sm rounded-full group-hover:opacity-100 transition-all duration-200 ease-out">مشاهده سریع</p>
                        </button>
                    </div>
                </div>
            </div>

            <div class="w-[calc((100%-80px)/5)] flex flex-col">
                <!-- product card -->
                <a href="product/single" class="relative flex flex-col items-center justify-center w-full overflow-hidden shadow-[0px_0px_10px_3px] shadow-gray-100 h-90 shrink-0 rounded-3xl">
                    <!-- top -->
                    <div class="flex flex-col items-center justify-center w-full px-5 pt-5">
                        <div class="flex items-center justify-center size-45 z-1">
                            <img class="w-full" src="{{ asset('img/mobile5-600x600.jpg') }}" alt="category-image">
                        </div>
                        <p class="h-10 overflow-hidden text-sm font-bold text-center whitespace-pre-wrap">گوشی موبایل اپل مدل iPhone 11 ZPA تک سیم‌ کارت</p>
                    </div>
                    <!-- bottom -->
                    <div class="flex flex-col items-center justify-center w-full p-2 h-40/100">
                        <p class="bg-[#E9255A] z-1 -mb-2.5 mt-5 px-2 rounded-full text-white font-black">تومان</p>
                        <div class="w-full h-25 flex flex-col justify-center items-center rounded-4xl shadow-[0px_-2px_0px_0px] shadow-[#EDF2F9]">
                            <del class="text-gray-400 ">15,500,000</del>
                            <p class="font-black">11,000,000</p>
                        </div>
                    </div>
                </a>
                <!-- product buttons -->
                <div class="flex items-center justify-between my-5">
                    <button class="flex items-center justify-between gap-1 p-2.5 text-[15px] text-[#E9255A] font-bold border rounded-2xl cursor-pointer hover:bg-[#E9255A] hover:text-white transition-all duration-300 ease-in-out">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        <p>افزودن</p>
                    </button>
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-bold">28%</p>
                        <button class="flex relative justify-center items-center p-3.5 bg-[#EDF2F9] text-[#3B5573] rounded-2xl cursor-pointer hover:bg-[#6589bb] hover:text-white transition-all duration-200 ease-out group">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <!-- tool tip -->
                            <p class="w-30 absolute -top-11 left-0 opacity-0 p-2 bg-[#6589bb] text-white text-sm rounded-full group-hover:opacity-100 transition-all duration-200 ease-out">مشاهده سریع</p>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- BESTs BANNER SECTION -->
    <section class="mx-6 mb-10 mt-15">
        <div class="w-full my-8"> <!-- in case there is more than one banner -->
            <div class="relative flex items-center justify-center w-full h-full">
                <a href="" class="w-full min-h-60 rounded-3xl lg:aspect-[33/10] aspect-[24/5] overflow-hidden flex justify-center lg:items-start items-start group">
                    <!-- background image -->
                    <img class="w-full h-full object-cover max-md:object-[calc(100%_+_200px)_center] max-lg:object-[calc(100%_+_150px)_center] aspect-[24/5]" src="{{ asset('img/long-banner.jpg') }}" alt="used-phone-banner">
                    <!-- title of the section -->
                    <div class="absolute w-49/100 h-30/100 flex justify-center items-center top-0 right-0 bg-white max-sm:hidden md:rounded-bl-[26px] rounded-bl-3xl">
                        <h3 class="text-xl lg:text-3xl">برترین ها در مهرنوش</h3>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute top-0 -rotate-90 -left-8 size-8">
                            <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute right-0 -rotate-90 -bottom-8 size-8">
                            <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                        </svg>
                    </div>
                    <!-- bottom left button -->
                    <div class="absolute bottom-0 left-0 p-3 bg-white rounded-tr-4xl">
                        <button href="" class="flex justify-center items-center bg-[#E9255A] text-white size-12 rounded-full group-hover:bg-black cursor-pointer transition-all duration-200 ease-in">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-4 mr-[1px]">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute left-0 rotate-90 -top-5 size-5">
                            <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 30 30" class="absolute bottom-0 rotate-90 -right-5 size-5">
                            <path d="M0,30 H30 V0 C30,16 16,30 0,30 Z" fill="white"></path>
                        </svg>
                    </div>
                </a>
            </div>
        </div>
    </section>
    </div>
    </main>
    <footer>
    </footer>
    <script src="{{ asset('scripts/script.js') }}"></script>
    @include('footer')