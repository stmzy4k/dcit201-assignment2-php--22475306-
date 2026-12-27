<?php

#Richmond Azuntaaba
##22475306
# Question 4

declare(strict_types=1);

interface Payable
{
    public function pay(float $amountGhs): string ;

    public function getChannelName(): string ;
}