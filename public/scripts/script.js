//--------SEARCH DROPDOWN SECTION--------
const click_area = document.querySelector('.click-area')
const search_input = document.querySelector('.search-input')
const close_button_parent = document.querySelector('.close-button-parent')
const close_button = document.querySelector('.close-button')
const search_result = document.querySelector('.search-result')
//close button appear when input is active
search_input.addEventListener('focus', function() {
    if(close_button.classList.contains('invisible')) {
        close_button.classList.remove('invisible')
    }
    if(search_result.classList.contains('invisible')) {
        search_result.classList.remove('invisible')
    }
})
//clicking close button
close_button_parent.addEventListener('click', function() {
    close_button.classList.add('invisible')
    search_input.value = null
    search_result.classList.add('invisible')
})
//loading animation for search area
const loading_circle = document.querySelector('.loading-circle')
let timer
search_input.addEventListener('input', function(){
    clearTimeout(timer)
    loading_circle.classList.remove('hidden')
    timer = setTimeout(function(){
        loading_circle.classList.add('hidden')
    }, 1000)
})


//--------CATEGORIES SECTION--------
const categories_hover_area = document.querySelector('.categories-hover-area')
const bg_darkener = document.querySelector('.bg-darkener')
//darkening the bg of categories
if(bg_darkener.classList.contains("invisible")) {
    categories_hover_area.addEventListener('hover', function() {
        bg_darkener.classList.remove('invisible')
    })
}


//--------CART MENU--------
const cartBtn = document.querySelector('#cart')
const cartMenu = document.querySelector('#cart-menu')
const cartCloseBtn = document.querySelector('#cart-x-button')

cartBtn.addEventListener('click', function() {
    cartMenu.classList.remove("-left-100")
    cartMenu.classList.add("left-0")
})

cartCloseBtn.addEventListener('click', function() {
    cartMenu.classList.remove("left-0")
    cartMenu.classList.add("-left-100")
})


//--------USER PANEL MENU--------
const panelBtn = document.querySelector('#user-panel')
const panelMenu = document.querySelector('#user-panel-menu')
const panelCloseBtn = document.querySelector('#user-panel-x-button')

if(panelBtn) {
    panelBtn.addEventListener('click', function() {
        panelMenu.classList.remove("-left-100")
        panelMenu.classList.add("left-0")
    })
}

if(panelCloseBtn) {
    panelCloseBtn.addEventListener('click', function() {
        panelMenu.classList.remove("left-0")
        panelMenu.classList.add("-left-100")
    })
}




//--------BURGER MENU--------
const burgerBtn = document.querySelector('#burger')
const burgerMenu = document.querySelector('#burger-menu')
const burgerCloseBtn = document.querySelector('#burger-x-button')

burgerBtn.addEventListener('click', function() {
    burgerMenu.classList.remove("-right-100")
    burgerMenu.classList.add("right-0")
})

burgerCloseBtn.addEventListener('click', function() {
    burgerMenu.classList.remove("right-0")
    burgerMenu.classList.add("-right-100")
})


//--------CAROUSEL SLIDESHOW #1--------
const slider1 = document.querySelector("#slider1")
const slides1 = document.querySelectorAll("#slider1 > a")
const nextBtn1 = document.querySelector("#next1")
const prevBtn1 = document.querySelector("#prev1")
let slides1CurrentIndex = 0
//showing the slides
function showSlide1(index) {
    slider1.style.transform = `translateX(${index * 100}%)`
    slides1CurrentIndex = index
}
//prev slide
function prevSlide1() {
    slides1CurrentIndex++
    if(slides1CurrentIndex >= slides1.length) {
        slides1CurrentIndex = 0
    }
    showSlide1(slides1CurrentIndex)
}
//next slide
function nextSlide1() {
    slides1CurrentIndex--
    if(slides1CurrentIndex < 0) {
        slides1CurrentIndex = slides1.length - 1
    }
    showSlide1(slides1CurrentIndex)
}
//timer for the automatic swipe
let slides1Timer;
function slides1AutoPlay() {
    clearInterval(slides1Timer)
    slides1Timer = setInterval(function() {
        prevSlide1()
    }, 10000)
}
//next button
nextBtn1.addEventListener("click", function() {
    nextSlide1()
    slides1AutoPlay()
})
//previous button
prevBtn1.addEventListener("click", function() {
    prevSlide1()
    slides1AutoPlay()
})
//autoplay start
slides1AutoPlay()


