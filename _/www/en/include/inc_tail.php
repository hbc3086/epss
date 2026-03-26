<footer>
    <div class="inner">
        <div class="footer_wrap">
            <!-- <div>
                <img src="../images/main/footer_logo.png" alt="">
            </div> -->
            <div class="footer_text">
                <p class="footer_txt_top">EPSS Global</p>
                <p class="footer_txt">Room 403, 144, Achasan-ro, Seongdong-gu, Seoul, 04783, Republic of Korea</p>
                <p class="footer_txt">TEL. 070-8656-8007&ensp;&ensp;FAX. 070-7500-7613&ensp;&ensp;<br>E-mail. admin@epssglobal.com</p>
                <p class="footer_txt footer_last">Copyright (c) EPSS Global. All rights reserved.</p>
            </div>
            <div style="width:100%;">
                <!-- <img src="/images/main/footer_logo3.png" alt=""> -->
                <div class="custom-select">
                    <select>
                        <option value="EPSS GLOBAL INDIA">EPSS GLOBAL INDIA</option>
                        <option value="AISEN">AISEN</option>
                    </select>
                    <div class="select-styled">
                        <span>Family Site</span>
                        <i class="arrow"></i>
                    </div>
                    <ul class="select-options">
                        <li data-value="EPSS GLOBAL INDIA">EPSS GLOBAL INDIA</li>
                        <li data-value="AISEN">AISEN</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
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
</script>