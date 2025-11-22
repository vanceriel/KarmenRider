<?php
require_once '../entity/Car.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carPrice = $_POST['car_price'];
    $downPayment = $_POST['down_payment'];
    $interestRate = $_POST['interest_rate'];
    $loanTerm = $_POST['loan_term'];

    $loanAmount = $carPrice - $downPayment;
    $monthlyRate = ($interestRate / 100) / 12;
    $totalMonths = $loanTerm * 12;

    $monthlyPayment = $loanAmount * $monthlyRate / (1 - pow(1 + $monthlyRate, -$totalMonths));
    $monthly_payment = $monthlyPayment;

    include '../boundary/calculateLoan.php';
}
?>
