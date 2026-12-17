<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang đầu tiênnnnnnnn neeee</title>
</head>
<body>
<?php
$name = $_GET['name'] ?? 'Nguyễn Ngọc Khánh';
$name = htmlspecialchars(trim((string) $name), ENT_QUOTES, 'UTF-8');

echo '<h1>Xin chào tên tớ là ' . $name . '!</h1>';
?>
</body>
</html>