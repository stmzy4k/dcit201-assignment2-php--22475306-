<?php

##Richmond Azuntaaba
##22475306
#Question 4

declare(strict_types=1);
 final class MobileMoneyPayment extends PaymentMethod
 {
    public functions __construct(
        string $reference,
        private string $phoneNumber,
        private string $network,
        float $feeRate = 0.01,
    ) {
        parent::__construct($reference, $feeRate);
        if (trim($phoneNumber) === '' || trim($network) === '') {
            throw new InvalidArgumentException('Phone number and network are required.');
        }
    }

    public function getChannelName(): string 
    {
        return "MoMo ({$this->network})";
    }

    protected function calculateFee(float $amountGhs): float 
    {
        return min($amountGhs * $this->feeRate, 15.0);
    }

    public function pay(float $amountGhs): string 
    {
        $total = $this->calculateTotal($amountGhs);
        return sprintf(
            'Paid GHS %.2f (base %.2f) via %s to %s | %s', 
            $total, 
            $amountGhs,
            $this->getChannelName(),
            $this->phoneNumber,
            $this->auditSummary()
        );
    }
 }