<?php

$max_age_sp = Session()->has('max_age_sp') ? Session()->get('max_age_sp') : 10;
$user_data_record = Session()->has('user_data_record') ? Session()->get('user_data_record') : [];
$spare_part_cost = Session()->has('spare_part_cost') ? Session()->get('spare_part_cost') : null;
$stock_out_cost = Session()->has('stock_out_cost') ? Session()->get('stock_out_cost') : null;
$rate_of_interest = Session()->has('rate_of_interest') ? Session()->get('rate_of_interest') : null;

$total_spare_in_stock = Session()->has('total_spare_in_stock') ? Session()->get('total_spare_in_stock') : null;
$inventory_carrying_cost_rate = Session()->has('inventory_carrying_cost_rate') ? Session()->get('inventory_carrying_cost_rate') : null;


?>

@extends('layout.index')

@section('header-css')

    <style>

        .carousel-inner {
            height: 85vh;
            min-height: 300px;

        }

        .carousel-inner {
            background: no-repeat center center scroll;
            -webkit-background-size: 100% 100%;
            -moz-background-size: 100% 100%;
            -o-background-size: 100% 100%;
            background-size: 100% 100%;

        }

        nav.navbar a .menu-btn {
            padding-top: 5px !important;
        }

        .carousel-caption {
            text-align: left;
            top: 30px;
            left: 8%;
            right: 5%;
            bottom: auto;
            color: #000;
        }
        .table td, .table th {
            font-size: .9rem;
        }
    </style>
@endsection

