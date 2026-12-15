<?php
$name = "Nguyễn Ngọc Khánh";
$studentId = "225002004";
$class = "CNTT D2025A";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu bản thân</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            color: #334155;
        }

        header {
            background: #1e40af;
            color: white;
            text-align: center;
            padding: 45px 20px;
        }

        .container {
            max-width: 850px;
            margin: 30px auto;
            padding: 0 20px;
        }

        section {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px #0001;
        }

        h2 {
            color: #1e40af;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 12px;
        }

        p, li {
            line-height: 1.8;
        }

        .project {
            background: #eff6ff;
            border-left: 4px solid #2563eb;
            padding: 20px;
            border-radius: 8px;
        }

        a {
            color: #2563eb;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: #1e293b;
            color: white;
        }
    </style>
</head>

<body>

<header>
    <h1><?= htmlspecialchars($name) ?></h1>
    <p>Sinh viên | Lập trình Web</p>
</header>

<div class="container">

    <section>
        <h2>Thông tin cá nhân</h2>
        <p>Họ và tên: <?= htmlspecialchars($name) ?></p>
        <p>Mã sinh viên: <?= htmlspecialchars($studentId) ?></p>
        <p>Lớp: <?= htmlspecialchars($class) ?></p>
        <p>GitHub:
            <a href="https://github.com/ngockhanhjr000-cmd">
                ngockhanhjr000-cmd
            </a>
        </p>
    </section>

    <section>
        <h2>Giới thiệu bản thân</h2>
        <p>
            Tôi là sinh viên đang học môn Lập trình Web.
            Tôi mong muốn nâng cao kiến thức và kỹ năng
            lập trình, thiết kế website và xây dựng
            các ứng dụng phục vụ nhu cầu thực tế.
        </p>
    </section>

    <section>
        <h2>Kỹ năng đang học</h2>
        <ul>
            <li>HTML5 và CSS</li>
            <li>JavaScript</li>
            <li>PHP và MySQL</li>
            <li>Git và GitHub</li>
            <li>Mô hình MVC</li>
        </ul>
    </section>

    <section>
        <h2>Dự án cá nhân và nhóm</h2>

        <div class="project">
            <h3>Hệ thống quản lý thư viện mini</h3>
            <p>Trạng thái: Đang thực hiện.</p>
            <p>
                Website hỗ trợ quản lý sách, độc giả
                và quy trình mượn - trả sách.
            </p>

            <h4>5 chức năng chính:</h4>
            <ol>
                <li>Quản lý tài khoản và phân quyền.</li>
                <li>Quản lý sách, danh mục và bản sao.</li>
                <li>Tra cứu và tìm kiếm sách.</li>
                <li>Quản lý mượn - trả sách.</li>
                <li>Thống kê và báo cáo.</li>
            </ol>

            <p>Công nghệ: PHP, MySQL, PDO và MVC.</p>
        </div>
    </section>

</div>

<footer>
    &copy; <?= date("Y") ?> -
    <?= htmlspecialchars($name) ?>
    | Bài tập thực hành Lập trình Web
</footer>

</body>
</html>
