<?php
// app/Events/CustomerStatusChanged.php

use app\Models\Customer;
class CustomerStatusChanged
{
    public $customer;
    public $oldStatus;
    public $newStatus;

    public function __construct(Customer $customer, $oldStatus, $newStatus)
    {
        $this->customer = $customer;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }
}