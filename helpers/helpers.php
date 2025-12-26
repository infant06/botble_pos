<?php

if (!function_exists('get_pos_order_code')) {
    function get_pos_order_code(int $orderId): string
    {
        return 'POS-' . str_pad($orderId, 6, '0', STR_PAD_LEFT);
    }
}
