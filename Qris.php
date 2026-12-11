<?php

namespace Pbo\MarketPlace;

require_once('./Payment.php');

use Pbo\MarketPlace\Payment;

class Qris extends Payment {
    public function pay() {
        return "Pembayaran via Qris";
    }
}