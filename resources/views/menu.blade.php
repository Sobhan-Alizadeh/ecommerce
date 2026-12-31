<header>
    <!-- MENU -->
    <div class="w-full mx-auto max-w-7xl"> <!-- container for the content width -->
        <section class="w-full flex justify-between items-center gap-6 lg:bg-white bg-[#F2F6FC] lg:p-6 p-2">
            <!-- HEADER RIGHT -->
            <div class="flex items-center w-full gap-2">
                <!-- LOGO SECTION -->
                <a href="{{ url('/') }}" class="items-center justify-center hidden max-w-36 lg:flex shrink-0">
                    <img class="w-full" src="{{ asset('img/LOGO.png') }}" alt="logo-image">
                </a>
                <a href="{{ url('/') }}" class="flex w-16 lg:hidden max-w-20 shrink-0">
                    <img class="w-full" src="{{ asset('img/mobilelogo.png') }}" alt="logo-image">
                </a>
                <!-- MIDDLE SECTION -->
                <div class="flex items-center justify-center w-full h-full gap-5">
                    <div class="relative group">
                        <button class="w-50 h-15 lg:flex hidden justify-center items-center gap-2 px-4 rounded-3xl bg-[#E9255A] text-white cursor-pointer categories-hover-area">
                            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
                            </svg>
                            <p>دسته‌بندی ها</p>
                        </button>

                        <!-- category appear menu -->
                        <div class="w-dvw max-w-7xl absolute z-2 invisible top-15 -right-14/12 bg-[#F2F6FC] rounded-4xl shadow-2xl shadow-black/30 group-hover:visible categories-hover-area transition-all duration-200">
                            <!-- categories -->
                            <ul class="flex flex-col gap-6 p-10 w-30/100">
                                <li class="w-60 h-5 flex items-center p-7 gap-3 hover:bg-[#E9255A] hover:text-white hover:font-bold hover:shadow-xl hover:shadow-[#E9255A]/10 rounded-xl cursor-pointer transition-color duration-100 ease-in delay-75">
                                    <!-- home appliance svg -->
                                    <div class="flex items-center justify-center bg-white rounded-full size-8">
                                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="black">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12m-7.5-3v3m3-3v3m-10.125-3h17.25c.621 0 1.125-.504 1.125-1.125V4.875c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125Z" />
                                        </svg>
                                    </div>
                                    <span>لوازم خانگی</span>
                                </li>
                                <li class="w-60 h-5 flex items-center p-7 gap-3 hover:bg-[#E9255A] hover:text-white hover:font-bold hover:shadow-xl hover:shadow-[#E9255A]/10 rounded-xl cursor-pointer transition-color duration-100 ease-in delay-75">
                                    <!-- digital appliance svg -->
                                    <div class="flex items-center justify-center bg-white rounded-full size-8">
                                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="black">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
                                        </svg>
                                    </div>
                                    <span>لوازم دیجیتال</span>
                                </li>
                                <li class="w-60 h-5 flex items-center p-7 gap-3 hover:bg-[#E9255A] hover:text-white hover:font-bold hover:shadow-xl hover:shadow-[#E9255A]/10 rounded-xl cursor-pointer transition-color duration-100 ease-in delay-75">
                                    <!-- toy svg -->
                                    <div class="flex items-center justify-center bg-white rounded-full size-8">
                                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="black">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 0 1-2.448-2.448 14.9 14.9 0 0 1 .06-.312m-2.24 2.39a4.493 4.493 0 0 0-1.757 4.306 4.493 4.493 0 0 0 4.306-1.758M16.5 9a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
                                        </svg>
                                    </div>
                                    <span>اسباب بازی</span>
                                </li>
                                <li class="w-60 h-5 flex items-center p-7 gap-3 hover:bg-[#E9255A] hover:text-white hover:font-bold hover:shadow-xl hover:shadow-[#E9255A]/10 rounded-xl cursor-pointer transition-color duration-100 ease-in delay-75">
                                    <!-- clothing svg -->
                                    <div class="flex items-center justify-center bg-white rounded-full size-8">
                                        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="black">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                        </svg>
                                    </div>
                                    <span>لباس و پوشاک</span>
                                </li>
                            </ul>
                        </div>
                        <!-- background darkener -->
                        <div class="fixed left-0 right-0 invisible transition-all duration-200 z-3 w-dvw max-w-7xl h-dvh top-30 z-1 bg-black/90 bg-darkener"></div>
                    </div>

                    <form class="relative lg:w-60/100 w-full flex justify-between items-center lg:bg-[#F2F6FC] bg-white rounded-2xl max-lg:ml-3" action="POST">
                        <!-- middle: RIGHT CONTENT-->
                        <input class="w-full mr-5 outline-none search-input" type="text" name="search" placeholder="جستجو محصولات ...">
                        <!-- middle: LEFT CONTENT -->
                        <div class="flex items-center">
                            <a class="w-10 h-15 flex justify-center items-center cursor-pointer hover:text-[#E9255A] rounded-2xl group close-button-parent">
                                <div class="size-9 relative invisible flex justify-center items-center bg-white rounded-full cursor-pointer group-hover:bg-[#E9255A] group-hover:text-white transition-color duration-200 ease-in close-button">
                                    <!-- X circle svg -->
                                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    <!-- spinning circle svg -->
                                    <svg class="size-9 hidden absolute animate-spin text-[#E9255A] loading-circle" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="white" stroke-width="4"></circle>
                                        <path fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                            </a>
                            <!-- magnifying glass svg -->
                            <button class="w-13 h-15 flex justify-center items-center cursor-pointer hover:text-[#E9255A] rounded-2xl" type="submit">
                                <svg class="size-5.5 transition-color duration-100 ease-in " xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                            </button>
                        </div>
                        <!-- hidden search result section-->
                        <div class="absolute left-0 right-0 invisible w-full h-40 p-5 transition-all duration-200 ease-in bg-white shadow-2xl z-3 top-18 search-result rounded-2xl shadow-black/10">
                            <div class="h-full flex flex-col gap-5 p-5 bg-[#F2F6FC] rounded-3xl">
                                <h3 class="text-lg font-bold">جستجو های پر تکرار</h3>
                                <div class="flex items-center gap-3">
                                    <a href="/" class="px-3 py-2 bg-white rounded-3xl hover:bg-[#E9255A] hover:text-white transition-color duration-100 ease-in">موبایل</a>
                                    <a href="/" class="px-3 py-2 bg-white rounded-3xl hover:bg-[#E9255A] hover:text-white transition-color duration-100 ease-in">لپ‌تاپ</a>
                                    <a href="/" class="px-3 py-2 bg-white rounded-3xl hover:bg-[#E9255A] hover:text-white transition-color duration-100 ease-in">سامسونگ</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- HEADER LEFT -->
            <div class="items-center justify-center hidden gap-7 lg:flex">
                <!-- cart -->
                <button class="size-15 flex justify-center items-center shrink-0 bg-[#FDE2E9] rounded-full cursor-pointer" id="cart">
                    <div class="relative size-9 flex justify-center items-center bg-[#E9255A] rounded-full">
                        <div class="size-6 flex justify-center absolute left-9 bg-white rounded-full text-[#E9255A] shadow-md ml-1">
                            <p class="font-bold">0</p>
                        </div>
                        <!-- shopping cart svg -->
                        <svg class="text-white size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                    </div>
                </button>
                <!-- hidden cart menu -->
                <div class="fixed top-0 bottom-0 z-10 flex flex-col justify-between gap-5 p-5 transition-all duration-200 ease-in-out delay-200 bg-white -left-100 w-90 items-between shadow-2xl/40 h-dvh" id="cart-menu">
                    <!-- top content -->
                    <div class="relative flex flex-col items-center h-42 justify-between bg-[#F2F6FC] px-10 py-5 rounded-3xl">
                        <!-- close X button -->
                        <button class="absolute flex justify-center items-center -right-3 -top-3 bg-[#E9255A] rounded-full size-9 text-white shadow-[0px_5px_15px_0px] shadow-[#E9255A]/25 active:translate-y-0.5 active:shadow-none cursor-pointer transition" id="cart-x-button">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                        <div class="size-20 flex items-center justify-center bg-[#FFEDF2] text-[#E9255A] rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                        </div>
                        <p>هیچ محصولی در سبد خرید نیست</p>
                    </div>
                    <!-- bottom content -->
                    <a href="" class="flex items-center justify-between bg-[#FFEDF2] text-[#E9255A] px-4 py-3 rounded-[10px] cursor-pointer group">
                        <p>به فروشگاه بروید</p>
                        <button class="flex justify-center items-center bg-white size-8 rounded-full group-hover:bg-[#E9255A] group-hover:text-white cursor-pointer transition-all duration-100 ease-out">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-3.5 mr-[1px]">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </button>
                    </a>
                </div>
                <!-- login and user profile -->
                @if(Auth::check())
                    <div class="flex items-center justify-between gap-3 cursor-pointer" id="user-panel">
                        <div class="relative size-15 flex justify-center items-center shrink-0 bg-[#FDE2E9] text-[#E9255A] rounded-full">
                            <div class="absolute flex items-center justify-center bg-white rounded-full shadow-md left-3 size-15">
                                <img class="rounded-full size-11" src="{{ asset('img/user.jpg') }}" alt="user-profile-image">
                            </div>
                        </div>
                        <div class="flex flex-col">
                            <p class="text-[#E9255A] font-bold">{{ Auth::user()->name }}</p>
                            <p class="min-w-26">پنل کاربری</p>
                        </div>
                    </div>
                    <!-- hidden user panel -->
                    <div class="fixed top-0 bottom-0 z-10 flex flex-col justify-between gap-5 p-5 transition-all duration-200 ease-in-out delay-200 bg-white -left-100 w-90 items-between shadow-2xl/40 h-dvh" id="user-panel-menu">
                        <!-- top content -->
                        <div class="relative flex flex-col items-center h-full justify-center bg-[#F2F6FC] px-10 py-5 rounded-3xl">
                            <!-- close X button -->
                            <button class="absolute flex justify-center items-center -right-3 -top-3 bg-[#E9255A] rounded-full size-9 text-white shadow-[0px_5px_15px_0px] shadow-[#E9255A]/25 active:translate-y-0.5 active:shadow-none cursor-pointer transition" id="user-panel-x-button">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                            <p class="text-xl font-extrabold absolute top-5">پنل کاربری اینجاست!</p>
                            <a href="{{ url('user/profile') }}" class="p-2 bg-white rounded-[10px] shadow-lg shadow-blue-300/30 hover:font-bold active:bg-gray-100 active:shadow-none active:translate-y-0.5 transition">ورود به داشبورد حرفه‌ای</a>
                        </div>
                        <!-- bottom content -->
                        <form action="{{ url('user/logout') }}" method="POST" class="flex items-center justify-center">
                            @csrf
                            <button class="w-full flex items-center justify-between bg-[#FFEDF2] text-[#E9255A] px-4 py-3 rounded-[10px] cursor-pointer group">
                                <div type="submit" class="flex justify-center items-center bg-white size-8 rounded-full group-hover:bg-[#E9255A] group-hover:text-white cursor-pointer transition-all duration-100 ease-out">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="rotate-180 size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                                    </svg>
                                </div>
                                <p>خروج از حساب کاربری</p>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ url('user/login') }}" class="flex items-center justify-between gap-3">
                        <div class="relative size-15 flex justify-center items-center shrink-0 bg-[#FDE2E9] text-[#E9255A] rounded-full">
                            <div class="absolute flex items-center justify-center bg-white rounded-full shadow-md left-3 size-15">
                                <img class="rounded-full size-11" src="{{ asset('img/user.jpg') }}" alt="user-profile-image">
                            </div>
                        </div>
                        <div class="flex flex-col">
                            <p class="text-[#E9255A] font-bold">سلام</p>
                            <p class="min-w-26">ورود و عضویت</p>
                        </div>
                    </a>
                @endif
            </div>
        </section>
    </div>
    <!-- SEPARATOR LINE -->
    <div class="w-full h-1 bg-[#FAFAFA] mt-2"></div>
