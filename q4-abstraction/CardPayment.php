<?php

#Richmond Azuntaaba
##22475306
#Question 4

declare(strict_types=1);

final class CardPayment extends PaymentMethod
{
    public function __construct(
        string $reference,
        private string $lastFourDigits,
        float $feeRate = 0.025,
    ) {
        parent::__construct($reference, $feeRate);
        if (!preg_match('/^\d{4}$/', $lastFourDigits)) {
            throw new InvalidArgumentException('Card last four digits must be numeric character.');
        }
    }

    public function getChannelName(): string 
    {
        return "Card (*{$this->lastFourDigits})";
    }

    protected function calculateFee(float $amountGhs): float 
    {
        return $amountGhs * $this->feeRate;
    }

    public function pay(float $amountGhs): string 
    {
        $total = $this->calculateTotal($amountGhs);
        return sprintf(
            'Paid GHS %.2f (base %.2f) via %s | %s', 
            $total,
            $amountGhs,
            $this->getChannelName(),
            $this->auditSummary()

        );
    }
}