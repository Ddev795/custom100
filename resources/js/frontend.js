
// Hero Slider
var heroSwiper = new Swiper(".heroSwiper", {
  loop: true,
  pagination: { el: ".swiper-pagination", clickable: true },
  navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
  autoplay: { delay: 3000 }
});




// Insta Slider


 window.addEventListener('scroll', function() {
  const header = document.querySelector('.site-header');
  if (window.scrollY > 50) {
     header.classList.add('scrolled');
   } else {
    header.classList.remove('scrolled');
   }
 });
