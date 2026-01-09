<?php
abstract class Payment{
    abstract public function payment($amount);
}
class PaypalPayment extends Payment{
    public function payment($amount) {
        echo "payment";
    }
}
class CardPayment extends Payment {
    public function payment($amount) {
        echo "Paid";
    }
}
$p= [new PaypalPayment(), new CardPayment()];
foreach ($payments as $payment) {
    $payment->pay(1000);
}?>