<?php

#Richmond Azuntaaba
##22475306
#Question 4


declare(strict_types=1);

abstract class PaymentMethod implements Payable, Auditable
{
    public function __construct(
        protected string $reference,
        protected float $feeRate,
    ) {
        if (trim($reference) === '') {
            throw new InvalidArgumentException('Payment reference cannot be empty.');

        }

        if ($feeRate < 0.0) {
            throw new InvalidArgumentException('Fee rate cannot be negative.');

        }

    }

    public function referenceCode(): string 
    {
        return $this->reference;

    }

    final public function calculateTotal(float $amountGhs): float 
    {
        if ($amountGhs <= 0.0) {
            throw new InvalidArgumentException('Payment amount must be greater than zero.');
        }
        return round($amountGhs + $this->calculateFee($amountGhs), 2);

    }

    abstract protected function calculateFee(float $amountGhs): float; 
    
    public function auditSummary(): string 
    {
        return sprintf('[%s] Ref: %s', $this->getChannelName(), $this->reference);
    }
}