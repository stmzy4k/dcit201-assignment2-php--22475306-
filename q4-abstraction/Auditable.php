<?php

#Richmond Azuntaaba
##22475306
#Question 4

declare(strict_types=1);

interface Auditable
{
    public function referenceCode(): string;
    public function auditSummary(): string;
}