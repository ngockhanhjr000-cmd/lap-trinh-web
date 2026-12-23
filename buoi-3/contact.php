<?php
// Bài thực hành trên lớp 3.8 – Form liên hệ an toàn.
session_start();
header('Content-Type: text/html; charset=UTF-8');

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Đếm ký tự tiếng Việt bằng Unicode.
function length(string $value): int
{
    $count = preg_match_all('/./us', $value);
    return $count === false ? -1 : $count;
}

function readText(string $field, array &$errors): string
{
    $input = $_POST[$field] ?? '';
    if (!is_string($input)) {
        $errors[$field] = 'Dữ liệu không hợp lệ.';
        return '';
    }

    $input = trim($input);
    if (preg_match('//u', $input) !== 1 || strpos($input, "\0") !== false) {
        $errors[$field] = 'Dữ liệu chứa ký tự không hợp lệ.';
    }
    return $input;
}

function showError(array $errors, string $field): void
{
    if (isset($errors[$field])) {
        echo '<small class="error" role="alert">' . e($errors[$field]) . '</small>';
    }
}

$subjects = ['Hỗ trợ kỹ thuật', 'Góp ý', 'Hợp tác', 'Khác'];
$values = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
$errors = [];
$success = false;

if (!isset($_SESSION['contact_token'])) {
    $_SESSION['contact_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $default) {
        $values[$field] = readText($field, $errors);
    }

    // Kiểm tra token CSRF.
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['contact_token'], $token)) {
        $errors['form'] = 'Phiên biểu mẫu không hợp lệ hoặc dữ liệu gửi quá lớn. Vui lòng thử lại.';
    }

    // 1. Kiểm tra họ tên.
    if (!isset($errors['name'])) {
        if ($values['name'] === '') {
            $errors['name'] = 'Vui lòng nhập họ tên.';
        } elseif (length($values['name']) > 100) {
            $errors['name'] = 'Họ tên không được vượt quá 100 ký tự.';
        }
    }

    // 2. Kiểm tra email bằng filter_var.
    if (!isset($errors['email'])) {
        if ($values['email'] === '') {
            $errors['email'] = 'Vui lòng nhập email.';
        } elseif (strlen($values['email']) > 254 ||
                  !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng.';
        }
    }

    // 3. Kiểm tra chủ đề theo danh sách đã cho.
    if (!isset($errors['subject']) &&
        !in_array($values['subject'], $subjects, true)) {
        $errors['subject'] = 'Vui lòng chọn chủ đề hợp lệ.';
    }

    // 4. Nội dung không rỗng, dài từ 10 đến 500 ký tự.
    if (!isset($errors['message'])) {
        if ($values['message'] === '') {
            $errors['message'] = 'Vui lòng nhập nội dung liên hệ.';
        } elseif (length($values['message']) < 10 ||
                  length($values['message']) > 500) {
            $errors['message'] = 'Nội dung phải từ 10 đến 500 ký tự.';
        }
    }

    $success = count($errors) === 0;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form liên hệ – Buổi 3</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1f4f7;
            color: #25313a;
            font-family: Arial, sans-serif;
            font-size: 15px;
            line-height: 1.5;
        }

        main {
            width: min(100% - 32px, 570px);
            margin: 42px auto;
        }

        .card {
            background: #fff;
            padding: 32px;
            border: 1px solid #e1e6eb;
            border-radius: 12px;
            box-shadow: 0 5px 18px #233d5010;
        }

        h1 {
            text-align: center;
            color: #1c4d73;
            font-size: 29px;
            margin: 0 0 7px;
        }

        .intro {
            text-align: center;
            color: #68737c;
            margin: 0 0 26px;
            font-size: 14px;
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .required {
            color: #b54141;
        }

        input, select, textarea {
            font: inherit;
            display: block;
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cdd4da;
            border-radius: 6px;
            background: #fff;
            color: #25313a;
        }

        input:focus, select:focus, textarea:focus {
            outline: 2px solid #d5e6f3;
            border-color: #2372a9;
        }

        textarea {
            min-height: 116px;
            resize: vertical;
        }

        .help {
            display: block;
            margin-top: 6px;
            color: #65717b;
            font-size: 12px;
        }

        .invalid {
            border-color: #c94b4b;
            background: #fff5f5;
        }

        .error {
            display: block;
            margin-top: 6px;
            color: #b43c3c;
            font-size: 12px;
        }

        .submit {
            width: 100%;
            border: 0;
            background: #216da6;
            color: #fff;
            padding: 12px;
            border-radius: 6px;
            font: inherit;
            font-weight: bold;
            cursor: pointer;
        }

        .submit:hover {
            background: #195a8c;
        }

        .success {
            margin-bottom: 20px;
            border: 1px solid #b7d9be;
            background: #edf8ef;
            color: #215e35;
            border-radius: 7px;
            padding: 14px;
            overflow-wrap: anywhere;
        }

        .success p {
            margin: 6px 0;
        }

        .message-preview {
            white-space: pre-wrap;
        }

        .footer {
            text-align: center;
            color: #75818a;
            font-size: 12px;
            margin-top: 16px;
        }

        @media (max-width: 560px) {
            main { margin: 20px auto; }
            .card { padding: 23px; }
        }
    </style>
</head>
<body>
    <main>
        <section class="card">
            <h1>Liên hệ</h1>
            <p class="intro">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

            <?php if ($success): ?>
                <div class="success" role="status">
                    <strong>Gửi liên hệ thành công (kiểm tra dữ liệu)!</strong>
                    <p>Cảm ơn <?= e($values['name']) ?> đã hoàn thành biểu mẫu.</p>
                    <p>Chủ đề: <?= e($values['subject']) ?></p>
                    <p class="message-preview">Nội dung: <?= e($values['message']) ?></p>
                    <p>Dữ liệu đã được kiểm tra hợp lệ. Bài thực hành chưa gửi email hoặc lưu CSDL.</p>
                </div>
            <?php endif; ?>

            <?php showError($errors, 'form'); ?>

            <!-- novalidate để có thể thử các lỗi trực tiếp tại PHP -->
            <form method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['contact_token']) ?>">

                <div class="field">
                    <label for="name">Họ tên <span class="required">*</span></label>
                    <input id="name" name="name" type="text" placeholder="Nhập họ tên"
                           value="<?= e(substr($values['name'], 0, 400)) ?>"
                           class="<?= isset($errors['name']) ? 'invalid' : '' ?>"
                           autocomplete="name">
                    <?php showError($errors, 'name'); ?>
                </div>

                <div class="field">
                    <label for="email">Email <span class="required">*</span></label>
                    <input id="email" name="email" type="email" placeholder="vidu@email.com"
                           value="<?= e(substr($values['email'], 0, 1024)) ?>"
                           class="<?= isset($errors['email']) ? 'invalid' : '' ?>"
                           autocomplete="email">
                    <?php showError($errors, 'email'); ?>
                </div>

                <div class="field">
                    <label for="subject">Chủ đề <span class="required">*</span></label>
                    <select id="subject" name="subject" class="<?= isset($errors['subject']) ? 'invalid' : '' ?>">
                        <option value="">Chọn chủ đề</option>
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= e($subject) ?>" <?= $values['subject'] === $subject ? 'selected' : '' ?>>
                                <?= e($subject) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php showError($errors, 'subject'); ?>
                </div>

                <div class="field">
                    <label for="message">Nội dung <span class="required">*</span></label>
                    <textarea id="message" name="message" placeholder="Nhập nội dung liên hệ..."
                              class="<?= isset($errors['message']) ? 'invalid' : '' ?>"><?= e(substr($values['message'], 0, 2000)) ?></textarea>
                    <?php showError($errors, 'message'); ?>
                    <small class="help">Từ 10 đến 500 ký tự.</small>
                </div>

                <button type="submit" class="submit">Gửi liên hệ</button>
            </form>
        </section>
        <footer class="footer">Nguyễn Ngọc Khánh · CNTT D2025A · Thực hành Buổi 3</footer>
    </main>
</body>
</html>
