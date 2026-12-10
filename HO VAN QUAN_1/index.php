<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chọn phương thức thanh toán</title>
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
            width: min(100%, 560px);
            padding: 32px;
            border: 1px solid #e1e7f0;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 16px 40px rgba(30, 50, 90, 0.1);
        }
        h1 { margin: 0 0 8px; }
        .description { margin: 0 0 26px; color: #647084; }
        label, legend { font-weight: 700; }
        input[type="number"] {
            width: 100%;
            margin-top: 9px;
            padding: 13px 14px;
            border: 1px solid #ccd5e2;
            border-radius: 9px;
            font-size: 16px;
        }
        fieldset {
            display: grid;
            gap: 10px;
            margin: 24px 0;
            padding: 0;
            border: 0;
        }
        legend { margin-bottom: 10px; }
        .method {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 14px;
            border: 1px solid #dce3ed;
            border-radius: 10px;
            cursor: pointer;
        }
        .method:has(input:checked) {
            border-color: #3b70e4;
            background: #f3f7ff;
        }
        .method input { accent-color: #3b70e4; }
        button {
            width: 100%;
            padding: 14px;
            border: 0;
            border-radius: 9px;
            background: #315fd0;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }
        button:hover { background: #254eb5; }
        @media (max-width: 480px) { main { padding: 24px 20px; } }
    </style>
</head>
<body>
    <main>
        <h1>Thanh toán</h1>
        <p class="description">Nhập số tiền và chọn phương thức thanh toán.</p>

        <form action="xly.php" method="post">
            <label for="amount">Số tiền (₫)</label>
            <input type="number" id="amount" name="amount" min="1" step="1" placeholder="Ví dụ: 100000" required>

            <fieldset>
                <legend>Phương thức thanh toán</legend>
                <label class="method">
                    <input type="radio" name="payment_method" value="visa" required>
                    <span>Visa</span>
                </label>
                <label class="method">
                    <input type="radio" name="payment_method" value="momo">
                    <span>MoMo</span>
                </label>
                <label class="method">
                    <input type="radio" name="payment_method" value="paypal">
                    <span>PayPal</span>
                </label>
            </fieldset>

            <button type="submit">Xác nhận phương thức</button>
        </form>
    </main>
</body>
</html>
