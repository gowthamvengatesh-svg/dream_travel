const animatedItems = document.querySelectorAll(".animate");

window.addEventListener("scroll", () => {
    animatedItems.forEach(item => {
        const pos = item.getBoundingClientRect().top;
        if (pos < window.innerHeight - 100) {
            item.classList.add("show");
        }
    });
});
const hero = document.querySelector(".hero");

const images = [
    "https://images.unsplash.com/photo-1507525428034-b723cf961d3e",
    "https://images.unsplash.com/photo-1501785888041-af3ef285b470",
    "https://images.unsplash.com/photo-1500530855697-b586d89ba3ee",
    "https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05"
];

let index = 0;

function changeBackground(){
    hero.style.backgroundImage = `url(${images[index]})`;
    index = (index + 1) % images.length;
}

changeBackground();               // first load
setInterval(changeBackground, 4000); // change every 4 seconds
