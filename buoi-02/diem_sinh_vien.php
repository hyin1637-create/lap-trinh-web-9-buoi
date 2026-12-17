<?php
function tinhDiemTongKet(float $a11, float $a12, float $a2): float {
    $tongKet = ($a11 * 0.3) + ($a12 * 0.3) + ($a2 * 0.4);
    return round($tongKet, 2);
}

function phanLoaiKetQua(float $diemTongKet): string {
    if ($diemTongKet >= 8.0) {
        return "Giỏi";
    } elseif ($diemTongKet >= 6.5) {
        return "Khá";
    } elseif ($diemTongKet >= 5.0) {
        return "Trung bình";
    } else {
        return "Yếu";
    }
}

$danhSachSinhVien = [
    [
        "name"  => "Phạm Thị Hải Yến",
        "class" => "CNTT1",
        "a11"   => 8.5,
        "a12"   => 8.0,
        "a2"    => 9.0
    ],
    [
        "name"  => "Nguyễn Minh Anh",
        "class" => "CNTT1",
        "a11"   => 7.0,
        "a12"   => 6.5,
        "a2"    => 7.5
    ],
    [
        "name"  => "Trần Quốc Bảo",
        "class" => "CNTT2",
        "a11"   => 5.5,
        "a12"   => 6.0,
        "a2"    => 5.0
    ],
    [
        "name"  => "Lê Thu Trang",
        "class" => "CNTT2",
        "a11"   => 9.0,
        "a12"   => 8.5,
        "a2"    => 8.5
    ],
    [
        "name"  => "Hoàng Văn Nam",
        "class" => "CNTT1",
        "a11"   => 4.0,
        "a12"   => 4.5,
        "a2"    => 4.0
    ]
];