//--------CAROUSEL SLIDESHOW #2--------
const slider2 = document.querySelector("#slider2")
const slides2 = document.querySelectorAll("#slider2 > div")
const nextBtn2 = document.querySelector("#next2")
const prevBtn2 = document.querySelector("#prev2")
let slides2CurrentIndex = 0
//showing the slides
function showSlide2(index) {
    slider2.style.transform = `translateX(${index * 100}%)`
    slides2CurrentIndex = index
}
//prev slide
function prevSlide2() {
    slides2CurrentIndex++
    if(slides2CurrentIndex >= slides2.length) {
        slides2CurrentIndex = 0
    }
    showSlide2(slides2CurrentIndex)
}
//next slide
function nextSlide2() {
    slides2CurrentIndex--
    if(slides2CurrentIndex < 0) {
        slides2CurrentIndex = slides2.length - 1
    }
    showSlide2(slides2CurrentIndex)
}
//timer for the automatic swipe
let slides2Timer;
function slides2AutoPlay() {
    clearInterval(slides2Timer)
    slides2Timer = setInterval(function() {
        prevSlide2()
    }, 10000)
}
//next button
nextBtn2.addEventListener("click", function() {
    nextSlide2()
    slides2AutoPlay()
})
//previous button
prevBtn2.addEventListener("click", function() {
    prevSlide2()
    slides2AutoPlay()
})
//autoplay start
slides2AutoPlay()


//--------CAROUSEL SLIDESHOW #3--------
const slider3 = document.querySelector("#slider3")
const slides3 = document.querySelectorAll("#slider3 > a")
const nextBtn3 = document.querySelector("#next3")
const prevBtn3 = document.querySelector("#prev3")
let slides3CurrentIndex = 0
const slides3VisibleSlides = 5
const slides3MaxIndex = slides3.length - slides3VisibleSlides
//ai
const slides3Width = slides3[0].offsetWidth
const slider3Style = getComputedStyle(slider3)
const slider3Gap = parseFloat(slider3Style.columnGap)

//showing the slides
function showSlide3(index) {
    slider3.style.transform = `translateX(${index * (slides3Width + slider3Gap)}px)`
    slides3CurrentIndex = index
}
//prev slide
function prevSlide3() {
    if(slides3CurrentIndex < slides3MaxIndex) {
        slides3CurrentIndex++
    } else {
        slides3CurrentIndex = 0;
    }
    showSlide3(slides3CurrentIndex)
}
//next slide
function nextSlide3() {
    if(slides3CurrentIndex > 0) {
        slides3CurrentIndex--
    } else {
        slides3CurrentIndex = slides3MaxIndex;
    }
    showSlide3(slides3CurrentIndex)
}
//timer for the automatic swipe
let slides3Timer;
function slides3AutoPlay() {
    clearInterval(slides3Timer)
    slides3Timer = setInterval(function() {
        prevSlide3()
    }, 10000)
}
//next button
nextBtn3.addEventListener("click", function() {
    nextSlide3()
    slides3AutoPlay()
})
//previous button
prevBtn3.addEventListener("click", function() {
    prevSlide3()
    slides3AutoPlay()
})
//autoplay start
slides3AutoPlay()


//--------HIDING & UNHIDING THE CATEGORIES (LAPTOP & PC)--------
function openCategory1(c1) {
    const mobileBtn = document.querySelector('#mobile-btn')
    mobileBtn.classList.toggle('bg-[#E9255A]')
    mobileBtn.classList.toggle('text-white')
    c1.classList.toggle('bg-[#E9255A]')
    c1.classList.toggle('text-white')

    const laptopCategory = document.querySelector('#laptop-content')
    const mobileCategory = document.querySelector('#mobile-content')
    laptopCategory.classList.toggle('hidden')
    laptopCategory.classList.toggle('flex')
    mobileCategory.classList.toggle('hidden')
    mobileCategory.classList.toggle('flex')
}
//--------HIDING & UNHIDING THE CATEGORIES (MOBILE & TABLET)--------
function openCategory2(c2) {
    const laptopBtn = document.querySelector('#laptop-btn')
    laptopBtn.classList.toggle('bg-[#E9255A]')
    laptopBtn.classList.toggle('text-white')
    c2.classList.toggle("bg-[#E9255A]")
    c2.classList.toggle("text-white")

    const mobileCategory = document.querySelector('#mobile-content')
    const laptopCategory = document.querySelector('#laptop-content')
    mobileCategory.classList.toggle('hidden')
    mobileCategory.classList.toggle('flex')
    laptopCategory.classList.toggle('hidden')
    laptopCategory.classList.toggle('flex')
}