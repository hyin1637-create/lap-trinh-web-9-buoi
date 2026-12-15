<?php
$name = $_GET['name'] ?? 'Hải Yến';
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Thực hành 2 - PHP</title>
</head>
<body>
    <h1>Xin chào, <?= $name ?>!</h1>
</body>
</html>
