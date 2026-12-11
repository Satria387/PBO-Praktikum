<?php

namespace Pbo\MarketPlace;

require_once('./Payment.php');

use Pbo\MarketPlace\Payment;

class VirtualAccount extends Payment {

    public function pay() {
        return "bayar via va";
    }
}