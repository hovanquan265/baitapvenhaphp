<?php
declare(strict_types=1);

abstract class Payment
{
    abstract public function pay(float $amount): string;

    protected function formatAmount(float $amount): string
    {
        return number_format($amount, 0, ',', '.') . ' ₫';
    }
}

final class VisaPayment extends Payment
{
    public function pay(float $amount): string
    {
        return 'Visa đã xử lý thanh toán ' . $this->formatAmount($amount) . '.';
    }
}

final class MomoPayment extends Payment
{
    public function pay(float $amount): string
    {
        return 'MoMo đã xử lý thanh toán ' . $this->formatAmount($amount) . '.';
    }
}

final class PaypalPayment extends Payment
{
    public function pay(float $amount): string
    {
        return 'PayPal đã xử lý thanh toán ' . $this->formatAmount($amount) . '.';
    }
}

$paymentMethods = [
    'visa' => ['name' => 'Visa', 'processor' => VisaPayment::class],
    'momo' => ['name' => 'MoMo', 'processor' => MomoPayment::class],
    'paypal' => ['name' => 'PayPal', 'processor' => PaypalPayment::class],
];

$errorMessage = '';
$resultMessage = '';
$selectedMethodLabel = '';
$formattedAmount = '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $errorMessage = 'Vui lòng nhập thông tin thanh toán từ biểu mẫu.';
} else {
    $amountInput = isset($_POST['amount']) && is_string($_POST['amount'])
        ? trim($_POST['amount'])
        : '';
    $methodKey = isset($_POST['payment_method']) && is_string($_POST['payment_method'])
        ? trim($_POST['payment_method'])
        : '';

    $amount = is_numeric($amountInput) ? (float) $amountInput : 0.0;

    if ($amount <= 0 || !is_finite($amount)) {
        $errorMessage = 'Số tiền không hợp lệ. Vui lòng nhập số tiền lớn hơn 0.';
    } elseif (!isset($paymentMethods[$methodKey])) {
        $errorMessage = 'Phương thức thanh toán không hợp lệ.';
    } else {
        $paymentDetails = $paymentMethods[$methodKey];
        $processor = new $paymentDetails['processor']();

        $selectedMethodLabel = $paymentDetails['name'];
        $formattedAmount = number_format($amount, 0, ',', '.') . ' ₫';
        $resultMessage = $processor->pay($amount);
    }
}

require __DIR__ . '/result.php';