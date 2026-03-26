<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/head.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    define('G5_IS_COMMUNITY_PAGE', true);
    include_once(G5_THEME_SHOP_PATH.'/shop.head.php');
    return;
}
include_once(G5_THEME_PATH.'/head.sub.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');


if($bo_table=="notice") {
  $sub = "4";
  $catagory = "미디어";
  $title = "공지사항";  
}else if($bo_table=="news") {
  $sub = "4";
  $catagory = "미디어";
  $title = "보도자료";
}else if($bo_table=="qa") {
  $sub = "5";
  $catagory = "고객센터";
  $title = "문의사항";
}else if($bo_table=="patent") {
    $sub = "4";
    $catagory = "회사소개";
    $title = "특허";
}else if($bo_table=="cert") {
    $sub = "4";
    $catagory = "회사소개";
    $title = "인증";
}else if($bo_table=="consult") {
    $sub = "4";
    $catagory = "사업영역";
    $title = "컨설팅";
}else {
  $sub = "5";
  $catagory = "MEMBER";
  $title = "MEMBER";
}


?>
<meta name="viewport" content="width=device-width, user-scalable=yes">
	<script src="../../js/jquery-1.8.3.min.js"></script>
    <script src="../../js/swiper.js"></script>
	<script src="../../js/common.js"></script>
    <script src="../../js/html5shiv.js"></script>
    <script src="../../js/fancybox/jquery.fancybox-1.3.4.pack.js"></script>
    <script src="../../js/fan.js"></script>
	

    <link rel="stylesheet" href="../../css/common.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="../../css/font.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="../../css/swiper.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="../../css/layout.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="../../css/company.css" type="text/css" media="screen" />
	<link rel="stylesheet" href="../../css/rnd_dev.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="../../css/responsive.css" type="text/css" media="screen" />
    <link rel="stylesheet" href="../../js/fancybox/jquery.fancybox-1.3.4.css" type="text/css" media="screen" />
    <link rel="shortcut icon" href="../../images/main/favicon.ico">
	<!-- <link rel="shortcut icon" href="../images/main/favicon.ico"> -->
</head>

<body>
<?php include("../../inc_html/inc_top_proc.php");?>
    <?php if($bo_table=="notice" || $bo_table=="news"){?>
        <div class="company_top_pic media">
            <div class="top_wrap">
                <h2><?=$catagory?></h2>
            </div>
        </div>
    <?php } elseif($bo_table=="qa"){?>
        <div class="company_top_pic qa">
            <div class="top_wrap">
                <h2><?=$catagory?></h2>
            </div>
        </div>
    <?php } elseif($bo_table=="patent"){?>
        <div class="company_top_pic">
            <div class="top_wrap">
                <h2><?=$catagory?></h2>
            </div>
        </div>
        <div class="tab_menu_wrap">
            <div class="inner">
                <ul>
                    <li>
                        <a href="../../inc_html/ceo_greeting.html">
                            CEO 인사말
                        </a>
                    </li>
                    <li>
                        <a href="../../inc_html/business_vision.html">
                            경영 비전
                        </a>
                    </li>
                    <li>
                        <a href="../../inc_html/history.html">
                            회사연혁
                        </a>
                    </li>
                    <li class="active">
                        <a href="../../epss/bbs/board.php?bo_table=patent">
                            핵심역량
                        </a>
                    </li>
                    <li class="last_tab">
                        <a href="../../inc_html/ci.html">
                            CI
                        </a>
                    </li>
                </ul>
            </div>
            <div class="inner cert">
                <ul>
                    <li class="active">
                        <a href="../../epss/bbs/board.php?bo_table=patent">특허</a>
                    </li>
                    <li>
                        <a href="../../epss/bbs/board.php?bo_table=cert">인증</a>
                    </li>
                </ul>
            </div>
        </div>
    <?php } elseif($bo_table=="cert"){?>
        <div class="company_top_pic">
            <div class="top_wrap">
                <h2><?=$catagory?></h2>
            </div>
        </div>
        <div class="tab_menu_wrap">
            <div class="inner">
                <ul>
                    <li>
                        <a href="../../inc_html/ceo_greeting.html">
                            CEO 인사말
                        </a>
                    </li>
                    <li>
                        <a href="../../inc_html/business_vision.html">
                            경영 비전
                        </a>
                    </li>
                    <li>
                        <a href="../../inc_html/history.html">
                            회사연혁
                        </a>
                    </li>
                    <li class="active">
                        <a href="../../epss/bbs/board.php?bo_table=patent">
                            핵심역량
                        </a>
                    </li>
                    <li class="last_tab">
                        <a href="../../inc_html/ci.html">
                            CI
                        </a>
                    </li>
                </ul>
            </div>
            <div class="inner cert">
                <ul>
                    <li>
                        <a href="../../epss/bbs/board.php?bo_table=patent">특허</a>
                    </li>
                    <li class="active">
                        <a href="../../epss/bbs/board.php?bo_table=cert">인증</a>
                    </li>
                </ul>
            </div>
        </div>
    <?php } elseif($bo_table=="consult"){?>
        <div class="rnd_top_pic">
            <div class="top_wrap">
                <h2><?=$catagory?></h2>
            </div>
        </div>
        <div class="tab_menu_wrap business">
        <div class="inner">
            <ul>
                <li>
                    <a href="../../inc_html/parts.html">
                        자동차 부품
                    </a>
                </li>
                <li>
                    <a href="../../inc_html/defense.html">
                        방산
                    </a>
                </li>
                <li class="active">
                    <a href="../../epss/bbs/board.php?bo_table=consult">
                        컨설팅
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <?php } ?>
    <section class="section_wrap">
        <div class="inner">
            <div class="title epss">
                <!-- <div><img src="../../images/main/title_top.png" alt=""></div> -->
                <h2><?=$title?></h2>
                