// LOADER
window.addEventListener("load", () => {
    const loader = document.querySelector(".loader");
    if (loader) loader.style.display = "none";
});

// FLASH AUTO HIDE
setTimeout(() => {
    document.querySelectorAll(".flash").forEach(el => {
        el.style.opacity = "0";
        setTimeout(() => el.remove(), 300);
    });
}, 4000);

// MOBILE MENU
const menuToggle = document.querySelector(".menu-toggle");
const navLinks = document.querySelector(".nav-links");

if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", () => {
        navLinks.classList.toggle("active");
    });
}

// ANIMASI SCROLL
const cards = document.querySelectorAll(
    ".menu-card, .testi-card, .lokasi-card"
);

window.addEventListener("scroll", () => {

    cards.forEach(card => {

        let cardTop = card.getBoundingClientRect().top;

        if(cardTop < window.innerHeight - 100){
            card.classList.add("show");
        }

    });

});

// FLOATING WA EFFECT
const floatingWA = document.querySelector(".floating-wa");

if (floatingWA) {
    window.addEventListener("scroll", function () {
        floatingWA.style.bottom = window.scrollY > 100 ? "25px" : "20px";
    });
}