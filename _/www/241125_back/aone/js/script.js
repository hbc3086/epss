

$(function(){
  // Scroll Button Script
  $(".btn-scrolldown").on("click",function(e){
    e.preventDefault();
    $('html, body').animate({scrollTop:$(this.hash).offset().top}, 1000);
  });

  // Header Animation Script
  $(window).scroll(function () {
		var nav = $('#header');
		if ($(this).scrollTop() > 80){
			nav.addClass("f-nav");
		} else {
			nav.removeClass("f-nav");
		}
		var value = 0
	});

  $("#open-nav").click(function () {
		$('#nav').animate({
			right:'0'
		}, 'slow');
		$('#close-nav').animate({
			right:'10'
		}, 'slow');
		$("body").append("<div class='black-bg'></div>");
        $('#nav').addClass('mo-click');
		//$(this).hide();
		//$("#nav-close").css('display','block');
	});

  $("#close-nav").click(function () {
		$('#nav').animate({
			right:'-210px'
		}, 'slow');
		$(this).animate({
			right:'-210px'
		}, 'slow');
		$('.black-bg').hide();
        $('#nav').removeClass('mo-click');
		//$(this).hide();
		//$("#nav-open").css('display','block');
	});

  $(document).ready(function() {
    $("#nav > li > a").on("click",function(e){
        //e.preventDefault();
        $('html, body').animate({scrollTop:$(this.hash).offset().top+40}, 1000);
        $('#nav.mo-click').animate({
			right:'-210px'
		}, 'slow');
		$("#close-nav").animate({
			right:'-210px'
		}, 'slow');
		$('.black-bg').hide();
        $('#nav.mo-click').removeClass('mo-click');
    });
  });

  //유튜브 반응형 선언
  resizeYoutube();
});
// #header

//리사이즈
$(window).resize(function(){
    //유튜브 반응형 선언
    resizeYoutube();
});
//유뷰트 반응형
function resizeYoutube(){ 
    $("iframe").each(function(){ 
        if( /^https?:\/\/www.youtube.com\/embed\//g.test($(this).attr("src")) ){ 
            $(this).css("width","100%"); 
            $(this).css("height",Math.ceil( parseInt($(this).css("width")) * 480 / 854 ) + "px");
        } 
    }); 
}
//top 버튼
$(window).scroll(function(){
	if ($(this).scrollTop() > 300){
		$('.btn_gotop').show();
	} else{
		$('.btn_gotop').hide();
	}
});
$('.btn_gotop').click(function(){
	$('html, body').animate({scrollTop:0},400);
	return false;
});

//tab menu
$(document).ready(function(){
    $(".tab_container > div").hide();
        $(".tab_container > div").hide();
        $(".tabBox1").show();

        $(".tabMenu > li").click(function(e){
            e.preventDefault();
        $(".tabMenu > li").removeClass("aa");
        $(this).addClass("aa");
        $(".tab_container > div").hide();
            var i = $(this).index();

        $(".tab_container > div").eq(i).fadeIn();
        });
});

//a 태그 막기
function preventClick(e){
	e.preventDefault()
}

  // #path
$(document).ready(function () {
    $(".depth1 > ul > li > a, .depth2 > ul > li > a").on("click", function (e) {
      e.preventDefault();
    });
    $(".depth1, .depth2").on("click", function () {
      $(this).find(".list").slideToggle();
    });
  });
