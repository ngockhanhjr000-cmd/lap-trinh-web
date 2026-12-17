
<?php
// Khởi tạo mảng gồm 5 sinh viên
$sinhvien = [
    ["name" => "Nguyễn Ngọc Khánh", "class" => "CNTT1",
     "A11" => 7, "A12" => 9, "A2" => 8],

    ["name" => "Trịnh Thị Tuyết Nga", "class" => "CNTT1",
     "A11" => 9, "A12" => 9, "A2" => 9],

    ["name" => "Trần Thị Liễu", "class" => "CNTT1",
     "A11" => 8, "A12" => 8, "A2" => 8],

    ["name" => "Nguyễn Thị Dịu Hiền", "class" => "CNTT1",
     "A11" => 9, "A12" => 8, "A2" => 9],

    ["name" => "Nguyễn Văn Nam", "class" => "CNTT2",
     "A11" => 4, "A12" => 5, "A2" => 4]
];

// Hàm tính điểm tổng kết
function tinhDiem($A11, $A12, $A2) {
    return ($A11 * 30 + $A12 * 30 + $A2 * 40) / 100;
}

// Hàm phân loại sinh viên
function phanLoai($diem) {
    if ($diem >= 8) {
        return "Giỏi";
    } elseif ($diem >= 6.5) {
        return "Khá";
    } elseif ($diem >= 5) {
        return "Trung bình";
    } else {
        return "Yếu";
    }
}

// Hàm kiểm tra điểm hợp lệ
function kiemTraDiem($diem) {
    return is_numeric($diem) && $diem >= 0 && $diem <= 10;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 20px auto; padding: 0 15px; font-size: 14px; }
        h2 { font-size: 20px; margin: 16px 0 10px; }
        h3 { font-size: 16px; margin: 12px 0 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 7px 10px; text-align: center; }
        th { background: #e9eef5; }
        td:nth-child(2) { text-align: left; }
        form { display: flex; flex-wrap: wrap; gap: 10px 16px; align-items: end; }
        label { display: flex; flex-direction: column; gap: 5px; }
        input { padding: 6px; box-sizing: border-box; }
        input[type=number] { width: 90px; }
        input[type=text] { width: 190px; }
        input[name=class] { width: 100px; }
        input[type=submit], input[type=reset] { cursor: pointer; }
    </style>
</head>
<body>

<h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>STT</th>
        <th>Họ và tên</th>
        <th>Lớp</th>
        <th>A11 (30%)</th>
        <th>A12 (30%)</th>
        <th>A2 (40%)</th>
        <th>Điểm tổng kết</th>
        <th>Phân loại</th>
    </tr>

    <?php
    $stt = 1;

    foreach ($sinhvien as $sv) {
        $diem = tinhDiem($sv["A11"], $sv["A12"], $sv["A2"]);

        echo "<tr>";
        echo "<td>" . $stt++ . "</td>";
        echo "<td>" . $sv["name"] . "</td>";
        echo "<td>" . $sv["class"] . "</td>";
        echo "<td>" . $sv["A11"] . "</td>";
        echo "<td>" . $sv["A12"] . "</td>";
        echo "<td>" . $sv["A2"] . "</td>";
        echo "<td>" . number_format($diem, 2) . "</td>";
        echo "<td>" . phanLoai($diem) . "</td>";
        echo "</tr>";
    }
    ?>
</table>

<h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>

<form method="POST">
    <label>Họ và tên
        <input type="text" name="name" required>
    </label>
    <label>Lớp
        <input type="text" name="class" required>
    </label>
    <label>Điểm A11
        <input type="number" name="A11" min="0" max="10" step="0.01" required>
    </label>
    <label>Điểm A12
        <input type="number" name="A12" min="0" max="10" step="0.01" required>
    </label>
    <label>Điểm A2
        <input type="number" name="A2" min="0" max="10" step="0.01" required>
    </label>
    <input type="submit" name="submit" value="Tính điểm">
    <button type="button"
        onclick="window.location.href='btbuoi2.php'">
    Nhập lại
</button>
</button>
</form>

<?php
// Xử lý dữ liệu khi người dùng gửi form
if (isset($_POST["submit"])) {
    $name = trim($_POST["name"] ?? "");
    $class = trim($_POST["class"] ?? "");
    $A11 = $_POST["A11"] ?? "";
    $A12 = $_POST["A12"] ?? "";
    $A2 = $_POST["A2"] ?? "";

    // Validate dữ liệu
    if ($name == "" || $class == "") {
        echo "<p style='color:red'>
              Họ tên và lớp không được để trống!
              </p>";
    } elseif (!kiemTraDiem($A11) ||
              !kiemTraDiem($A12) ||
              !kiemTraDiem($A2)) {
        echo "<p style='color:red'>
              Điểm phải là số từ 0 đến 10!
              </p>";
    } else {
        $diem = tinhDiem($A11, $A12, $A2);

        echo "<h3>Kết quả sinh viên</h3>";
        echo "Họ và tên: " . htmlspecialchars($name) . "<br>";
        echo "Điểm tổng kết: " . number_format($diem, 2) . "<br>";
        echo "Phân loại: " . phanLoai($diem);
    }
}
?>

</body>
</html>
