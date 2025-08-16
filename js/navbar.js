
let lastScrollTop = 0;
const navbar = document.getElementById("navbar");

window.addEventListener("scroll", function () {
    let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

    if (scrollTop > lastScrollTop && scrollTop > 50) {
        navbar.classList.add("hidden"); // إخفاء عند الهبوط
    } else {
        navbar.classList.remove("hidden"); // إظهار عند الصعود
    }

    lastScrollTop = scrollTop;
});
