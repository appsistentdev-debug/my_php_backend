<?php

return [
    'driver' => [
        'verify_default' => true
    ],
    'ride' => [
        'status_list' => ['pending', 'accepted', 'onway', 'ongoing', 'complete', 'cancelled', 'rejected'],
        'status_default' => 'pending',
    ],
    'coupon_table_name' => 'ecommerce_coupons'
];
