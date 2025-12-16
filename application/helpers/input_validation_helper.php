<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('validate_input_limit')) {
    function validate_input_limit($role_id, $user_id, $order_model) {
        // Tentukan batas penginputan berdasarkan role ID
        $input_limit = ($role_id == 2) ? PHP_INT_MAX : 2; // Contoh batas 5 untuk pengguna biasa

        // Hitung jumlah pesanan yang telah dibuat oleh pengguna
        $order_count = $order_model->count_orders_by_user($user_id);

        // Periksa apakah jumlah pesanan telah mencapai batas
        if ($order_count >= $input_limit) {
            return false;
        } else {
            return true;
        }
    }
}
