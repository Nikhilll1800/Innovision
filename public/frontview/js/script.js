


document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.dropdown-toggle').forEach(item => {
        item.addEventListener('click', event => {
          let target = event.target;

          if(target.classList.contains('dropdown-toggle')) {
            target.classList.toggle('toggle-change');
          } else if(target.closest('.dropdown-toggle')) {
            target.closest('.dropdown-toggle').classList.toggle('toggle-change');
          }
        });
      });
    });






// counter
function counter(){   
    $('.count').each(function(){
        if ($(this).hasClass('start')){
            var elementTop = $(this).offset().top;
            var elementBottom = elementTop + $(this).outerHeight();
            var viewportTop = $(window).scrollTop();
            var viewportBottom = viewportTop + $(window).height();
            if(elementBottom > viewportTop && elementTop < viewportBottom){                               
                if(($(this).text()) % 1 === 0){
                    var decimalpoint = 0;
                }else{
                    var decimalpoint = ($(this).text()).toString().split(".")[1].length;
                }
                $(this).removeClass('start');
                $(this).animate({
                    Counter: $(this).text()
                },{
                    duration: 4000,
                    easing: 'swing',
                    step: function (now) {
                        $(this).text(now.toFixed(decimalpoint).toLocaleString('en'));
                    }
                });
            }
        }
    });
}
$(document).on('ready', counter);
$(window).on('scroll', counter);

// slider

const wrapper = document.querySelector(".wrapper");
const carousel = document.querySelector(".carousel");
const firstCardWidth = carousel.querySelector(".card").offsetWidth;
const arrowBtns = document.querySelectorAll(".wrapper i");
const carouselChildrens = [...carousel.children];

let isDragging = false, isAutoPlay = true, startX, startScrollLeft, timeoutId;

// Get the number of cards that can fit in the carousel at once
let cardPerView = Math.round(carousel.offsetWidth / firstCardWidth);

// Insert copies of the last few cards to beginning of carousel for infinite scrolling
carouselChildrens.slice(-cardPerView).reverse().forEach(card => {
    carousel.insertAdjacentHTML("afterbegin", card.outerHTML);
});

// Insert copies of the first few cards to end of carousel for infinite scrolling
carouselChildrens.slice(0, cardPerView).forEach(card => {
    carousel.insertAdjacentHTML("beforeend", card.outerHTML);
});

// Scroll the carousel at appropriate postition to hide first few duplicate cards on Firefox
carousel.classList.add("no-transition");
carousel.scrollLeft = carousel.offsetWidth;
carousel.classList.remove("no-transition");

// Add event listeners for the arrow buttons to scroll the carousel left and right
arrowBtns.forEach(btn => {
    btn.addEventListener("click", () => {
        carousel.scrollLeft += btn.id == "left" ? -firstCardWidth : firstCardWidth;
    });
});

const dragStart = (e) => {
    isDragging = true;
    carousel.classList.add("dragging");
    // Records the initial cursor and scroll position of the carousel
    startX = e.pageX;
    startScrollLeft = carousel.scrollLeft;
}

const dragging = (e) => {
    if(!isDragging) return; // if isDragging is false return from here
    // Updates the scroll position of the carousel based on the cursor movement
    carousel.scrollLeft = startScrollLeft - (e.pageX - startX);
}

const dragStop = () => {
    isDragging = false;
    carousel.classList.remove("dragging");
}

const infiniteScroll = () => {
    // If the carousel is at the beginning, scroll to the end
    if(carousel.scrollLeft === 0) {
        carousel.classList.add("no-transition");
        carousel.scrollLeft = carousel.scrollWidth - (2 * carousel.offsetWidth);
        carousel.classList.remove("no-transition");
    }
    // If the carousel is at the end, scroll to the beginning
    else if(Math.ceil(carousel.scrollLeft) === carousel.scrollWidth - carousel.offsetWidth) {
        carousel.classList.add("no-transition");
        carousel.scrollLeft = carousel.offsetWidth;
        carousel.classList.remove("no-transition");
    }

    // Clear existing timeout & start autoplay if mouse is not hovering over carousel
    clearTimeout(timeoutId);
    if(!wrapper.matches(":hover")) autoPlay();
}