</header>

<main>
    <div class="w-full mx-auto max-w-7xl"> <!-- container for the content width -->
        <!-- HERO SECTION -->
        <section class="mx-6 my-5">
            <!-- RECOMENDED CATEGORIES NAV -->
            <nav class="max-lg:hidden" aria-label="دسته‌بندی های پیشنهادی">
                <ul class="flex items-center">
                    <li>
                        <a href="" class="font-bold p-5 pr-0 hover:text-[#E9255A] transition-color duration-400 ease-in-out">ماشین کنترلی</a>
                    </li>
                    <li>
                        <a href="" class="font-bold p-5 hover:text-[#E9255A] transition-color duration-400 ease-in-out">بازی فکری</a>
                    </li>
                    <li>
                        <a href="" class="font-bold p-5 hover:text-[#E9255A] transition-color duration-400 ease-in-out">عروسک و فیگور</a>
                    </li>
                    <li>
                        <a href="" class="font-bold p-5 hover:text-[#E9255A] transition-color duration-400 ease-in-out">لگو های خارجی</a>
                    </li>
                </ul>
            </nav>
            <!-- lg & LOWER NAV -->
            <div class="flex items-center justify-between lg:hidden">
                <!--  burger menu button -->
                <button class="flex items-center justify-center bg-[#F2F6FC] cursor-pointer rounded-3xl size-16" id="burger">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <!-- hidden burger menu -->
                <div class="fixed top-0 bottom-0 z-10 flex flex-col transition-all duration-200 ease-in-out delay-200 bg-white -right-100 w-80 shadow-2xl/40 h-dvh" id="burger-menu">
                    <!-- top content -->
                    <div class="relative flex flex-col items-center justify-between bg-[#E9255A] p-3">
                        <!-- close X button -->
                        <button class="flex items-center justify-center self-start p-2.5 bg-white cursor-pointer rounded-2xl -mb-5" id="burger-x-button">
                            <div class="p-1 border-2 rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="4" stroke="currentColor" class="size-2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </div>
                        </button>
                        <div class="flex flex-col items-center justify-center">
                            <div class="p-2.5 bg-white rounded-full">
                                <img class="rounded-full size-20" src="{{ asset('img/user.jpg') }}" alt="user-profile-image">
                            </div>
                            <div class="flex flex-col items-center justify-center gap-3 mt-8 mb-2">
                                @if(Auth::check())
                                <p class="font-bold text-white">{{ Auth::user()->name }}</p>
                                <form action="{{ url('user/logout') }}" method="POST" class="flex items-center justify-center">
                                    @csrf
                                    <button type="submit" class="px-4 py-2.5 bg-white min-w-25 rounded-xl text-[15px] cursor-pointer">
                                        <p>خروج از حساب کاربری</p>
                                    </button>
                                </form>
                                @else
                                <p class="font-bold text-white">سلام</p>
                                <a href="{{ url('user/login') }}" class="px-4 py-2.5 bg-white min-w-25 rounded-xl text-[15px]">ورود و عضویت</a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- bottom content -->
                    <div class="flex items-center justify-between p-4 bg-white">
                        <ul class="flex flex-col w-full gap-3">
                            <li class="flex items-center justify-between w-full h-10 cursor-pointer">
                                <p>دسته‌بندی</p>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </li>
                            <li class="flex items-center justify-between w-full h-10 cursor-pointer">
                                <p>سرخ کن</p>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </li>
                            <li class="flex items-center justify-between w-full h-10 cursor-pointer">
                                <p>تماس با ما</p>
                            </li>
                            <li class="flex items-center justify-between w-full h-10 cursor-pointer">
                                <p>درباره ما</p>
                            </li>
                            <li class="flex items-center justify-between w-full h-10 cursor-pointer">
                                <p>سوالات متداول</p>
                            </li>
                            <li class="flex items-center justify-between w-full h-10 cursor-pointer">
                                <p>وبلاگ حرفه‌ای</p>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- login button -->
                @if(Auth::check())
                    <div class="flex items-center justify-between gap-3 cursor-pointer" id="user-panel-mobile">
                        <div class="relative size-15 flex justify-center items-center bg-[#FDE2E9] text-[#E9255A] rounded-full">
                            <div class="absolute flex items-center justify-center bg-white rounded-full shadow-md left-3 size-15">
                                <img class="rounded-full size-11" src="{{ asset('img/user.jpg') }}" alt="user-profile-image">
                            </div>
                        </div>
                        <div>
                            <p class="text-[#E9255A] font-bold">{{ Auth::user()->name }}</p>
                            <p class="min-w-20">پنل کاربری</p>
                        </div>
                    </div>
                @else
                    <a href="{{ url('user/login') }}" class="flex items-center justify-between gap-3">
                        <div class="relative size-15 flex justify-center items-center bg-[#FDE2E9] text-[#E9255A] rounded-full">
                            <div class="absolute flex items-center justify-center bg-white rounded-full shadow-md left-3 size-15">
                                <img class="rounded-full size-11" src="{{ asset('img/user.jpg') }}" alt="user-profile-image">
                            </div>
                        </div>
                        <div>
                            <p class="text-[#E9255A] font-bold">سلام</p>
                            <p class="min-w-20">ورود و عضویت</p>
                        </div>
                    </a>
                @endif
            </div>