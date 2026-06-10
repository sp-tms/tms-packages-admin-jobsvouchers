<?php

namespace Apps\Tms\Packages\Jobs\Vouchers\Model;

use System\Base\BaseModel;

class AppsTmsJobsVouchers extends BaseModel
{
    public $id;

    public $lr_no;

    public $voucher_no;

    public $expense_id;

    public $expense_date;

    public $mode_of_payment;

    public $tx_id;

    public $quantity;

    public $quantity_uom_id;

    public $rate;

    public $rate_uom_id;

    public $amount;

    public $type;
}