const autoPlay = () => {
    if(window.innerWidth < 800 || !isAutoPlay) return; // Return if window is smaller than 800 or isAutoPlay is false
    // Autoplay the carousel after every 2500 ms
    timeoutId = setTimeout(() => carousel.scrollLeft += firstCardWidth, 2500);
}
autoPlay();

carousel.addEventListener("mousedown", dragStart);
carousel.addEventListener("mousemove", dragging);
document.addEventListener("mouseup", dragStop);
carousel.addEventListener("scroll", infiniteScroll);
wrapper.addEventListener("mouseenter", () => clearTimeout(timeoutId));
wrapper.addEventListener("mouseleave", autoPlay);



// othet slider

// (function() {
//     const wrapper2 = document.querySelector(".wrapper2");
//     const carousel2 = document.querySelector(".carousel2");
//     const firstCardWidth2 = carousel2.querySelector(".card2").offsetWidth; // Fixed the selector here
//     const arrowBtns2 = document.querySelectorAll(".wrapper2 i"); // Use a unique name for arrow buttons
//     const carousel2Childrens = [...carousel2.children];

//     let isDragging2 = false, isAutoPlay2 = true, startX2, startScrollLeft2, timeoutId2;

//     // Get the number of cards that can fit in the carousel at once
//     let cardPerView2 = Math.round(carousel2.offsetWidth / firstCardWidth2);

//     // Insert copies of the last few cards to beginning of carousel for infinite scrolling
//     carousel2Childrens.slice(-cardPerView2).reverse().forEach(card => {
//         carousel2.insertAdjacentHTML("afterbegin", card.outerHTML);
//     });

//     // Insert copies of the first few cards to end of carousel for infinite scrolling
//     carousel2Childrens.slice(0, cardPerView2).forEach(card => {
//         carousel2.insertAdjacentHTML("beforeend", card.outerHTML); // Fixed the variable name here
//     });

//     // Scroll the carousel at appropriate position to hide first few duplicate cards on Firefox
//     carousel2.classList.add("no-transition");
//     carousel2.scrollLeft = carousel2.offsetWidth;
//     carousel2.classList.remove("no-transition");

//     // Add event listeners for the arrow buttons to scroll the carousel left and right
//     arrowBtns2.forEach(btn => {
//         btn.addEventListener("click", () => {
//             carousel2.scrollLeft += btn.id == "left" ? -firstCardWidth2 : firstCardWidth2; // Fixed the variable name here
//         });
//     });

//     const dragStart2 = (e) => {
//         isDragging2 = true;
//         carousel2.classList.add("dragging");
//         // Records the initial cursor and scroll position of the carousel
//         startX2 = e.pageX;
//         startScrollLeft2 = carousel2.scrollLeft;
//     };

//     const dragging2 = (e) => {
//         if (!isDragging2) return; // if isDragging is false return from here
//         // Updates the scroll position of the carousel based on the cursor movement
//         carousel2.scrollLeft = startScrollLeft2 - (e.pageX - startX2);
//     };

//     const dragStop2 = () => {
//         isDragging2 = false;
//         carousel2.classList.remove("dragging");
//     };

//     const infiniteScroll2 = () => {
//         // If the carousel is at the beginning, scroll to the end
//         if (carousel2.scrollLeft === 0) {
//             carousel2.classList.add("no-transition");
//             carousel2.scrollLeft = carousel2.scrollWidth - (2 * carousel2.offsetWidth); // Fixed the variable name here
//             carousel2.classList.remove("no-transition");
//         }
//         // If the carousel is at the end, scroll to the beginning
//         else if (Math.ceil(carousel2.scrollLeft) === carousel2.scrollWidth - carousel2.offsetWidth) {
//             carousel2.classList.add("no-transition");
//             carousel2.scrollLeft = carousel2.offsetWidth;
//             carousel2.classList.remove("no-transition");
//         }

//         // Clear existing timeout & start autoplay if mouse is not hovering over carousel
//         clearTimeout(timeoutId2);
//         if (!wrapper2.matches(":hover")) autoPlay2();
//     };

