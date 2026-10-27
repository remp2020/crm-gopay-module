<?php

namespace Crm\GoPayModule\Gateways;

use Crm\PaymentsModule\Models\Gateways\PaymentInstrumentEnum;
use Crm\PaymentsModule\Models\Gateways\PaymentInstrumentInterface;
use Nette\Database\Table\ActiveRow;

class GoPay extends BaseGoPay implements PaymentInstrumentInterface
{
    public const GATEWAY_CODE = 'gopay';

    public function getPaymentInstrument(ActiveRow $payment): PaymentInstrumentEnum
    {
        return PaymentInstrumentEnum::OnlinePaymentService;
    }
}
