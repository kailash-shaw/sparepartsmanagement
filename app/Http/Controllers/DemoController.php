<?php

namespace App\Http\Controllers;

use App\Category;
use Illuminate\Http\Request;
use PDF;

class DemoController extends Controller
{
    public function slideData($cateId)
    {
        $id = decrypt($cateId);
        $data = Category::with(['active_sub_category'])->where('id', $id)->get()->toArray();
        $data = array_map(function ($htmldecode) {
            $htmldecode['cat_desc'] = html_entity_decode($htmldecode['cat_desc']);
            $htmldecode['active_sub_category'] = array_map(function ($desc) {
                $desc['description'] = html_entity_decode($desc['description']);
                return $desc;
            }, $htmldecode['active_sub_category']);
            return $htmldecode;
        }, $data);
        return view('client.slides', compact('data'));
    }

    public function userPerformance(Request $request)
    {
        $request->session('max_age_sp', $request->input('max_age_sp'));
        session(['max_age_sp' => $request->input('max_age_sp')]);

        // dd(Session()->get('max_age_sp'));
        return back();
    }

    public function calculation(Request $request)
    {


        if ($request->isMethod('get')) {
            $url = 'calculation/';
            return view('client.calculation', compact('url'));
        } else {

            $max_age_sp = $request->input('max_age_sp');
            $user_data_record = $request->input('user_data_record');
            $spare_part_cost = $request->input('spare_part_cost');
            $stock_out_cost = $request->input('stock_out_cost');
            $rate_of_interest = $request->input('rate_of_interest');
            $total_spare_in_stock = $request->input('total_spare_in_stock');
            $inventory_carrying_cost_rate = $request->input('inventory_carrying_cost_rate');

            $total_year = $max_age_sp; //10
            $number_of_fail = $user_data_record; //[0, 3, 1, 0, 2, 1, 2, 1, 0, 1]

            $count_array_value = array_count_values($number_of_fail);
            $probability = array_map(function ($value) use ($total_year) {
                $value = $value / $total_year;
                return round($value, 2);
            }, $count_array_value);

            ksort($probability);
            $spare_part_cost = $spare_part_cost; //100
            $stock_out_cost = $stock_out_cost; //1000
            $rate_of_interest = $rate_of_interest; //10;
            $total_spare_in_stock = $total_spare_in_stock; //3;

            $pr_sum_array = [];
            for ($k = 0; $k <= $total_spare_in_stock; $k++) {
                $pr_sum_total = 0;
                foreach ($probability as $key => $value) {
                    //                    $pr_sum = round($this->inventory_carring_cost($spare_part_cost, $stock_out_cost, $rate_of_interest, $k, $key,$total_year));
                    $pr_sum = $this->inventory_carring_cost($spare_part_cost, $stock_out_cost, $rate_of_interest, $k, $key, $total_year);

                    $pr_sum_total += round($pr_sum * $value, 2);

                    $pr_sum_array_string = "$pr_sum X $value=" . round($pr_sum * $value, 2);

                    $pr_sum_array[$k][] = [$pr_sum, $pr_sum_array_string];


                    //$pr_sum_array[$k]['string'][] = "$pr_sum X $value=".$value * $pr_sum_total;
                }
                $pr_sum_array[$k]['total'] = $pr_sum_total;
            }
            // dd($pr_sum_array);
            $optimal_stock_rate = $inventory_carrying_cost_rate; // 25;

            $optimal_sum_array = [];
            for ($k = 0; $k <= $total_spare_in_stock; $k++) {
                $spare_carrying_cost = $spare_part_cost * $k;
                $opt_pr_sum_total = 0;
                foreach ($probability as $assum_no_fail_spare => $value) {
                    $failular_year_assumption = $this->failular_year_assumption1($total_year, $assum_no_fail_spare);
                    //dd($failular_year_assumption);
                    $optimal_sum = 0;
                    $optimal_sum_1 = 0;
                    $spare_carrying_cost_1 = $spare_carrying_cost;
                    foreach ($failular_year_assumption as $key_1 => $value_1) {

                        if ($spare_carrying_cost_1 > 0) {
                            $optimal_sum += ($optimal_stock_rate * $value_1 * $spare_carrying_cost_1) / 100;
                        }

                        $optimal_sum_1 = $optimal_sum;
                        $spare_carrying_cost_1 -= $spare_part_cost;
                    }
                    $optimal_sum_array[$k][] = $optimal_sum_1;
                    $opt_pr_sum_total += $optimal_sum_1 * $value;
                    $optimal_sum_array[$k]['string'][] = "$optimal_sum_1 X $value=" . $optimal_sum_1 * $value;
                }

                $optimal_sum_array[$k]['total'] = $opt_pr_sum_total;
            }
            //            dd($optimal_sum_array);
            $grand_total = 0;
            $grand_total_arr = [];
            for ($gt = 0; $gt <= $total_spare_in_stock; $gt++) {
                $grand_total = $optimal_sum_array[$gt]['total'] + $pr_sum_array[$gt]['total'];
                $grand_total_string = $pr_sum_array[$gt]['total'] . "+" . $optimal_sum_array[$gt]['total'] . " = " . round($grand_total, 2);
                //                $grand_total_arr[$gt] = round($grand_total, 2);
                $grand_total_arr[$gt] = $grand_total_string;
            }


            session([
                'max_age_sp' => $max_age_sp,
                'user_data_record' => $user_data_record,
                'spare_part_cost' => $spare_part_cost,
                'stock_out_cost' => $stock_out_cost,
                'rate_of_interest' => $rate_of_interest,
                'total_spare_in_stock' => $total_spare_in_stock,

                'inventory_carrying_cost_rate' => $inventory_carrying_cost_rate,
                'probability_failures' => $probability,
                'cost_of_failure_probability_failure_cost' => $pr_sum_array,
                'optimal_sum_array' => $optimal_sum_array,
                'grand_total_arr' => $grand_total_arr
            ]);
            //dd($request->session()->all());

            return redirect()->route('result');
        }
    }
    public function result1(Request $request)
    {

        if ($request->has('print_report')) {
            //return view('client.print_result');
            $pdf = PDF::loadView('client.print_result');
            return $pdf->download('invoice.pdf');
        }

        return view('client.result');
    }