//     const autoPlay2 = () => {
//         if (window.innerWidth < 800 || !isAutoPlay2) return; // Return if window is smaller than 800 or isAutoPlay is false
//         // Autoplay the carousel after every 2500 ms
//         timeoutId2 = setTimeout(() => carousel2.scrollLeft += firstCardWidth2, 2500); // Fixed the variable name here
//     };
//     autoPlay2();

//     carousel2.addEventListener("mousedown", dragStart2);
//     carousel2.addEventListener("mousemove", dragging2);
//     document.addEventListener("mouseup", dragStop2);
//     carousel2.addEventListener("scroll", infiniteScroll2);
//     wrapper2.addEventListener("mouseenter", () => clearTimeout(timeoutId2));
//     wrapper2.addEventListener("mouseleave", autoPlay2);
// })();


















// image slider

const initSlider = () => {
    const imageList = document.querySelector(".slider-wrapper .image-list");
    const slideButtons = document.querySelectorAll(".slider-wrapper .slide-button");
    const sliderScrollbar = document.querySelector(".companyimg .slider-scrollbar");
    const scrollbarThumb = sliderScrollbar.querySelector(".scrollbar-thumb");
    const maxScrollLeft = imageList.scrollWidth - imageList.clientWidth;
    
    // Handle scrollbar thumb drag
    scrollbarThumb.addEventListener("mousedown", (e) => {
        const startX = e.clientX;
        const thumbPosition = scrollbarThumb.offsetLeft;
        const maxThumbPosition = sliderScrollbar.getBoundingClientRect().width - scrollbarThumb.offsetWidth;
        
        // Update thumb position on mouse move
        const handleMouseMove = (e) => {
            const deltaX = e.clientX - startX;
            const newThumbPosition = thumbPosition + deltaX;
            // Ensure the scrollbar thumb stays within bounds
            const boundedPosition = Math.max(0, Math.min(maxThumbPosition, newThumbPosition));
            const scrollPosition = (boundedPosition / maxThumbPosition) * maxScrollLeft;
            
            scrollbarThumb.style.left = `${boundedPosition}px`;
            imageList.scrollLeft = scrollPosition;
        }
        // Remove event listeners on mouse up
        const handleMouseUp = () => {
            document.removeEventListener("mousemove", handleMouseMove);
            document.removeEventListener("mouseup", handleMouseUp);
        }
        // Add event listeners for drag interaction
        document.addEventListener("mousemove", handleMouseMove);
        document.addEventListener("mouseup", handleMouseUp);
    });
    // Slide images according to the slide button clicks
    slideButtons.forEach(button => {
        button.addEventListener("click", () => {
            const direction = button.id === "prev-slide" ? -1 : 1;
            const scrollAmount = imageList.clientWidth * direction;
            imageList.scrollBy({ left: scrollAmount, behavior: "smooth" });
        });
    });
     // Show or hide slide buttons based on scroll position
    const handleSlideButtons = () => {
        slideButtons[0].style.display = imageList.scrollLeft <= 0 ? "none" : "flex";
        slideButtons[1].style.display = imageList.scrollLeft >= maxScrollLeft ? "none" : "flex";
    }
    // Update scrollbar thumb position based on image scroll
    const updateScrollThumbPosition = () => {
        const scrollPosition = imageList.scrollLeft;
        const thumbPosition = (scrollPosition / maxScrollLeft) * (sliderScrollbar.clientWidth - scrollbarThumb.offsetWidth);
        scrollbarThumb.style.left = `${thumbPosition}px`;
    }
    // Call these two functions when image list scrolls
    imageList.addEventListener("scroll", () => {
        updateScrollThumbPosition();
        handleSlideButtons();
    });
}
window.addEventListener("resize", initSlider);
window.addEventListener("load", initSlider);




//headerjs

$(document).ready(function() {
    $('.dropdown-submenu').hover(function() {
        $(this).find('.dropdown-menu').first().css('display', 'block');
    }, function() {
        $(this).find('.dropdown-menu').first().css('display', 'none');
    });
});
 



