@section('content')

    <!-- Custom styles for this template -->
    <!-- Breadcrumb-->
    <div class="breadcrumb-holder">
        <div class="container-fluid">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/')}}"><i class="icon-home"></i> Home</a></li>
                <li class="breadcrumb-item active text-danger">Result</li>

            </ul>
            <span class="pull-right">
                <div class="input-group offset-1">
                    <a href="{{url('calculation')}}" class="btn btn-outline-warning rounded">Back</a>
                </div>
            </span>
        </div>
    </div>


    <section class="forms">
        <div class="container-fluid">


         <br>


            {{--{{dd(Session()->get('probability_failures') )}}--}}
            <h1 class="text-info">Details</h1>
            <table class="table">
                <tbody>
                {{--{{ pr(Session()->get('optimal_sum_array'),0)}}--}}


                <tr>
                    <th>Specified span of time under consideration</th>
                    <td>{{Session()->has('max_age_sp')?Session()->get('max_age_sp').'year':''}} </td>
                </tr>
                <tr>
                    <th>Spare part in stock</th>
                    <td>{{Session()->has('total_spare_in_stock')?Session()->get('total_spare_in_stock'):''}}</td>
                </tr>
                <tr>
                    <th>Value/Cost of spare parts</th>
                    <td>{{Session()->has('spare_part_cost')?'Rs.'.Session()->get('spare_part_cost'):''}}</td>
                </tr>
                <tr>
                    <th>Stock out cost</th>
                    <td> {{Session()->has('stock_out_cost')?'Rs.'.Session()->get('stock_out_cost'):''}}</td>
                </tr>
                <tr>
                    <th>Rate of interest on working capital </th>
                    <td>{{Session()->has('rate_of_interest')?Session()->get('rate_of_interest').'%':''}}</td>
                </tr>

                <tr>
                    <th>Inventory carrying cost
                        <small>(In percentage, per annum)</small> </th>
                    <td>{{Session()->has('inventory_carrying_cost_rate')?Session()->get('inventory_carrying_cost_rate').'%':''}}</td>
                </tr>

                </tbody>
            </table>

            <hr>
            @if(Session()->has('probability_failures'))

                {{--{{dd(Session()->get('probability_failures') )}}--}}
                <h1 class="text-info">Failures probability</h1>
                <table class="table">
                    <thead class="thead-light">
                    <tr>
                        <th>Number of failurs</th>
                        <th>Probability</th>
                    </tr>
                    </thead>
                    <tbody>
                    {{--{{ pr(Session()->get('optimal_sum_array'),0)}}--}}

                    @foreach(Session()->get('probability_failures') as $key=>$value)
                        <tr>
                            <td>{{$key}}</td>
                            <td>{{round($value,2)}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
            <hr>
            @if(Session()->has('cost_of_failure_probability_failure_cost'))

                {{--{{dd(Session()->get('probability_failures') )}}--}}
                <h1 class="text-info">Cost of failure in Rs <small>(Present cost) </small></h1>
                <table class="table table-active table-hover">
                    <thead>
                    <tr>
                        <th rowspan="2">Number spare in stock</th>
                        <th colspan="3" class="text-lg-center">FAILURES  (Present cost of failure in Rs)</th>
                    </tr>
                    <tr>
                        @foreach(Session()->get('probability_failures') as $key=>$value)
                            <th>{{$key}}</th>
                        @endforeach

                    </tr>

                    </thead>
                    <tbody>
                    <?php $i = 0;?>
                    @foreach(Session()->get('cost_of_failure_probability_failure_cost') as $key=>$value)

                        <tr>
                            <th>{{$i++}}</th>

                            @foreach($value as $k1=>$v1)
                                @if($k1!=='total')
                                    <td>
                                        {{round($v1[0],2)}}
                                    </td>
                                @endif
                            @endforeach

                        </tr>

                    @endforeach
                    </tbody>
                </table>
                <h1 class="text-info">Prensent cost of failure <small>(Derived by probability of failure)</small></h1>
                <table class="table table table-active table-hover">
                    <thead>
                    <tr>
                        <th rowspan="2">Number spare in stock</th>
                        <th colspan="4" class="text-lg-center">Total cost of failure</th>

                    </tr>
                    <tr>
                        @foreach(Session()->get('probability_failures') as $key=>$value)
                            <th>{{$key}}</th>

                        @endforeach
                        <th colspan="3">Total</th>
                    </tr>

                    </thead>
                    <tbody>
                    <?php $i = 0;?>
                    @foreach(Session()->get('cost_of_failure_probability_failure_cost') as $key=>$value)

                        <tr>
                            <th>{{$i++}}</th>
                            @foreach($value as $k1=>$v1)

                                <td>
                                    {{ $k1!=='total'?$v1[1]:$v1}}
{{--                                    {{ $k1!=='total'?round($v1[1],2):round($v1,2)}}--}}
                                </td>

                            @endforeach

                        </tr>

                    @endforeach
                    </tbody>
                </table>
            @endif


            <hr>
            @if(Session()->has('optimal_sum_array'))
                <h1 class="text-info"> Consideration of inventory carrying cost </h1>

                <table class="table table table-active table-hover">
                    <thead>
                    <tr>
                        <th rowspan="2">Number spare in stock</th>
                        <th colspan="4" class="text-lg-center"> No of failure in given span of time ( {{Session()->has('max_age_sp')?Session()->get('max_age_sp'):''}} Years )</th>

                    </tr>
                    <tr>
                        @foreach(Session()->get('probability_failures') as $key=>$value)
                            <th>{{$key}}</th>

                        @endforeach
{{--                        <th colspan="3">Total</th>--}}
                    </tr>

                    </thead>
                    <tbody>
                    <?php $i = 0; ?>
                    @foreach(Session()->get('optimal_sum_array') as $key=>$value)
                        <?php
                        unset($value['total']);
                        unset($value['string']);
                        ?>
                        <tr>
                            <th>{{$i++}}</th>
                            @foreach($value as $k1=>$v1)

                                    <td>{{round($v1,2)}}</td>
{{--                                @if($k1=='total')--}}
{{--                                    <td>{{$key}}------{{round($value['total'],2)}}</td>--}}
{{--                                @else--}}
{{--                                    <td>--}}
{{--                                        {{$key}}------{{ round($v1,2)}}--}}
{{--                                    </td>--}}
{{--                                @endif--}}


                            @endforeach

                        </tr>

                    @endforeach
                    </tbody>
                </table>



                <hr>

                <h1 class="text-info"> Inventory carrying cost by probability </h1>

                <table class="table table table-active table-hover">
                    <thead>
                    <tr>
                        <th rowspan="2">Number spare in stock</th>
                        <th colspan="4" class="text-lg-center"> Multiplying each carrying cost by corresponding probability </th>

                    </tr>
                    <tr>
                        @foreach(Session()->get('probability_failures') as $key=>$value)
                            <th>{{$key}}</th>

                        @endforeach
                        <th colspan="3">Total</th>
                    </tr>

                    </thead>
                    <tbody>
                    <?php $i = 0; ?>
                    @foreach(Session()->get('optimal_sum_array') as $key=>$value)
                        <tr>
                            <th>{{$i++}}</th>
                            @foreach($value['string'] as $k1=>$v1)
                                    <td>{{$v1 }}</td>
                            @endforeach
                            <td>{{$value['total']}}</td>
                        </tr>

                    @endforeach
                    </tbody>
                </table>







{{--                <hr>--}}
{{--                <h1 class="text-info"> Inventory carrying cost by probability <small>( Multiplying each carrying cost by corresponding probability)</small> </h1>--}}
{{--                <table class="table">--}}
{{--                    <thead class="thead-light">--}}
{{--                    <tr>--}}
{{--                        <th>Number of spare in stock</th>--}}
{{--                        <th>Inventory carrying cost (Total)</th>--}}
{{--                    </tr>--}}
{{--                    </thead>--}}
{{--                    <tbody>--}}


{{--                    @foreach(Session()->get('optimal_sum_array') as $key=>$value)--}}
{{--                        <tr class="">--}}
{{--                            <td>{{$key}}</td>--}}
{{--                            <td>{{$value['total']}}</td>--}}
{{--                        </tr>--}}
{{--                    @endforeach--}}
{{--                    </tbody>--}}
{{--                </table>--}}
            @endif


            <hr>
            @if(Session()->has('grand_total_arr'))

                <h1 class="text-info">Cost of failure + Inventory carrying cost</h1>
                <table class="table">
                    <thead class="thead-light">
                    <tr>
                        <th>Number of spare in stock</th>
                        <th>Cost of failure + Inventory carrying cost (Total)</th>
                    </tr>
                    </thead>
                    <tbody>
                    {{--{{ pr(Session()->get('optimal_sum_array'),0)}}--}}

                    @foreach(Session()->get('grand_total_arr') as $key=>$value)
                        <tr>
                            <td>{{$key}}</td>
                            <td>{{$value}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif



        </div>
    </section>


@endsection

@section('footer-js')
    <script>
        $(document).ready(function () {

            {{--$('#max_age_sp').change(function (e) {--}}
            {{--e.preventDefault();--}}
            {{--var subCatId = $(this).val();--}}
            {{--var form = document.getElementById('calculation');--}}
            {{--form.action = "{{route('updateUserPerformance')}}";--}}
            {{--form.submit();--}}
            {{--return false;--}}
            {{--});--}}

        });
    </script>
@endsection
