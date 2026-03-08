const careerWrapper = document.querySelector(".career-outerdiv");
const careerCarousel = document.querySelector(".career-carousel");
const firstCardWidthCareer = careerCarousel.querySelector(".career-card").offsetWidth;
const careerArrowBtns = document.querySelectorAll(".career-outerdiv i");
const careerCarouselChildrens = [...careerCarousel.children];

let isDraggingCareer = false, isAutoPlayCareer = true, startCareerX, startScrollLeftCareer, timeoutIdCareer;

// Get the number of cards that can fit in the carousel at once
let cardPerViewCareer = Math.round(careerCarousel.offsetWidth / firstCardWidthCareer);

// Insert copies of the last few cards to beginning of carousel for infinite scrolling
careerCarouselChildrens.slice(-cardPerViewCareer).reverse().forEach(card => {
    careerCarousel.insertAdjacentHTML("afterbegin", card.outerHTML);
});

// Insert copies of the first few cards to end of carousel for infinite scrolling
careerCarouselChildrens.slice(0, cardPerViewCareer).forEach(card => {
    careerCarousel.insertAdjacentHTML("beforeend", card.outerHTML);
});

// Scroll the carousel at appropriate postition to hide first few duplicate cards on Firefox
careerCarousel.classList.add("no-transition");
careerCarousel.scrollLeft = careerCarousel.offsetWidth;
careerCarousel.classList.remove("no-transition");

// Add event listeners for the arrow buttons to scroll the carousel left and right
careerArrowBtns.forEach(btn => {
    btn.addEventListener("click", () => {
        careerCarousel.scrollLeft += btn.id == "career-left" ? -firstCardWidthCareer : firstCardWidthCareer;
    });
});

const careerDragStart = (e) => {
    isDraggingCareer = true;
    careerCarousel.classList.add("dragging");
    // Records the initial cursor and scroll position of the carousel
    startCareerX = e.pageX;
    startScrollLeftCareer = careerCarousel.scrollLeft;
}

const careerDragging = (e) => {
    if(!isDraggingCareer) return; // if isDragging is false return from here
    // Updates the scroll position of the carousel based on the cursor movement
    careerCarousel.scrollLeft = startScrollLeftCareer - (e.pageX - startCareerX);
}

const careerDragStop = () => {
    isDraggingCareer = false;
    careerCarousel.classList.remove("dragging");
}

const careerInfiniteScroll = () => {
    // If the carousel is at the beginning, scroll to the end
    if(careerCarousel.scrollLeft === 0) {
        careerCarousel.classList.add("no-transition");
        careerCarousel.scrollLeft = careerCarousel.scrollWidth - (2 * careerCarousel.offsetWidth);
        careerCarousel.classList.remove("no-transition");
    }
    // If the carousel is at the end, scroll to the beginning
    else if(Math.ceil(careerCarousel.scrollLeft) === careerCarousel.scrollWidth - careerCarousel.offsetWidth) {
        careerCarousel.classList.add("no-transition");
        careerCarousel.scrollLeft = careerCarousel.offsetWidth;
        careerCarousel.classList.remove("no-transition");
    }

    // Clear existing timeout & start autoplay if mouse is not hovering over carousel
    clearTimeout(timeoutIdCareer);
    if(!careerWrapper.matches(":hover")) careerAutoPlay();
}

const careerAutoPlay = () => {
    if(window.innerWidth < 800 || !isAutoPlayCareer) return; // Return if window is smaller than 800 or isAutoPlay is false
    // Autoplay the carousel after every 2500 ms
    timeoutIdCareer = setTimeout(() => careerCarousel.scrollLeft += firstCardWidthCareer, 2500);
}
careerAutoPlay();

careerCarousel.addEventListener("mousedown", careerDragStart);
careerCarousel.addEventListener("mousemove", careerDragging);
document.addEventListener("mouseup", careerDragStop);
careerCarousel.addEventListener("scroll", careerInfiniteScroll);
careerWrapper.addEventListener("mouseenter", () => clearTimeout(timeoutIdCareer));
careerWrapper.addEventListener("mouseleave", careerAutoPlay);
