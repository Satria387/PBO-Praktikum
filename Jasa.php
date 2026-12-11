<?php

namespace Pbo\MarketPlace;

require_once('./PropertyConstant.php');
require_once('./Payment.php');

use Pbo\MarketPlace\Produk;
use Pbo\MarketPlace\Payment;

class Jasa {

    use Produk;
    public function payment(Payment $payment) {
        return $payment->pay();
    }

}