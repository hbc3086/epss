<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/tail.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    include_once(G5_THEME_SHOP_PATH.'/shop.tail.php');
    return;
}
?>


</div>
        </div><!-- inner -->
    </section>
<footer>
    <div class="inner">
        <div class="footer_wrap">
            <!-- <div>
                <img src="../images/main/footer_logo.png" alt="">
            </div> -->
            <div class="footer_text">
                <p class="footer_txt_top">EPSS Global</p>
                <p class="footer_txt">04783 서울시 성동구 아차산로 144 우영테크노센터 403호</p>
                <p class="footer_txt">TEL. 070-8656-8007&ensp;&ensp;FAX. 070-7500-7613&ensp;&ensp;<br>E-mail. admin@epssglobal.com</p>
                <p class="footer_txt footer_last">Copyright (c) EPSS Global. All rights reserved.</p>
            </div>
            <div style="width:100%;">
                <!-- <img src="../../images/main/footer_logo3.png" alt=""> -->
                <div class="custom-select">
                    <select>
                        <option value="EPSS 인도법인">EPSS 인도법인</option>
                        <option value="AISEN">AISEN</option>
                    </select>
                    <div class="select-styled">
                        <span>Family Site</span>
                        <i class="arrow"></i>
                    </div>
                    <ul class="select-options">
                        <li data-value="EPSS 인도법인">EPSS 인도법인</li>
                        <li data-value="AISEN">AISEN</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>



<?php
if(G5_DEVICE_BUTTON_DISPLAY && !G5_IS_MOBILE) { ?>
<?php
}

if ($config['cf_analytics']) {
    echo $config['cf_analytics'];
}
?>

<!-- } 하단 끝 -->

<script>
$(function() {
    // 폰트 리사이즈 쿠키있으면 실행
    font_resize("container", get_cookie("ck_font_resize_rmv_class"), get_cookie("ck_font_resize_add_class"));
});


const customSelect = document.querySelector(".custom-select");
    const selectStyled = customSelect.querySelector(".select-styled");
    const selectOptions = customSelect.querySelectorAll(".select-options li");

    selectStyled.addEventListener("click", function () {
      customSelect.classList.toggle("open");
    });

    selectOptions.forEach(option => {
      option.addEventListener("click", function () {
        const value = option.getAttribute("data-value");
        selectStyled.querySelector("span").textContent = option.textContent;
        customSelect.classList.remove("open");

        console.log(value);
      });
    });

    function togglePDFLinks() {
            const links = document.getElementById('pdf-links');
            links.classList.toggle('show'); // 클래스 토글
        }
</script>

<?php
include_once(G5_THEME_PATH."/tail.sub.php");