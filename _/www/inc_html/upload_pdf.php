<?php
include_once("../include/inc_head.php"); // 그누보드 기본 헤더 포함

if (!defined('_GNUBOARD_')) exit; // 그누보드 실행 환경 체크
if (!is_admin()) {
    echo "관리자만 접근할 수 있습니다.";
    exit;
}

// 파일 업로드 처리
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['pdf_file'])) {
    // 업로드된 파일 정보
    $uploaded_file = $_FILES['pdf_file']['tmp_name'];
    $file_name = $_FILES['pdf_file']['name'];

    // 업로드 디렉토리
    $upload_dir = '../pdf/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true); // 디렉토리 생성
    }

    // 파일 이름을 고유하게 바꾸기 위해 타임스탬프 추가
    $new_file_name = time() . '_' . basename($file_name);

    // 파일 이동
    $destination = $upload_dir . $new_file_name;
    if (move_uploaded_file($uploaded_file, $destination)) {
        echo "파일이 성공적으로 업로드되었습니다.";
        // 업로드 후 PDF 목록을 업데이트하여 표시
        header("Location: consulting.html"); // 업로드 후 페이지 새로 고침
        exit;
    } else {
        echo "파일 업로드 실패!";
    }
} else {
    echo "파일을 선택해 주세요.";
}
?>
