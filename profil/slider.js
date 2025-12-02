const slider = document.getElementById("slider");
let cards = document.querySelectorAll(".card");

let cardWidth = cards[0].offsetWidth + 20; // 20 = gap
let index = 3;
let isMoving = false;

// === Clone 3 di awal & 3 di akhir ===
function setupClones() {
    const first = [];
    const last = [];

    for (let i = 0; i < 3; i++) {
        first.push(cards[i].cloneNode(true));
        last.push(cards[cards.length - 1 - i].cloneNode(true));
    }

    last.reverse().forEach(n => slider.prepend(n));
    first.forEach(n => slider.append(n));
}

setupClones();
cards = document.querySelectorAll(".card");

slider.style.transform = `translateX(${-index * cardWidth}px)`;

// === NEXT ===
function next() {
    if (isMoving) return;
    isMoving = true;

    index++;
    slider.style.transition = "0.8s ease";
    slider.style.transform = `translateX(${-index * cardWidth}px)`;
}

// === PREV ===
function prev() {
    if (isMoving) return;
    isMoving = true;

    index--;
    slider.style.transition = ".8s ease";
    slider.style.transform = `translateX(${-index * cardWidth}px)`;
}

// === LOOPING TANPA DELAY ===
slider.addEventListener("transitionend", () => {
    if (index >= cards.length - 3) {
        slider.style.transition = "none";
        index = 3;
        slider.style.transform = `translateX(${-index * cardWidth}px)`;
    }

    if (index <= 2) {
        slider.style.transition = "none";
        index = cards.length - 4;
        slider.style.transform = `translateX(${-index * cardWidth}px)`;
    }

    isMoving = false;
});

// Tombol
document.getElementById("nextBtn").onclick = next;
document.getElementById("prevBtn").onclick = prev;

// Auto slide
setInterval(next, 3000);


