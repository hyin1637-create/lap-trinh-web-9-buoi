<?php
$hoTen = "Phạm Thị Hải Yến";
$maSinhVien = "225002061";
$lop = "Lớp CNTTD2025B";
$truong = "Trường Đại học Thủ đô Hà Nội";
$gioiThieu = "Sinh viên ngành Công nghệ thông tin, đang thực hành lập trình web với PHP và MySQL.";

$duAn = [
    [
        "ten" => "Dự án Lập trình Web (PHP & MySQL)",
        "vai_tro" => "Thực hiện cá nhân",
        "cong_nghe" => "HTML, CSS, PHP, MySQL",
        "mo_ta" => "Xây dựng các bài thực hành 9 buổi và trang giới thiệu about.php."
    ],
    [
        "ten" => "Hệ thống Quản lý Website tin tức",
        "vai_tro" => "Thành viên nhóm",
        "cong_nghe" => "Java, SQL",
        "mo_ta" => "Lập trình website tin tức/blog có trang quản trị."
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu - <?php echo htmlspecialchars($hoTen); ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 0 15px; line-height: 1.6; }
        .box { border: 1px solid #ddd; border-radius: 8px; padding: 15px; margin-bottom: 15px; background: #fafafa; }
    </style>
</head>
<body>
    <h1>Giới thiệu bản thân</h1>
    <div class="box">
        <p><strong>Họ và tên:</strong> <?php echo htmlspecialchars($hoTen); ?></p>
        <p><strong>Mã sinh viên / Lớp:</strong> <?php echo htmlspecialchars($maSinhVien . " - " . $lop); ?></p>
        <p><strong>Trường:</strong> <?php echo htmlspecialchars($truong); ?></p>
        <p><strong>Giới thiệu:</strong> <?php echo htmlspecialchars($gioiThieu); ?></p>
    </div>

    <h2>Các dự án đã làm</h2>
    <?php foreach ($duAn as $proj): ?>
        <div class="box">
            <h3><?php echo htmlspecialchars($proj["ten"]); ?></h3>
            <p><strong>Vai trò:</strong> <?php echo htmlspecialchars($proj["vai_tro"]); ?> | <strong>Công nghệ:</strong> <?php echo htmlspecialchars($proj["cong_nghe"]); ?></p>
            <p><?php echo htmlspecialchars($proj["mo_ta"]); ?></p>
        </div>
    <?php endforeach; ?>
</body>
</html>
