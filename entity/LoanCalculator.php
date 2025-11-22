<?php
class LoanCalculator {
    private $carPrice;
    private $downPayment;
    private $interestRate;
    private $loanTerm;

    public function __construct($carPrice, $downPayment, $interestRate, $loanTerm) {
        $this->carPrice = $carPrice;
        $this->downPayment = $downPayment;
        $this->interestRate = $interestRate;
        $this->loanTerm = $loanTerm;
    }

    public function calculateMonthlyPayment() {
        $principal = $this->carPrice - $this->downPayment;
        $monthlyInterestRate = $this->interestRate / 100 / 12;
        $numberOfMonths = $this->loanTerm * 12;

        if ($monthlyInterestRate == 0) {  // Simple case: No interest rate
            return $principal / $numberOfMonths;
        }

        // Monthly payment calculation formula
        $monthlyPayment = $principal * $monthlyInterestRate * pow(1 + $monthlyInterestRate, $numberOfMonths) / (pow(1 + $monthlyInterestRate, $numberOfMonths) - 1);
        return $monthlyPayment;
    }
}
?>
