<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

// add_stylesheet('css 구문', 출력순서); 숫자가 작을 수록 먼저 출력됨
add_stylesheet('<link rel="stylesheet" href="'.$board_skin_url.'/style.css">', 0);
//add_javascript(G5_POSTCODE_JS, 0); //다음 주소 js
// 주소입력
$wr_1 = explode('|',$write['wr_1']);
$wr_zip  = $wr_1[0];
$wr_addr1  = $wr_1[1];
$wr_addr2  = $wr_1[2];
$wr_addr3  = $wr_1[3];
$wr_addr_jibeon  = $wr_1[4];

//$is_req_addr = (isset($boset['req_addr']) && $boset['req_addr']) ? true : false; //주소 필수,선택
//list($write['wr_zip'], $write['wr_addr1'], $write['wr_addr2'], $write['wr_addr3'], $write['wr_addr_jibeon']) = explode('|', $write['wr_1']);
?>
<script src="https://t1.daumcdn.net/mapjsapi/bundle/postcode/prod/postcode.v2.js"></script>

<section id="bo_w">
    <h2 class="sound_only"><?php echo $g5['title'] ?></h2>
    <!-- 게시물 작성/수정 시작 { -->
    <form name="fwrite" id="fwrite" action="<?php echo $action_url ?>" onsubmit="return fwrite_submit(this);" method="post" enctype="multipart/form-data" autocomplete="off" style="width:<?php echo $width; ?>">
    <input type="hidden" name="uid" value="<?php echo get_uniqid(); ?>">
    <input type="hidden" name="w" value="<?php echo $w ?>">
    <input type="hidden" name="bo_table" value="<?php echo $bo_table ?>">
    <input type="hidden" name="wr_id" value="<?php echo $wr_id ?>">
    <input type="hidden" name="sca" value="<?php echo $sca ?>">
    <input type="hidden" name="sfl" value="<?php echo $sfl ?>">
    <input type="hidden" name="stx" value="<?php echo $stx ?>">
    <input type="hidden" name="spt" value="<?php echo $spt ?>">
    <input type="hidden" name="sst" value="<?php echo $sst ?>">
    <input type="hidden" name="sod" value="<?php echo $sod ?>">
    <input type="hidden" name="page" value="<?php echo $page ?>">

    <?php
    $option = '';
    $option_hidden = '';
    if ($is_notice || $is_html || $is_secret || $is_mail) {
        $option = '';
        if ($is_notice) {
            $option .= "\n".'<input type="checkbox" id="notice" name="notice" value="1" '.$notice_checked.'>'."\n".'<label for="notice">공지</label>';
        }

        if ($is_html) {
            if ($is_dhtml_editor) {
                $option_hidden .= '<input type="hidden" value="html1" name="html">';
            } else {
                $option .= "\n".'<input type="checkbox" id="html" name="html" onclick="html_auto_br(this);" value="'.$html_value.'" '.$html_checked.'>'."\n".'<label for="html">HTML</label>';
            }
        }

        if ($is_secret) {
            if ($is_admin || $is_secret==1) {
                $option .= "\n".'<input type="checkbox" id="secret" name="secret" value="secret" '.$secret_checked.'>'."\n".'<label for="secret">비밀글</label>';
            } else {
                $option_hidden .= '<input type="hidden" name="secret" value="secret">';
            }
        }

        if ($is_mail) {
            $option .= "\n".'<input type="checkbox" id="mail" name="mail" value="mail" '.$recv_email_checked.'>'."\n".'<label for="mail">답변메일받기</label>';
        }
    }

    echo $option_hidden;
    ?>

<!--     <?php if ($is_category) { ?>
    <div class="bo_w_select write_div">
        <label for="ca_name"  class="sound_only">분류<strong>필수</strong></label>
        <select name="ca_name" id="ca_name" required>
            <option value="">분류를 선택하세요</option>
            <?php echo $category_option ?>
        </select>
    </div>
    <?php } ?> -->
	
	<div class="privacyBox">
		<div class="privacyTxt">
			<p>
			현대파워시스템(주) 개인정보보호법에 따라 이용자의 개인정보 보호 및 권익을 보호하고 개인정보와 관련한 이용자의 고충을 원활하게 처리할 수 있도록 다음과 같은 처리방침을 두고 있습니다. <br>
			현대파워시스템(주)은 개인정보처리방침을 개정하는 경우 웹사이트 공지사항(또는 개별공지)을 통하여 공지할 것입니다.<br>
			<br>
			<b>1. 개인정보의 수집 및 이용 목적</b><br>
			- 맞춤 서비스 제공을 위해  견적요청 관련 정보 수집<br><br>
			<b>2. 개인정보 수집 항목</b><br>
			- 이름, 연락처, 주소, 이메일, 문의내용<br><br>
			<b>3. 개인정보 보유, 이용 기간</b><br>
			- 원칙적으로 개인정보 수집 및 이용목적이 달성된 후에 해당 정보를 지체없이 파기합니다.</p>
		</div>
		<fieldset class="fregister_agree">
            <label for="agree21">개인정보처리방침안내의 내용에 동의합니다.</label>
            <input type="checkbox" name="agree2" value="1" id="agree21" required class="required">
        </fieldset>
	</div>

    <div class="bo_w_info write_div border-top">
		<dl class="contactDl contactDlHalf">
			<dt>회사명</dt>
			<dd>
				<label for="wr_subject" class="sound_only">회사명<strong>필수</strong></label>
				<input type="text" name="wr_subject" value="<?php echo $subject ?>" id="wr_subject" required class="frm_input required" placeholder="회사명">
			</dd>
		</dl>
	</div>
	<div class="bo_w_info write_div">
		<dl class="contactDl contactDlHalf">
			<dt>담당자명</dt>
			<dd>
				<label for="wr_name" class="sound_only">담당자명<strong>필수</strong></label>
				<input type="text" name="wr_name" value="<?php echo $name ?>" id="wr_name" required class="frm_input required" placeholder="담당자명">
			</dd>
		</dl>
	</div>		
	<div class="bo_w_info write_div">
		<dl class="contactDl contactDlHalf">
			<dt>연락처</dt>
			<dd>
				<label for="wr_1" class="sound_only">연락처<strong>필수</strong></label>
				<input type="text" name="wr_1" value="<?php echo $write[wr_1] ?>" id="wr_1" required class="frm_input required" placeholder="연락처">
			</dd>
		</dl>
	</div>		
	<div class="bo_w_info write_div">
		<dl class="contactDl">
			<dt>이메일</dt>
			<dd>
				<label for="wr_email" class="sound_only">이메일</label>
				<input type="text" name="wr_email" value="<?php echo $email ?>" required id="wr_email "  class="frm_input email required" placeholder="이메일">
			</dd>
		</dl>
	</div>
	<div class="bo_w_info write_div">
		<dl class="contactDl">
			<dt>내용</dt>
			<dd>
				<label for="content" class="sound_only">내용</label>
				<div id="autosave_wrapper" class="write_div">
				<textarea type="text" name="wr_content" value="<?php echo $wr_content ?>" id="wr_content" required  size="50" class="required" maxlength="255" placeholder="내용"></textarea>
				</div> 
			</dd>
		</dl>
	</div>
	<?php if ($is_use_captcha) { //자동등록방지  ?>
	<div class="bo_w_info write_div">
		<dl class="contactDl">
			<dt>자동등록방지</dt>
			<dd>
				<label for="content" class="sound_only">자동등록방지</label>
				<div  class="write_div">
				 <?php echo $captcha_html ?>
				</div> 
			</dd>
		</dl>
	</div>
    <?php } ?>
	<div class="bo_w_info write_div border-top">
		<dl>
			<dt></dt>
			<dd></dd>
		</dl>
	</div>


    <div class="btn_confirm write_div">
        <input type="submit" value="접수완료" id="btn_submit" accesskey="s" class="btn_submit btn">
    </div>
    </form>

    <script>
    <?php if($write_min || $write_max) { ?>
    // 글자수 제한
    var char_min = parseInt(<?php echo $write_min; ?>); // 최소
    var char_max = parseInt(<?php echo $write_max; ?>); // 최대
    check_byte("wr_content", "char_count");

    $(function() {
        $("#wr_content").on("keyup", function() {
            check_byte("wr_content", "char_count");
        });
    });

    <?php } ?>
    function html_auto_br(obj)
    {
        if (obj.checked) {
            result = confirm("자동 줄바꿈을 하시겠습니까?\n\n자동 줄바꿈은 게시물 내용중 줄바뀐 곳을<br>태그로 변환하는 기능입니다.");
            if (result)
                obj.value = "html2";
            else
                obj.value = "html1";
        }
        else
            obj.value = "";
    }

    function fwrite_submit(f)
    {
        <?php echo $editor_js; // 에디터 사용시 자바스크립트에서 내용을 폼필드로 넣어주며 내용이 입력되었는지 검사함   ?>

        var subject = "";
        var content = "";
        $.ajax({
            url: g5_bbs_url+"/ajax.filter.php",
            type: "POST",
            data: {
                "subject": f.wr_subject.value,
                "content": f.wr_content.value
            },
            dataType: "json",
            async: false,
            cache: false,
            success: function(data, textStatus) {
                subject = data.subject;
                content = data.content;
            }
        });

        if (subject) {
            alert("제목에 금지단어('"+subject+"')가 포함되어있습니다");
            f.wr_subject.focus();
            return false;
        }

        if (content) {
            alert("내용에 금지단어('"+content+"')가 포함되어있습니다");
            if (typeof(ed_wr_content) != "undefined")
                ed_wr_content.returnFalse();
            else
                f.wr_content.focus();
            return false;
        }

        if (document.getElementById("char_count")) {
            if (char_min > 0 || char_max > 0) {
                var cnt = parseInt(check_byte("wr_content", "char_count"));
                if (char_min > 0 && char_min > cnt) {
                    alert("내용은 "+char_min+"글자 이상 쓰셔야 합니다.");
                    return false;
                }
                else if (char_max > 0 && char_max < cnt) {
                    alert("내용은 "+char_max+"글자 이하로 쓰셔야 합니다.");
                    return false;
                }
            }
        }

        <?php echo $captcha_js; // 캡챠 사용시 자바스크립트에서 입력된 캡챠를 검사함  ?>

        document.getElementById("btn_submit").disabled = "disabled";

        return true;
    }
    </script>
</section>
<!-- } 게시물 작성/수정 끝 -->