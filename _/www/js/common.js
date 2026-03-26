$(document).ready(function(){
	$('nav>ul>li').on('mouseover', function(){
		$(this).find('ul').addClass('on');
		$("#header").addClass("on");
	});
	$('nav>ul>li').on('mouseout', function(){
		$(this).find('ul').removeClass('on');
		$("#header").removeClass("on");
	});
	$('.m_menu').click(function(event){
		event.preventDefault();
		$(".hd_right").toggleClass("on");
	});
	

	$(".depth1, .depth2, .depth3").click(function(){
		$(this).find("ul").slideToggle();
	});
	$(".depth1").click(function(){
		$(".depth2").find("ul").slideUp();
	});
	$(".depth2").click(function(){
		$(".depth1").find("ul").slideUp();
	});

	var depth1_t = $(".sub_bn1").text();
	var depth2_t = $(".sub_con h3.tit").text();	
	if(depth2_t =="카탈로그ㆍ사용설명서"){
		depth2_t ="다운로드";
	}else if(depth2_t =="도면 자료"){
		depth2_t ="다운로드";
	}else if(depth2_t =="GUIDE VIDEO"){
		depth2_t ="동영상";
	}else if(depth2_t =="제품 비교하기"){
		depth2_t ="제품찾기";
	}
	$(".depth1 span a").text(depth1_t);
	$(".depth2 span a").text(depth2_t);
	$(".depth1 span a, .depth2 span a, .depth3 span a").click(function(event){
		event.preventDefault();
	});
	/*$(window).scroll(function(){	
		var body_po = $("html,body").scrollTop();
		if(body_po > 0){
			$("#header").css("background-color","#000");
		}else{
			$("#header").css("background-color","transparent");
		}
	})*/
	$(".hamburger").click(function(){
		$(".hamburger").toggleClass("active");
		$("#nav").toggleClass("active");
	});
	$("#nav>ul>li>a").click(function(event){
		event.preventDefault();
	});
	if($(window).width() < 1100){
			$("#nav>ul>li").click(function(){
			$("#nav>ul>li>ul").hide();
			$(this).find("ul").show();
		});			
	}
	$(window).resize(function(){
		if($(window).width() < 1100){
				$("#nav>ul>li").click(function(){
				$("#nav>ul>li>ul").hide();
				$(this).find("ul").show();
			});			
		}else{
			$("#nav>ul>li>ul").show();
		}
	});
});

