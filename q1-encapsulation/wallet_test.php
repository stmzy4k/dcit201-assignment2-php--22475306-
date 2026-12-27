<?php

#Richmond Azuntaaba
# 22475306 
# Question 1

 declare(strict_types=1);

 require_once __DIR__ . '/MoMoWallet.php';
 $wallet = new MoMoWallet('+233504779897', 'Vic Mensah', '2468', 500.0, 1000.0);

 $wallet->deposit(250.0);
 echo sprintf("After deposit -> Balance: GHS %.2f%s", $wallet->getBalance('2468'), PHP_EOL);

 $wallet->withdraw(350.0, '2468');
 echo sprintf(
    "After withdrawal -> Balance: GHS %.2f | Remaining daily limit: GHS %.2f%s",
    $wallet->getBalance('2468'),
    $wallet->getRemainingDailyLimit('2468'),
    PHP_EOL

 );

#  Test wrong PIN guard

 try {
    $wallet->getBalance('0000');
 } catch (RuntimeException $e) {
    echo 'PIN check passed: ' . $e->getMessage() . PHP_EOL;
 }

# Test freeze guard 
  $wallet->setFrozen(true, '2468');
  try {
    $wallet->withdraw(50.0, '2468');

  } catch (RuntimeException $e) {
    echo 'Freeze check passed: ' . $e->getMessage() . PHP_EOL;
  }