$errors = [];
$formData = [
    "name"  => "",
    "class" => "",
    "a11"   => "",
    "a12"   => "",
    "a2"    => ""
];
$ketQuaNhap = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $formData["name"]  = trim($_POST["name"] ?? "");
    $formData["class"] = trim($_POST["class"] ?? "");
    $formData["a11"]   = trim($_POST["a11"] ?? "");
    $formData["a12"]   = trim($_POST["a12"] ?? "");
    $formData["a2"]    = trim($_POST["a2"] ?? "");


    if ($formData["name"] === "") {
        $errors[] = "Vui lòng nhập tên sinh viên.";
    }

    $diemFields = [
        "a11" => "Điểm A11",
        "a12" => "Điểm A12",
        "a2"  => "Điểm A2"
    ];

    foreach ($diemFields as $key => $label) {
        if ($formData[$key] === "") {
            $errors[] = "Vui lòng nhập {$label}.";
        } elseif (!is_numeric($formData[$key])) {
            $errors[] = "{$label} phải là một giá trị số.";
        } else {
            $val = (float)$formData[$key];
            if ($val < 0 || $val > 10) {
                $errors[] = "{$label} phải nằm trong khoảng từ 0 đến 10.";
            }
        }
    }
    if (empty($errors)) {
        $diemA11   = (float)$formData["a11"];
        $diemA12   = (float)$formData["a12"];
        $diemA2    = (float)$formData["a2"];
        $tongKet   = tinhDiemTongKet($diemA11, $diemA12, $diemA2);
        $xepLoai   = phanLoaiKetQua($tongKet);

        $ketQuaNhap = [
            "name"      => $formData["name"],
            "class"     => $formData["class"],
            "tong_ket"  => $tongKet,
            "xep_loai"  => $xepLoai
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên - PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 30px auto;
            padding: 0 16px;
            line-height: 1.5;
            color: #222;
        }
        h1, h2 {
            color: #1a4b84;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 28px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px 10px;
            text-align: center;
        }
        th {
            background-color: #f0f4f8;
        }
        td.left {
            text-align: left;
        }
        form {
            background: #f9fafb;
            border: 1px solid #ddd;
            padding: 18px;
            border-radius: 8px;
            max-width: 500px;
        }
        .form-group {
            margin-bottom: 12px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #bbb;
            border-radius: 4px;
        }
        button {
            background: #1a4b84;
            color: #fff;
            border: none;
            padding: 9px 16px;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background: #123661;
        }
        .error-box {
            background: #fdecea;
            border: 1px solid #f5c2c7;
            color: #842029;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            max-width: 500px;
        }
        .result-box {
            background: #e8f5e9;
            border: 1px solid #b7e4c7;
            color: #1b4332;
            padding: 14px;
            border-radius: 6px;
            margin-top: 16px;
            max-width: 500px;
        }
    </style>
</head>
<body>

    <h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Tên sinh viên</th>
                <th>Lớp</th>
                <th>Điểm A11 (30%)</th>
                <th>Điểm A12 (30%)</th>
                <th>Điểm A2 (40%)</th>
                <th>Điểm tổng kết</th>
                <th>Phân loại</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($danhSachSinhVien as $index => $sv): ?>
                <?php
                    $tk = tinhDiemTongKet($sv["a11"], $sv["a12"], $sv["a2"]);
                    $loai = phanLoaiKetQua($tk);
                ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td class="left"><?php echo htmlspecialchars($sv["name"]); ?></td>
                    <td><?php echo htmlspecialchars($sv["class"]); ?></td>
                    <td><?php echo htmlspecialchars((string)$sv["a11"]); ?></td>
                    <td><?php echo htmlspecialchars((string)$sv["a12"]); ?></td>
                    <td><?php echo htmlspecialchars((string)$sv["a2"]); ?></td>
                    <td><strong><?php echo number_format($tk, 2); ?></strong></td>
                    <td><?php echo htmlspecialchars($loai); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <strong>Lỗi dữ liệu nhập:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Tên sinh viên (*)</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($formData["name"]); ?>" placeholder="Ví dụ: Nguyễn Văn A">
        </div>

        <div class="form-group">
            <label for="class">Lớp</label>
            <input type="text" id="class" name="class" value="<?php echo htmlspecialchars($formData["class"]); ?>" placeholder="Ví dụ: CNTT1">
        </div>

        <div class="form-group">
            <label for="a11">Điểm A11 - 30% (0 - 10) (*)</label>
            <input type="text" step="0.01" min="0" max="10" id="a11" name="a11" value="<?php echo htmlspecialchars($formData["a11"]); ?>">
        </div>

        <div class="form-group">
            <label for="a12">Điểm A12 - 30% (0 - 10) (*)</label>
            <input type="text" step="0.01" min="0" max="10" id="a12" name="a12" value="<?php echo htmlspecialchars($formData["a12"]); ?>">
        </div>

        <div class="form-group">
            <label for="a2">Điểm A2 - 40% (0 - 10) (*)</label>
            <input type="text" step="0.01" min="0" max="10" id="a2" name="a2" value="<?php echo htmlspecialchars($formData["a2"]); ?>">
        </div>

        <button type="submit">Tính điểm &amp; Phân loại</button>
    </form>

    <?php if ($ketQuaNhap !== null): ?>
        <div class="result-box">
            <h3>Kết quả đánh giá sinh viên</h3>
            <p><strong>Tên sinh viên:</strong> <?php echo htmlspecialchars($ketQuaNhap["name"]); ?></p>
            <?php if ($ketQuaNhap["class"] !== ""): ?>
                <p><strong>Lớp:</strong> <?php echo htmlspecialchars($ketQuaNhap["class"]); ?></p>
            <?php endif; ?>
            <p><strong>Điểm tổng kết:</strong> <?php echo number_format($ketQuaNhap["tong_ket"], 2); ?></p>
            <p><strong>Phân loại:</strong> <?php echo htmlspecialchars($ketQuaNhap["xep_loai"]); ?></p>
        </div>
    <?php endif; ?>

</body>
</html>