    public function inventory_carring_cost($spare_part_cost, $stock_out_cost, $rate_of_interest, $instock, $stock_out, $max_age)
    {


        $spare_part_cost = $spare_part_cost;
        $stock_out_cost = $stock_out_cost;
        $rate_of_interest = $rate_of_interest;
        // $failular_year = 5;

        $compound_interest = round(($spare_part_cost + $rate_of_interest) / 100, 2);


        $no_spare_in_stock = $instock;
        $assum_no_fail_spare = $stock_out;

        //  pr('assum_no_fail_spare : ' . $assum_no_fail_spare, 0);
        // pr('no_spare_in_stock : ' . $no_spare_in_stock, 0);
        $failular_year_assumption = $this->failular_year_assumption($max_age, $assum_no_fail_spare);
        $k = [];
        $stock_out_sum = 0;


        $spare_carrying_cost = $spare_part_cost * $no_spare_in_stock;


        foreach ($failular_year_assumption as $key => $failular_year) {
            if ($assum_no_fail_spare > $no_spare_in_stock && $key >= $no_spare_in_stock) {
                $stock_out_sum += round($stock_out_cost / pow(($compound_interest), $failular_year), 2);
            }
            $k[$failular_year] = $stock_out_cost / pow(($compound_interest), $failular_year);
        }

        $ICC = $stock_out_sum + $spare_carrying_cost;
        // pr('inventory_carring_cost : ' . $ICC, 0);

        return $ICC;
    }

    public function failular_year_assumption($max_age, $assum_no_fail_spare = 0)
    {

        //        $max_age=10;
        //        $assum_no_fail_spare = 3;
        //$assum_no_fail_spare=2;
        $assum = $assum_no_fail_spare + 1;
        $failular_year_assumption = [];
        /*if ($assum_no_fail_spare == 0) {
            $failular_year_assumption = [10];
        } elseif ($assum_no_fail_spare == 1) {
            $failular_year_assumption = [5];
        } elseif ($assum_no_fail_spare == 2) {
            $failular_year_assumption = [3, 6];
        } elseif ($assum_no_fail_spare == 3) {
            $failular_year_assumption = [2.5, 5, 7.5];
        };
        */

        if ($assum_no_fail_spare == 0) {
            $failular_year_assumption = [$max_age];
        } else {
            $i = 0;
            for ($k = 1; $k <= $assum_no_fail_spare; $k++) {
                $age_year = round($max_age / $assum, 2);
                $i += $age_year;
                $failular_year_assumption[] = $i;
            };
        }
        // pr($failular_year_assumption,0);
        return $failular_year_assumption;
    }
    public function failular_year_assumption1($max_age, $assum_no_fail_spare = 0)
    {

        //        $max_age=10;
        //        $assum_no_fail_spare = 3;
        //$assum_no_fail_spare=2;
        $assum = $assum_no_fail_spare + 1;
        $failular_year_assumption = [];
        /*if ($assum_no_fail_spare == 0) {
            $failular_year_assumption = [10];
        } elseif ($assum_no_fail_spare == 1) {
            $failular_year_assumption = [5];
        } elseif ($assum_no_fail_spare == 2) {
            $failular_year_assumption = [3, 6];
        } elseif ($assum_no_fail_spare == 3) {
            $failular_year_assumption = [2.5, 5, 7.5];
        };
        */

        if ($assum_no_fail_spare == 0) {
            $failular_year_assumption = [$max_age];
        } else {
            $i = 0;
            for ($k = 0; $k <= $assum_no_fail_spare; $k++) {
                $age_year = round($max_age / $assum, 2);
                $i = $age_year;
                $failular_year_assumption[] = $i;
            };
        }
        // pr($failular_year_assumption,0);
        return $failular_year_assumption;
    }
    public function formulaDetail()
    {
        return view('client.formula_explanation');
    }
}
