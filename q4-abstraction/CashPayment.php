<?php

#Richmond Azuntaaba
##22475306
#Question 4

declare(strict_types=1);

final class CardPayment extends PaymentMethod
{
    public function __construct(
        string $reference, 
        private string $tellerName,
    ) {
        parent::__construct($reference, 0.0);
        if (trim($tellerName) === '') {
            throw new InvalidArgumentException('Teller name is required.');
        }
    }

    public function getChannelName(): string 
    {
        return 'Cash';
    }

    protected function calculateFee(float $amountGhs): float
    {
        return 0.0;
    }

    public function pay(float $amountGhs): string 
    {
        $total = $this->calculateTotal($amountGhs);
        return sprintf(
            'Paid GHS %.2f (base %.2f) via %s (Teller: %s) | %s', 
            $total,
            $amountGhs,
            $this->getChannelName(),
            $this->tellerName,
            $this->auditSummary()

        );
    }
}