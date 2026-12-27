<?php

// Richmond Azuntaaba
// 22475306
// Question 1 

declare(strict_types=1);

class MoMoWallet
{
    private string $phoneNumber;
    private string $ownerName;
    private float $balance;
    private float $dailyLimit;
    private float $spentToday = 0.0;
    private string $pinHash;
    private bool $frozen = false;


    public function __construct(
        string $phoneNumber,
        string $ownerName, 
        string $pin,
        float $initialBalance = 0.0,
        float $dailyLimit = 2000.0
    
    ) {
        if (trim($phoneNumber) === '') {
            throw new InvalidArgumentException('Phone number cannot be empty.');

        }
        if (strlen($pin) < 4) {
            throw new InvalidArgumentException('PIN must be at least 4 characters.');
        }

        if ($initialBalance < 0.0 || $dailyLimit < 0.0) {
            throw new InvalidArgumentException('Balance and daily limit cannot be negative.');
        }

        $this->phoneNumber = $phoneNumber;
        $this->ownerName = $ownerName;
        $this->pinHash = password_hash($pin, PASSWORD_DEFAULT);
        $this->balance = $initialBalance;
        $this->dailyLimit = $dailyLimit;
    }

    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }
    public function getOwnerName(): string
    {
        return $this->ownerName;
    }
    public function isFrozen(): bool
    {
        return $this->frozen;
    }
    public function getBalance(string $pin): float
    {
        $this->assertPin($pin);
        return $this->balance;
    }
    public function getRemainingDailyLimit(string $pin): float
    {
        $this->assertPin($pin);
        return max(0.0, $this->dailyLimit - $this->spentToday);
    }
    public function deposit(float $amount): void
    {
        if ($amount <= 0.0) {
            throw new InvalidArgumentException('Deposit amount must be greater than zero.');
        }
        $this->balance += $amount;
    }

    public function withdraw(float $amount, string $pin): void
    {
        $this->assertNotFrozen();
        $this->assertPin($pin);

        if ($amount <= 0.0) {
            throw new InvalidArgumentException('Withdrawal amount must be greater than zero.');
        }
        if (($this->spentToday + $amount) > $this->dailyLimit) {
            throw new RuntimeException('Withdrawal exceeds daily limit.');
        }

        if ($amount > $this->balance) {
            throw new RuntimeException('Insufficient wallet balance.');
        }

        $this->balance -= $amount;
        $this->spentToday += $amount;
    }

    public function setFrozen(bool $frozen, string $pin): void
    {
        $this->assertPin($pin);
        $this->frozen = $frozen;
    }

    public function resetDailySpent(string $pin): void
    {
        $this->assertPin($pin);
        $this->spentToday = 0.0;
    }

    private function assertPin(string $pin): void
    {
        if (!password_verify($pin, $this->pinHash)) {
            throw new RuntimeException('Invalid MoMo PIN.');
        }
    }

    private function assertNotFrozen(): void
    {
        if ($this->frozen) {
            throw new RuntimeException('Wallet is frozen.');
        }
    }



}
