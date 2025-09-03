
document.addEventListener('DOMContentLoaded', function () {
    const splideLogos = document.getElementById("splidelogos");
    if (splideLogos) {
        var splidelogosInit = new Splide(splideLogos, {
            perPage: 7,
            perMove: 1,
            type: "loop",
            gap: "1rem",
            arrows: true,
            autoplay: true,
            breakpoints: {
                500: { perPage: 2.5 },
                640: { perPage: 2.5 },
                768: { perPage: 3 },
                1024: { perPage: 4 },
                1536: { perPage: 5 },
            },
        });

        splidelogosInit.mount();
    }

});

// FUNCIONAMENTO DO MENU
var buttonMenuMobile = document.getElementById("mobile-menu-hamburger");
var buttonMenu = document.getElementById("header-bar-mobile-close");
var headerBarMobile = document.getElementById('header-bar-mobile');
function toggleMenu () {
    document.querySelector('.hamburger').classList.toggle('is-active');
    headerBarMobile.classList.toggle('-right-full');
    headerBarMobile.classList.toggle('right-0');
}
if (buttonMenuMobile) {
    buttonMenuMobile.addEventListener('click', function () {
        toggleMenu();
    });
}
if (buttonMenu) {
    buttonMenu.addEventListener('click', function () {
        toggleMenu();
    });
}if (headerBarMobile) {
    headerBarMobile.addEventListener('click', function () {
        toggleMenu();
    });
}

