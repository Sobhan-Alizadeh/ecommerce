@include('header')
    <title>صفحه محصول</title>
</head>

<body class="bg-white text-gray-800 font-[Yekan_Bakh_FaNum]">
        @include('menu')
        <!-- چورک نارینی -->
        <div class="flex items-center gap-3 mb-4 text-gray-500 mt-15">
            <a href="{{ url('/') }}" class="text-[#E9255A]">خانه</a>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
            </svg>
            <a href="#" class="text-[#E9255A] text-center">لپ تاپ و کامپیوتر</a>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="size-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
            </svg>
            <span class="text-gray-800">لپ تاپ لنوو</span>
        </div>

        <!-- Product Title -->
        <h1 class="mb-10 text-2xl font-bold md:text-3xl text-gray-950">
            لپ تاپ ۱۵.۶ اینچی لنوو مدل TN 256GB SSD LPDDR5
        </h1>

        <!-- Labels -->
        <div class="flex flex-wrap items-center justify-between gap-5 mb-8">

            <div class="flex flex-wrap items-center gap-3">

                <p class="px-4 py-2 text-[15px] font-bold text-white bg-pink-600 rounded-full">
                    ۷۰٪ تخفیف
                </p>

                <p class="flex justify-between items-center gap-2 bg-amber-50 text-amber-600 px-4 py-2 rounded-full text-[15px] font-[600]">
                    امتیاز: ۴ از ۵
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                    </svg>
                </p>

                <a href="#" class="px-4 py-2 text-[15px] font-black bg-gray-100 rounded-full">
                    برند:
                    <span class="font-[600]">ال جی</span>
                </a>

                <a href="{{ asset('files/laptop-catalog-demo.pdf') }}" download class="flex justify-between gap-2 items-center bg-gray-100 px-4 py-2 rounded-full text-[15px] font-[600]">
                    <p>دانلود کاتالوگ</p>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>

                </a>

            </div>

            <!-- پیشنهاد شگفت انگیز -->
            <div class="w-97 flex justify-between items-center bg-[#FFEDF2] text-[#E9255A] px-5 py-3 rounded-[20px] font-bold">
                <svg width="150" height="30" viewBox="0 0 108 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M47.9052 0.128687C47.965 0.047491 48.057 0 48.1545 0H48.4702C48.5359 0 48.5729 0.0797569 48.5325 0.134495L46.5159 2.87132C46.4561 2.95251 46.3641 3 46.2666 3H45.9509C45.8852 3 45.8483 2.92024 45.8886 2.86551L47.9052 0.128687Z" fill="#E6123D"></path>
                    <path d="M43.7366 0.333334C43.9073 0.333334 44.0332 0.45282 44.0503 0.624605L44.0523 0.665145V1.66058C44.0523 1.84008 43.9386 1.97233 43.7752 1.9903L43.7366 1.99239H42.6316C42.4608 1.99239 42.3349 1.87296 42.3178 1.70113L42.3158 1.66058V0.665145C42.3158 0.485712 42.4295 0.353409 42.593 0.335424L42.6316 0.333334H43.7366Z" fill="#E9255A"></path>
                    <path d="M58.1319 2.71664C57.9554 2.71664 57.8101 2.57622 57.7915 2.39607L57.7895 2.35689L57.7896 0.693083C57.7896 0.507632 57.9231 0.35498 58.0946 0.335451L58.1319 0.333341H59.0911C59.2677 0.333341 59.413 0.473628 59.4316 0.653882L59.4336 0.693083L59.4339 1.16267L60.537 1.16259C60.7135 1.16259 60.8588 1.30288 60.8774 1.48314L60.8794 1.52234V2.35689C60.8794 2.54221 60.7459 2.69498 60.5744 2.71452L60.537 2.71664H58.1319Z" fill="#E9255A"></path>
                    <path d="M105.757 10.6167C105.934 10.6167 106.079 10.7571 106.098 10.9373L106.1 10.9764L106.099 12.6403C106.099 12.8257 105.966 12.9784 105.794 12.9979L105.757 13H104.798C104.621 13 104.476 12.8597 104.457 12.6795L104.455 12.6403L104.455 12.1707L103.352 12.1707C103.175 12.1707 103.03 12.0305 103.012 11.8502L103.01 11.811V10.9764C103.01 10.7911 103.143 10.6384 103.315 10.6188L103.352 10.6167H105.757Z" fill="#E9255A"></path>
                    <path d="M93.4757 2.7294C93.4943 2.90956 93.6396 3.04997 93.8161 3.04997H96.2213L96.2586 3.04786C96.4301 3.02831 96.5637 2.87555 96.5637 2.69023V1.85567L96.5616 1.81647C96.5431 1.63622 96.3978 1.49593 96.2213 1.49593L95.1182 1.49601L95.1179 1.02642L95.1159 0.987215C95.0973 0.806962 94.952 0.666674 94.7754 0.666674H93.8162L93.7788 0.668785C93.6073 0.688314 93.4738 0.840965 93.4738 1.02642L93.4737 2.69023L93.4757 2.7294Z" fill="#E9255A"></path>
                    <path d="M34.4205 3C34.5913 3 34.7172 3.11949 34.7343 3.29127L34.7363 3.33181V4.32725C34.7363 4.50674 34.6226 4.63899 34.4591 4.65697L34.4205 4.65906H31.8947C31.7239 4.65906 31.5981 4.53963 31.581 4.3678L31.579 4.32725V3.33181C31.579 3.15238 31.6926 3.02008 31.8561 3.00209L31.8947 3H34.4205Z" fill="#E9255A"></path>
                    <path d="M101.366 10.9168C101.349 10.7451 101.223 10.6256 101.052 10.6256H98.5263L98.4877 10.6277C98.3242 10.6457 98.2106 10.778 98.2106 10.9574V11.9528L98.2126 11.9934C98.2297 12.1652 98.3555 12.2846 98.5263 12.2846H101.052L101.091 12.2825C101.254 12.2646 101.368 12.1323 101.368 11.9528V10.9574L101.366 10.9168Z" fill="#E9255A"></path>
                    <path d="M9.15737 10.6256C9.32816 10.6256 9.454 10.7451 9.47111 10.9168L9.4731 10.9574V11.9528C9.4731 12.1323 9.35946 12.2646 9.19596 12.2825L9.15737 12.2846H6.63154C6.46074 12.2846 6.3349 12.1652 6.3178 11.9934L6.31581 11.9528V10.9574C6.31581 10.778 6.42945 10.6457 6.59295 10.6277L6.63154 10.6256H9.15737Z" fill="#E9255A"></path>
                    <path d="M86.3662 1.62461C86.349 1.45282 86.2232 1.33333 86.0524 1.33333H84.9474L84.9088 1.33542C84.7453 1.35341 84.6316 1.48571 84.6316 1.66515V2.66058L84.6336 2.70113C84.6507 2.87296 84.7766 2.99239 84.9474 2.99239H86.0524L86.091 2.9903C86.2545 2.97233 86.3681 2.84008 86.3681 2.66058V1.66515L86.3662 1.62461Z" fill="#E9255A"></path>
                    <path d="M4.42113 1.33333C4.59187 1.33333 4.71776 1.45282 4.73487 1.62461L4.73686 1.66515V2.66058C4.73686 2.84008 4.62317 2.97233 4.45971 2.9903L4.42113 2.99239H3.47364C3.30291 2.99239 3.17701 2.87296 3.1599 2.70113L3.15791 2.66058V1.66515C3.15791 1.48571 3.27161 1.35341 3.43507 1.33542L3.47364 1.33333H4.42113Z" fill="#E9255A"></path>
                    <path d="M21.6293 1.62461C21.6122 1.45282 21.4863 1.33333 21.3155 1.33333H20.2105L20.1719 1.33542C20.0085 1.35341 19.8948 1.48571 19.8948 1.66515V2.66058L19.8968 2.70113C19.9139 2.87296 20.0398 2.99239 20.2105 2.99239H21.3155L21.3541 2.9903C21.5176 2.97233 21.6313 2.84008 21.6313 2.66058V1.66515L21.6293 1.62461Z" fill="#E9255A"></path>
                    <path d="M71.3663 5.22941C71.3309 3.87346 70.4667 2.99392 69.1573 2.99392H66.3158L66.2772 2.99601C66.1139 3.01401 66 3.14642 66 3.32573V4.32117L66.002 4.36167C66.0192 4.53332 66.1452 4.65298 66.3158 4.65298H69.1573L69.2122 4.65418C69.6049 4.67181 69.7888 4.884 69.7888 5.3166V7.30747L69.7877 7.36509C69.7709 7.77766 69.569 7.9711 69.1573 7.9711H66.3158L66.2772 7.97319C66.1139 7.99118 66 8.12354 66 8.30291V9.29834L66.002 9.33886C66.0192 9.51056 66.1452 9.63016 66.3158 9.63016H69.1573L69.2403 9.62897C70.5305 9.59172 71.3674 8.68351 71.3674 7.30747V5.3166L71.3663 5.22941Z" fill="#E9255A"></path>
                    <path d="M13.7334 0C13.636 0 13.544 0.047491 13.4841 0.128687L11.4675 2.86551C11.4272 2.92024 11.4642 3 11.5299 3H11.8456C11.943 3 12.035 2.95251 12.0948 2.87132L14.1114 0.134495C14.1518 0.0797569 14.1148 0 14.0491 0H13.7334Z" fill="#E9255A"></path>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M75.4737 6V8H74.8422C74.3189 8 73.8948 7.55229 73.8948 7V1.33333C73.8948 1.14924 73.7534 1 73.579 1H72.6316C72.4572 1 72.3158 1.14924 72.3158 1.33333V7C72.3158 8.47276 73.4469 9.66667 74.8422 9.66667H81.6316C82.2044 9.66667 82.7297 9.45207 83.1392 9.09489L83.4201 9.52308C83.479 9.61301 83.5761 9.66667 83.6797 9.66667H85.5669C86.2855 9.66667 86.9341 9.34994 87.3941 8.84151L87.8411 9.52308C87.9001 9.61301 87.9971 9.66667 88.1008 9.66667H89.9879C90.6121 9.66667 91.1834 9.42775 91.6242 9.03183L91.9464 9.52308C92.0054 9.61301 92.1024 9.66667 92.206 9.66667H93.4571C94.0839 9.66667 94.6575 9.42566 95.0991 9.02664L95.4247 9.52308C95.4837 9.61301 95.5807 9.66667 95.6843 9.66667H95.988C96.6462 9.66667 97.2455 9.40101 97.6951 8.96573L97.9633 9.49137C98.0184 9.59934 98.1251 9.66667 98.2413 9.66667H100.421C101.044 9.66667 101.607 9.39474 102.008 8.95722L102.38 9.52308C102.439 9.61301 102.536 9.66667 102.639 9.66667H104.526C105.922 9.66667 107.053 8.47276 107.053 7V5C107.053 4.81591 106.911 4.66667 106.737 4.66667H105.79C105.615 4.66667 105.474 4.81591 105.474 5V7C105.474 7.55229 105.05 8 104.526 8H102.54C102.6 7.78877 102.632 7.565 102.632 7.33334V5C102.632 4.81591 102.49 4.66667 102.316 4.66667H101.368C101.194 4.66667 101.053 4.81591 101.053 5V7.33334C101.053 7.70153 100.77 8 100.421 8H98.5264V5C98.5264 4.81591 98.385 4.66667 98.2106 4.66667H97.2512C97.0767 4.66667 96.9354 4.81591 96.9354 5V7C96.9354 7.55229 96.5112 8 95.988 8H95.7997C95.9182 7.69119 95.9834 7.35364 95.9834 7V5C95.9834 4.81591 95.842 4.66667 95.6676 4.66667H94.7202C94.5458 4.66667 94.4044 4.81591 94.4044 5V7C94.4044 7.55229 93.9803 8 93.4571 8H92.3306C92.449 7.69119 92.5142 7.35364 92.5142 7V5C92.5142 4.81591 92.3729 4.66667 92.1984 4.66667H91.2511C91.0767 4.66667 90.9353 4.81591 90.9353 5V7C90.9353 7.55229 90.5111 8 89.9879 8H87.9096C88.028 7.69119 88.0932 7.35364 88.0932 7V5C88.0932 4.81591 87.9518 4.66667 87.7774 4.66667H86.83C86.6556 4.66667 86.5142 4.81591 86.5142 5V7C86.5142 7.55229 86.0901 8 85.5669 8H83.8653C83.9526 7.73936 84.0001 7.45887 84.0001 7.16667C84.0001 5.78596 82.9397 4.66667 81.6316 4.66667L80.1884 4.66667C79.7516 3.8696 78.9352 3.33334 78.0001 3.33334C76.6048 3.33334 75.4737 4.52724 75.4737 6ZM78.0001 5C77.4768 5 77.0527 5.44772 77.0527 6V8H78.9474V6C78.9474 5.44772 78.5233 5 78.0001 5ZM80.5264 8V6.33334H81.6316C82.0677 6.33334 82.4211 6.70643 82.4211 7.16667C82.4211 7.62691 82.0677 8 81.6316 8H80.5264Z" fill="#E9255A"></path>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M45.7895 7C45.7895 7.35364 45.7243 7.69119 45.6059 8H50.2092C51.1128 8 51.7879 7.2873 51.7879 6.33334V6C51.7879 5.04604 51.1128 4.33334 50.2092 4.33334H46.5783C46.2942 4.33334 46.2394 4.06452 46.4205 3.83334L49.0795 0.248221C49.2026 0.0910277 49.3858 0 49.579 0H50.7919C51.0359 0 51.1696 0.3 51.0141 0.498498L49.4199 2.66667H50.2092C52.0197 2.66667 53.3665 4.08855 53.3665 6V6.33334C53.3665 6.95036 53.2262 7.51637 52.9752 8H54.6195C55.1427 8 55.5668 7.55229 55.5668 7V5C55.5668 4.81591 55.7082 4.66667 55.8826 4.66667H56.83C57.0044 4.66667 57.1458 4.81591 57.1458 5V7C57.1458 7.35364 57.0806 7.69119 56.9622 8H58.0886C58.6118 8 59.036 7.55229 59.036 7V5C59.036 4.81591 59.1774 4.66667 59.3518 4.66667H60.2991C60.4735 4.66667 60.6149 4.81591 60.6149 5V7C60.6149 7.35364 60.5497 7.69119 60.4313 8H60.6195C61.1428 8 61.5669 7.55229 61.5669 7V5C61.5669 4.81591 61.7083 4.66667 61.8827 4.66667H62.8301C63.0045 4.66667 63.1459 4.81591 63.1459 5V7C63.1459 8.47276 62.0148 9.66667 60.6195 9.66667H60.3159C60.2122 9.66667 60.1152 9.61301 60.0562 9.52308L59.7306 9.02664C59.289 9.42566 58.7155 9.66667 58.0886 9.66667H56.8376C56.7339 9.66667 56.6369 9.61301 56.5779 9.52308L56.2557 9.03183C55.8149 9.42775 55.2436 9.66667 54.6195 9.66667H52.7323C52.6287 9.66667 52.5316 9.61301 52.4727 9.52308L52.1396 9.01528C51.6143 9.42819 50.9507 9.66667 50.2092 9.66667H38.5218C38.4181 9.66667 38.3211 9.61301 38.2621 9.52308L37.9399 9.03181C37.4991 9.42774 36.9278 9.66667 36.3036 9.66667H30.0001C28.6048 9.66667 27.4738 8.47276 27.4738 7V5C27.4738 4.81591 27.6151 4.66667 27.7895 4.66667H28.7369C28.9113 4.66667 29.0527 4.81591 29.0527 5V7C29.0527 7.55229 29.4769 8 30.0001 8H36.3036C36.8269 8 37.251 7.55229 37.251 7V5C37.251 4.81591 37.3924 4.66667 37.5668 4.66667H38.5142C38.6886 4.66667 38.83 4.81591 38.83 5V7C38.83 7.35364 38.7647 7.69119 38.6463 8H40.9205C40.8021 7.69119 40.7369 7.35364 40.7369 7V6C40.7369 4.52724 41.868 3.33334 43.2632 3.33334C44.6584 3.33334 45.7895 4.52724 45.7895 6V7ZM44.2106 6V7C44.2106 7.55229 43.7864 8 43.2632 8C42.74 8 42.3158 7.55229 42.3158 7V6C42.3158 5.44772 42.74 5 43.2632 5C43.7864 5 44.2106 5.44772 44.2106 6Z" fill="#E9255A"></path>
                    <path d="M18.9454 6.33334C18.9454 6.95036 18.8051 7.51637 18.5541 8H21.1458C21.669 8 22.0931 7.55229 22.0931 7V5C22.0931 4.81591 22.2345 4.66667 22.4089 4.66667H23.3563C23.5307 4.66667 23.6721 4.81591 23.6721 5V7C23.6721 8.47276 22.541 9.66667 21.1458 9.66667H18.9428C18.8392 9.66667 18.7422 9.61301 18.6832 9.52308L18.1091 8.64779C17.5427 9.28358 16.7279 9.66667 15.7882 9.66667H10.3384L9.85431 9.014C9.41088 9.42057 8.83187 9.66667 8.1984 9.66667H5.36386C5.26023 9.66667 5.1632 9.61301 5.10422 9.52308L4.75745 8.99435V9C4.75745 10.9115 3.41059 12.3333 1.60015 12.3333H1.27757C1.08338 12.3333 0.899977 12.239 0.780267 12.0776L0.104618 11.1667C-0.0764254 10.9355 -0.0216732 10.6667 0.262483 10.6667H1.60015C2.50374 10.6667 3.1788 9.95397 3.1788 9L3.1785 5C3.1785 4.81591 3.31988 4.66667 3.49429 4.66667H4.44166C4.61606 4.66667 4.75745 4.81591 4.75745 5V8H8.1984C8.72162 8 9.14577 7.55229 9.14577 7V5C9.14577 4.81591 9.28715 4.66667 9.46156 4.66667H10.4089C10.5833 4.66667 10.7247 4.81591 10.7247 5V7C10.7247 7.35364 10.6595 7.69119 10.5411 8H15.7882C16.6917 8 17.3668 7.2873 17.3668 6.33334V6C17.3668 5.04604 16.6917 4.33334 15.7882 4.33334H12.1573C11.8731 4.33334 11.8184 4.06452 11.9994 3.83334L14.6584 0.248221C14.7816 0.0910277 14.9648 0 15.1579 0H16.3708C16.6149 0 16.7486 0.3 16.5931 0.498498L14.9988 2.66667H15.7882C17.5986 2.66667 18.9454 4.08855 18.9454 6V6.33334Z" fill="#E9255A"></path>
                    <path d="M24.6316 1.33333C24.6316 1.14924 24.773 1 24.9474 1H25.8948C26.0692 1 26.2106 1.14924 26.2106 1.33333V9.33334C26.2106 9.51743 26.0692 9.66667 25.8948 9.66667H24.9474C24.773 9.66667 24.6316 9.51743 24.6316 9.33334V1.33333Z" fill="#E9255A"></path>
                </svg>
                <span class="mr-3">۰۲ : ۱۴ : ۴۷</span>
            </div>

        </div>


        <!-- Main Product Section -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-7">

            <!-- Product Gallery -->
            <div class="flex flex-col gap-5 lg:col-span-4">

                <div class="relative bg-gray-50 rounded-3xl h-[380px] flex items-center justify-center p-8">

                    <div class="absolute flex flex-col gap-3 top-5 right-5">

                        <button class="flex items-center justify-center w-10 h-10 bg-white rounded-full shadow-sm hover:text-[#E9255A] cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                            </svg>
                        </button>

                        <button class="flex items-center justify-center w-10 h-10 bg-white rounded-full shadow-sm hover:text-[#E9255A] cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="ml-0.5 rotate-45 size-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75 12 3m0 0 3.75 3.75M12 3v18" />
                            </svg>
                        </button>

                        <button class="flex items-center justify-center w-10 h-10 bg-white rounded-full shadow-sm hover:text-[#E9255A] cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="ml-0.5 size-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" />
                            </svg>
                        </button>

                    </div>

                    <img
                        id="mainImage"
                        src="{{ asset('img/laptop4-600x600.jpg') }}"
                        alt="لپ تاپ"
                        class="object-contain max-w-full max-h-full">

                </div>

                <!-- Thumbnails -->
                <div class="flex items-center justify-center gap-4">

                    <button data-src="{{ asset('img/laptop4-600x600.jpg') }}" onclick="changeImage(this)"
                        class="w-20 h-16 p-2 border-2 border-[#E9255A] thumbnail rounded-xl">
                        <img src="{{ asset('img/laptop4-600x600.jpg') }}" class="object-contain w-full h-full">
                    </button>

                    <button data-src="{{ asset('img/laptop4-600x600.jpg') }}" onclick="changeImage(this)"
                        class="w-20 h-16 p-2 border-2 border-transparent thumbnail rounded-xl">
                        <img src="{{ asset('img/laptop-600x600.jpg') }}" class="object-contain w-full h-full">
                    </button>

                    <button data-src="{{ asset('img/laptop4-600x600.jpg') }}" onclick="changeImage(this)"
                        class="w-20 h-16 p-2 border-2 border-transparent thumbnail rounded-xl">
                        <img src="{{ asset('img/laptop5-600x600.jpg') }}" class="object-contain w-full h-full">
                    </button>

                </div>

            </div>


            <!-- Product Information -->
            <div class="flex flex-col gap-6 lg:col-span-4">

                <h3 class="text-lg font-bold">برخی از ویژگی ها</h3>

                <div class="grid grid-cols-2 gap-3">

                    <div class="p-4 text-[15px] font-medium bg-gray-100 rounded-xl">
                        رنگ بندی: آبی رنگ
                    </div>

                    <div class="p-4 text-[15px] font-medium bg-gray-100 rounded-xl">
                        نوع بدنه: پلاستیکی
                    </div>

                </div>

                <p class="text-sm leading-8 text-justify text-gray-600">
                    لپ تاپ لنوو با طراحی زیبا و کیفیت ساخت بالا، انتخابی مناسب
                    برای استفاده روزمره و حرفه‌ای است. این محصول با بهره‌گیری
                    از سخت‌افزار قدرتمند و طراحی مدرن، تجربه‌ای مناسب از
                    کار با لپ تاپ را در اختیار شما قرار می‌دهد.
                </p>

                <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                    <div class="flex justify-center items-center bg-[#f1f5fa] size-9 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                    </div>
                    <span class="text-sm font-bold">
                        دسته بندی: لپ تاپ و کامپیوتر
                    </span>
                </div>

                <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                    <div class="flex justify-center items-center bg-[#f1f5fa] size-9 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                        </svg>
                    </div>
                    <span class="text-sm font-bold">
                        برچسب: دیجیتال، محصول، لپ تاپ
                    </span>
                </div>

            </div>


            <!-- Purchase Card -->
            <div class="lg:col-span-4">

                <div class="bg-[#f0f3f9] rounded-3xl p-7">

                    <!-- Satisfaction -->
                    <div class="flex items-center justify-between gap-4 border-b border-gray-200 pb-7">

                        <div class="flex items-center justify-center bg-white rounded-full size-25">
                            <div class="size-20 rounded-full bg-[conic-gradient(from_0deg,#8ED557_80%,#e5e7eb_0%)] flex items-center justify-center">
                                <div class="flex items-center justify-center bg-white rounded-full size-17">
                                    <span class="text-xl font-bold">80%</span>
                                </div>
                            </div>
                        </div>

                        <div class="text-lg leading-7">
                            <span class="font-bold text-[#8ED557]">۸۰٪</span>
                            رضایت از این کالا
                            <br>
                            <span class="text-sm">این آمار از ۱ دیدگاه می باشد</span>
                        </div>

                    </div>

                    <!-- Price -->
                    <div class="py-10">

                        <p class="mb-2 text-sm text-gray-400 line-through">
                            ۱۰,۰۰۰,۰۰۰ تومان
                        </p>

                        <h2 class="text-2xl font-extrabold text-[#E9255A]">
                            ۳,۰۰۰,۰۰۰
                            <span class="text-gray-950">تومان</span>
                        </h2>

                    </div>

                    <!-- Cart -->
                    <div class="flex items-center gap-3">

                        <div class="flex items-center justify-between w-1/3 px-3 bg-white rounded-xl h-14">
                            <button onclick="changeQuantity(1)" class="flex justify-center items-center size-8 text-lg font-extrabold cursor-pointer active:text-[#E9255A]">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="4" stroke="currentColor" class="size-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                            <span id="quantity" class="flex w-8 text-[22px] font-bold justify-center items-center">1</span>
                            <button onclick="changeQuantity(-1)" class="flex justify-center items-center size-8 text-lg font-extrabold cursor-pointer active:text-[#E9255A]">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="4" stroke="currentColor" class="size-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                </svg>
                            </button>
                        </div>

                        <button class="w-2/3 flex items-center justify-center flex-1 gap-2 px-3 py-4 text-white transition bg-gray-950 rounded-xl hover:bg-[#E9255A] cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                            <p>افزودن به سبد خرید</p>
                        </button>

                    </div>

                    <div class="flex flex-col items-center justify-between w-full gap-4 pt-6 mt-8 text-sm text-gray-500 border-t border-gray-200">
                        <div class="flex items-center w-full gap-2">
                            <div class="flex items-center justify-center bg-white rounded-full size-9 text-gray-950">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 ml-0.5 mb-0.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                                </svg>
                            </div>
                            <p class="text-[15px]">
                                2 روز ضمانت برگشت
                            </p>
                        </div>
                        <div class="flex items-center w-full gap-2">
                            <div class="bg-[#8ED557] rounded-full flex size-9 justify-center items-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                </svg>
                            </div>
                            <p class="text-[15px]">
                                تضمین اصالت کالا
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </section>


        <!-- Product Tabs -->
        <section class="mt-24">

            <!-- Tab Buttons -->
            <div class="flex items-center gap-10 border-b border-gray-200">

                <button onclick="showTab('description', this)"
                    class="pb-5 font-bold text-[#E9255A] border-b-4 border-[#E9255A] tab-btn">
                    ▤ توضیحات
                </button>

                <button onclick="showTab('details', this)"
                    class="pb-5 font-bold text-gray-700 tab-btn">
                    ▤ توضیحات تکمیلی
                </button>

                <button onclick="showTab('comments', this)"
                    class="pb-5 font-bold text-gray-700 tab-btn">
                    ☰ نظرات (0)
                </button>

            </div>


            <!-- Tab Contents -->
            <div class="py-10 leading-9 text-justify text-gray-600">

                <div id="description" class="tab-content">
                    <p>
                        لپ تاپ لنوو با طراحی زیبا و کیفیت ساخت بالا، انتخابی
                        مناسب برای کاربران حرفه‌ای و استفاده روزمره است.
                        این محصول با بهره‌گیری از تکنولوژی روز دنیا و
                        امکانات متنوع، تجربه‌ای مطلوب در اختیار کاربران
                        قرار می‌دهد.
                    </p>
                </div>

                <div id="details" class="hidden tab-content">
                    <p>
                        برند: لنوو
                        <br>
                        حافظه داخلی: ۲۵۶ گیگابایت
                        <br>
                        نوع بدنه: پلاستیکی
                        <br>
                        رنگ: آبی
                    </p>
                </div>

                <div id="comments" class="hidden tab-content">
                    <p>
                        هنوز نظری برای این محصول ثبت نشده است.
                    </p>
                </div>

            </div>

        </section>
        <!-- LAPTOP & PC / PHONE & TABLET -->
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
                    شاید
                    <span class="font-black text-[#E9255A]">دوست داشته</span>
                    <div class="w-31 h-5 absolute right-11.5 bottom-1.5 -z-1 bg-[#FAD2DD] rounded-full -rotate-4"></div>
                    باشید
                </h3>
            </div>
            <!-- laptop content -->
            <div class="flex items-center w-full gap-4 mt-5 justify-evenly" id="laptop-content">
                <div class="w-[calc((100%-80px)/4)] flex flex-col justify-center items-center">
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
                    <div class="flex items-center justify-between w-full my-5">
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

                <div class="w-[calc((100%-80px)/4)] flex flex-col">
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

                <div class="w-[calc((100%-80px)/4)] flex flex-col">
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

                <div class="w-[calc((100%-80px)/4)] flex flex-col">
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
            </div>
        </section>

    </main>


    <!-- JavaScript -->
    <script>
        // Change Main Image
        function changeImage(button) {

            document.getElementById('mainImage').src = button.querySelector('img').src;

            document.querySelectorAll('.thumbnail').forEach(item => {
                item.classList.remove('border-[#E9255A]');
                item.classList.add('border-transparent');
            });

            button.classList.add('border-[#E9255A]');
            button.classList.remove('border-transparent');

        }


        // Change Quantity
        let quantity = 1;

        function changeQuantity(number) {

            quantity = Math.max(1, quantity + number);

            document.getElementById('quantity').innerText =
                quantity.toLocaleString('fa-IR');

        }


        // Change Tabs
        function showTab(id, button) {

            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });

            document.getElementById(id).classList.remove('hidden');

            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('text-[#E9255A]', 'border-b-4', 'border-[#E9255A]');
                btn.classList.add('text-gray-700');
            });

            button.classList.add('text-[#E9255A]', 'border-b-4', 'border-[#E9255A]');
            button.classList.remove('text-gray-700');

        }
    </script>
    <script src="{{ asset('scripts/script.js') }}"></script>
    @include('footer')