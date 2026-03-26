<? include_once 'footer.php'; ?>

<a href="#" class="btn_gotop">
        <span class="glyphicon glyphicon-chevron-up">
            <i class="fa-solid fa-angle-up"></i>
        </span>
</a><!-- top 버튼 -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init(); //animation

    var swiper = new Swiper(".mySwiper", {
      loop: true,
      spaceBetween: 10,
      slidesPerView: 4,
      freeMode: true,
      direction: "vertical",
      watchSlidesProgress: true,
    });
    var swiper2 = new Swiper(".mySwiper2", {
      loop: true,
      spaceBetween: 10,
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      thumbs: {
        swiper: swiper
      },
    });


    var swiper = new Swiper('.tnp--slide', {
        effect: "slide",
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        loop: true, 
        slidesPerView: 5,
        spaceBetween: 30,
        slidesPerGroup: 1,
        navigation: { 
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
        1480: {
            slidesPerView: 5,
            slidesPerGroup: 1,
            spaceBetween: 30
        },
        1200: {
            slidesPerView: 3,
            slidesPerGroup: 1,
            spaceBetween: 20
        },
        660: {
            slidesPerView: 2,
            slidesPerGroup: 1,
            spaceBetween: 10
        },
        360: {
            slidesPerView: 1,
            slidesPerGroup: 1,
            spaceBetween: 10
        }
    }
    }); //인증서 슬라이드



    </script>
</body>
</html>