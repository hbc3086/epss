$(function(){

    var swiper = new Swiper(".mySwiper", {
		speed: 1500,
        initialSlide: 0,
        slidesPerView: 1,
        loop:true,
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        pagination: {
          el: ".swiper-pagination",
		  clickable:true,
        },
		autoplay: {
		   delay: 4000,
		 },
	    
      });

      var swiper = new Swiper(".business_Swiper", {
        initialSlide: 0,
        slidesPerView: 1,
        cssMode: true,
        loop:true,
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        pagination: {
          el: ".swiper-pagination",
        },
        mousewheel: true,
        keyboard: true,
      });

      var swiper = new Swiper(".certification_swiper", {
        initialSlide: 0,
        slidesPerView:4,
        loop:true,
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
      });

      var swiper = new Swiper(".partnership_swiper", {
        initialSlide: 0,
        slidesPerView:8,
        spaceBetween: 30,
        loop:true,
        loopFillGroupWithBlank: true,
        navigation: {
          nextEl: ".partnership_swiper_btn_next",
          prevEl: ".partnership_swiper_btn_prev",
        },
		autoplay: {
		   delay: 4000,
		 },
  		speed: 1000,
      });

      $(".popup_btn1").click(function(e){
        e.preventDefault();
        $(".close").fadeIn()
        $(".popup1").fadeIn()
        $(".popup_bg").fadeIn()
    })
      $(".popup_btn2").click(function(e){
        e.preventDefault();
        $(".close").fadeIn()
        $(".popup2").fadeIn()
        $(".popup_bg").fadeIn()
    })
      $(".popup_btn3").click(function(e){
        e.preventDefault();
        $(".close").fadeIn()
        $(".popup3").fadeIn()
        $(".popup_bg").fadeIn()
    })
      $(".popup_btn4").click(function(e){
        e.preventDefault();
        $(".close").fadeIn()
        $(".popup4").fadeIn()
        $(".popup_bg").fadeIn()
    })
      $(".popup_btn5").click(function(e){
        e.preventDefault();
        $(".close").fadeIn()
        $(".popup5").fadeIn()
        $(".popup_bg").fadeIn()
    })
      $(".defense1").click(function(e){
        e.preventDefault();
        $(".close").fadeIn()
        $(".popup6").fadeIn()
        $(".popup_bg").fadeIn()
    })
      $(".defense2").click(function(e){
        e.preventDefault();
        $(".close").fadeIn()
        $(".popup7").fadeIn()
        $(".popup_bg").fadeIn()
    })
      $(".defense3").click(function(e){
        e.preventDefault();
        $(".close").fadeIn()
        $(".popup8").fadeIn()
        $(".popup_bg").fadeIn()
    })

    $(".close").click(function(e){
      e.preventDefault();
	  $(".popup_img .pop_img_wrap").animate({scrollTop:0}, 0);
      $(".close").fadeOut()
      $(".popup1").fadeOut()
      $(".popup2").fadeOut()
      $(".popup3").fadeOut()
      $(".popup4").fadeOut()
      $(".popup5").fadeOut()
      $(".popup6").fadeOut()
      $(".popup7").fadeOut()
      $(".popup8").fadeOut()
      $(".popup_bg").fadeOut()
	  
  })





})