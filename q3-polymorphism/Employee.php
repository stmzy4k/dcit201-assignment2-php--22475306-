<?php

#Richmond Azuntaaba
##22475306
#Question 3


declare (strict_types=1);

abstract class Employee
{
    public function __construct(
        protected string $staffId,
        protected string $name,
    ) {
        if (trim($staffId) === '' || trim($name) === '') {
            throw new InvalidArgumentException('Staff ID and name are required.');

        }
    }

    public function getStaffId() : string 
    {
        return $this->staffId;
    }

    public function getName(): string 
    {
        return $this->name;
    }

    abstract public function payType(): string;

    abstract public function calculatePay(): float;

    abstract public function describe(): string;
}