<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thanh toán</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #f3f6fb;
            color: #172033;
            font-family: Arial, sans-serif;
        }
        main {
            width: min(100%, 520px);
            padding: 32px;
            border: 1px solid #e1e7f0;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 16px 40px rgba(30, 50, 90, 0.1);
        }
        h1 { margin-top: 0; }
        .result, .error {
            padding: 15px;
            border-radius: 9px;
            line-height: 1.6;
        }
        .result { background: #eaf8ef; color: #176b36; }
        .error { background: #fff0ef; color: #a12c23; }
        a {
            display: inline-block;
            margin-top: 12px;
            color: #315fd0;
            font-weight: 700;
            text-decoration: none;
        }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <main>
        <h1>Kết quả thanh toán</h1>

        <?php if ($errorMessage !== '') { ?>
            <p class="error" role="alert">
                <?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php } else { ?>
            <p class="result" role="status">
                <?php echo htmlspecialchars($resultMessage, ENT_QUOTES, 'UTF-8'); ?>
            </p>
            <p><strong>Số tiền:</strong> <?php echo htmlspecialchars($formattedAmount, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Phương thức:</strong> <?php echo htmlspecialchars($selectedMethodLabel, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php } ?>

        <a href="index.php">← Quay lại biểu mẫu</a>
    </main>
</body>
</html>