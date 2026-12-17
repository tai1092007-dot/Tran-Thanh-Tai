<?php
header('Content-Type: text/html; charset=utf-8');

$hoTen = "Trần Thành Tài";
$truong = "Trường Đại học Thủ đô Hà Nội (HNMU)";
$nganh = "Công nghệ thông tin";
$gioiThieu = "Sinh viên năm hai chuyên ngành Công nghệ thông tin, quan tâm đến phát triển web, phần mềm ứng dụng và cơ sở dữ liệu.";

$duAn = [
    [
        "ten" => "HỆ THỐNG QUẢN LÝ PHÒNG THỰC HÀNH VÀ THIẾT BỊ",
        "cong_nghe" => "SQL,PHP,....",
        "mo_ta" => "https://github.com/tai1092007-dot/BaiTapLon-CD4-He-Thong-Quan-Ly-Phong-Thuc-Hanh-Va-Thiet-Bi.git"
    ],
    [
        "ten" => "Phần Mềm Quản Lý Câu Lạc Bộ Thể Thao",
        "cong_nghe" => "Java Swing, JDBC, SQL Server",
        "mo_ta" => "Quản lý hội viên, lịch tập luyện, tìm kiếm, thống kê và sao lưu dữ liệu."
    ],
    [
        "ten" => "Hệ Thống Quản Lý Giao Hàng & Tìm Đường",
        "cong_nghe" => "C/C++",
        "mo_ta" => "Ứng dụng cấu trúc dữ liệu và giải thuật (Danh sách liên kết, Cây tìm kiếm nhị phân, Dijkstra) để quản lý đơn hàng."
    ],
    [
        "ten" => "Mô Hình Nhà Kính Thông Minh Mini",
        "cong_nghe" => "Arduino Uno R3, Cảm biến độ ẩm, LCD1602",
        "mo_ta" => "Tự động đo độ ẩm đất và điều khiển bơm tưới theo thời gian thực."
    ],    
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu - <?php echo $hoTen; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 750px;
            margin: 40px auto;
            padding: 0 20px;
            line-height: 1.6;
            color: #222;
        }
        h1 { margin-bottom: 5px; }
        h2 {
            margin-top: 30px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }
        .project { margin-bottom: 18px; }
        .project strong { font-size: 16px; }
        .tech { color: #555; font-size: 14px; }
    </style>
</head>
<body>

    <h1><?php echo $hoTen; ?></h1>
    <p><?php echo $nganh; ?> - <?php echo $truong; ?></p>

    <h2>Giới thiệu bản thân</h2>
    <p><?php echo $gioiThieu; ?></p>

    <h2>Các dự án đã làm</h2>
    <?php foreach ($duAn as $da): ?>
        <div class="project">
            <strong><?php echo $da["ten"]; ?></strong>
            <div class="tech">Công nghệ: <?php echo $da["cong_nghe"]; ?></div>
            <div><?php echo $da["mo_ta"]; ?></div>
        </div>
    <?php endforeach; ?>

</body>
</html>