<?php
if (!function_exists('setActive')) {
    function setActive($path)
    {
        return Request::is($path . '*') ? 'active' : '';
    }
}
if (!function_exists('encrypt')) {
    function encrypt($str)
    {
        if (!empty($str)) {
            $data = encryptor('encrypt', $str);
            return $data;
        }
    }
}
if (!function_exists('decrypt')) {
    function decrypt($str)
    {
        if (!empty($str)) {
            $data = encryptor('decrypt', $str);
            return $data;
        }
    }
}


if (!function_exists('encryptor')) {
    function encryptor($action, $string)
    {
        $output = false;
        $encrypt_method = "AES-256-CBC";
        //pls set your unique hashing key
        $secret_key = 'thegame';
        $secret_iv = 'thisisasalt';

        // hash
        $key = hash('sha256', $secret_key);

        // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
        $iv = substr(hash('sha256', $secret_iv), 0, 16);

        //do the encyption given text/string/number
        if ($action == 'encrypt') {
            $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
            $output = base64_encode($output);
        } else if ($action == 'decrypt') {
            //decrypt the given text/string/number
            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        }

        return $output;
    }

}

if (!function_exists('pr')) {
    function pr($data, $die = true, $h1True = false, $heyTrue = false)
    {

        if ($heyTrue) {
            echo "hey";
        }
        if ($h1True) {
            echo "<pre><h1>";
            print_r($data);
            echo "</h1></pre>";
        } else {
            echo "<pre>";
            print_r($data);
            echo "</pre>";
        }

        if ($die) {
            die();
        }
    }
}


if (!function_exists('calculation')) {
//    function calfulation($data, $die = true, $h1True = false, $heyTrue = false)
//    {
//        $total_year = 10;
//        $number_of_fail = [0, 3, 1, 0, 2, 1, 2, 1, 0, 1];
//
//
//        pr("<br>number of years :-" . $total_year, 0);
//        pr("<br>$total_year years user failed report::", 0);
//        pr($number_of_fail, 1);
//
//        $count_array_value = array_count_values($number_of_fail);
//        $probability = array_map(function ($value) use ($total_year) {
//            $value = $value / $total_year;
//            return $value;
//        }, $count_array_value);
//
//        ksort($probability);
//
//        pr("===:- probability failures -:===", 0);
//        pr($probability, 0);
//        pr("===:- Inventory Carrying cost by probability failures -:===", 0);
//        $spare_part_cost = 100;
//        $stock_out_cost = 1000;
//        $rate_of_interest = 10;
//        $total_spare_in_stock = 3;
//
//        pr('spare_part_cost : ' . $spare_part_cost, 0);
//        pr('stock_out_cost : ' . $stock_out_cost, 0);
//        pr('rate_of_interest : ' . $rate_of_interest, 0);
//        pr('total_spare_in_stock : ' . $total_spare_in_stock, 0);
//        $pr_sum_array = [];
//        for ($k = 0; $k <= $total_spare_in_stock; $k++) {
//            $pr_sum_total = 0;
//            foreach ($probability as $key => $value) {
//                $pr_sum = $this->inventory_carring_cost($spare_part_cost, $stock_out_cost, $rate_of_interest, $k, $key);
//
//                $pr_sum_total += $pr_sum * $value;
//                // $pr_sum_array[$k][]=[$pr_sum,$pr_sum*$value];
//            }
//            $pr_sum_array[$k]['total'] = $pr_sum_total;
//        }
//
//        pr($pr_sum_array, 0);
//
//
//        pr('===:- optimal Inventory Carrying cost by @25% annum  and multiply by probability -:===', 0);
//        $optimal_stock_rate = 25;
//
//        pr('optimal_stock_rate :-' . $optimal_stock_rate . '%', 0);
//
//        $optimal_sum_array = [];
//        for ($k = 0; $k <= $total_spare_in_stock; $k++) {
//            $spare_carrying_cost = $spare_part_cost * $k;
//            $opt_pr_sum_total = 0;
//            foreach ($probability as $assum_no_fail_spare => $value) {
//                $failular_year_assumption = $this->failular_year_assumption($assum_no_fail_spare);
//                $optimal_sum = 0;
//                $optimal_sum_1 = 0;
//                $spare_carrying_cost_1 = $spare_carrying_cost;
//                foreach ($failular_year_assumption as $key_1 => $value_1) {
//
//                    if ($spare_carrying_cost_1 > 0) {
//                        $optimal_sum += ($optimal_stock_rate * $value_1 * $spare_carrying_cost_1) / 100;
//                    }
//
//                    $optimal_sum_1 = $optimal_sum;
//                    $spare_carrying_cost_1 -= $spare_part_cost;
//                }
//                $optimal_sum_array[$k][] = $optimal_sum_1;
//                $opt_pr_sum_total += $optimal_sum_1 * $value;
//            }
//            $optimal_sum_array[$k]['total'] = $opt_pr_sum_total;
//
//        }
//        pr($optimal_sum_array, 0);
////            echo "<br>==============:- optimal Inventory Carrying cost by probability -:===============";
////            $opt_prob_array=[];
////            for ($k=0;$k<=3;$k++){
////                $opt_prob_total=0;
////                $optimal_sum_arr=$optimal_sum_array[$k];
////                foreach ($probability as $key=>$value){
////                    $opt_prob_total+=$optimal_sum_arr[$key]*$value;
////                    $opt_prob_array[$k][]=$opt_prob_total;
////
////                }
////                $opt_prob_array[$k]['total']=$opt_prob_total;
////            }
////
////            pr($opt_prob_array,0);
//
//
////            dd($opt_prob_array,0);
//
//        pr("====:- grand total cost of failure + inventory carrying cost -:===", 0);
//        $grand_total = 0;
//        $grand_total_arr = [];
//        for ($gt = 0; $gt <= $total_spare_in_stock; $gt++) {
//            $grand_total = $optimal_sum_array[$gt]['total'] + $pr_sum_array[$gt]['total'];
//            $grand_total_arr[$gt] = round($grand_total, 2);
//        }
//        dump($grand_total_arr);
//
//        pr('===:- End -:===', 0);
//
//
//        dd($request->all());
//    }
}


