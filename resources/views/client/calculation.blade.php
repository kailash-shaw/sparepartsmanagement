<?php

$max_age_sp = Session()->has('max_age_sp') ? Session()->get('max_age_sp') : 0;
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
    </style>
@endsection

@section('content')

    <!-- Custom styles for this template -->
    <!-- Breadcrumb-->
    <div class="breadcrumb-holder">
        <div class="container-fluid">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/')}}"><i class="icon-home"></i> Home</a></li>
                <li class="breadcrumb-item active text-danger">Calculation</li>
            </ul>
        </div>
    </div>


    <section class="forms">
        <div class="container-fluid">


            <section class="forms">
                <div class="container-fluid">
                    <p></p>
                    <!-- Page Header-->
                    {{--<header>--}}
                    {{--<h1 class="h3 display">Category</h1>--}}
                    {{--</header>--}}


                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header  d-flex align-items-center">
                                    <h4 class="text-info">Put the data and get the figure  </h4>
                                    @if( Session()->has('msg') )
                                        <spane class="card-text text-success offset-1">
                                            {{ Session()->get('msg') }}
                                        </spane>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <form class="form-horizontal form-validate" method="post" action="{{ url($url) }}"
                                          enctype="multipart/form-data" id="calculation">
                                        @csrf
                                        <div class="row">
                                            <label class="col-sm-4 form-control-label">
                                                Specified span of time under consideration
                                            </label>
                                            <div class="col-sm-8">
                                                <div class="form-group-material">

                                                    <input type="number"
                                                           name="max_age_sp"
                                                           min="1"
                                                           class="input-material"
                                                           id="max_age_sp"
                                                           required
                                                           data-msg-required="Please enter spare part cost."
                                                           data-msg-min="Please max age of spare parts."
                                                           value="{{ $max_age_sp?$max_age_sp:'' }}">
                                                    <label for="max_age_sp" class="label-material">
                                                        Specified span of time under consideration
                                                    </label>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="line"></div>
                                        <div class="row">
                                            <label class="col-sm-12 form-control-label">Performance during specified span of time under consideration </label>
                                            <div class="col-sm-12">
                                                <div class="form-group-material">
                                                    <br>
                                                    <table class="table table-bordered">
                                                        <tbody>
                                                        <tr>
                                                            <th scope="row">Details of source/User</th>
                                                            @for($x=1;$x<=10;$x++)
                                                                <td>{{$x}}</td>
                                                            @endfor
                                                        </tr>

                                                        <tr>
                                                            <th scope="row">Data or record of failures</th>

                                                            @for($x=0;$x<=9;$x++)
                                                                <td>
                                                                    <input id="user_data_record_{{$x}}"
                                                                           type="number"
                                                                           min="0"
                                                                           name="user_data_record[]"
                                                                           class="input-material"
                                                                           required
                                                                           placeholder="{{$x}} times"
                                                                           data-msg-required="Please enter user data record."
                                                                           value="{{ array_key_exists($x, $user_data_record)?$user_data_record[$x]:0}}">
                                                                </td>
                                                            @endfor
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="line"></div>
                                        <div class="row">
                                            <label class="col-sm-4 form-control-label">Value/Cost of spare parts  </label>
                                            <div class="col-sm-8">
                                                <div class="form-group-material">
                                                    <input id="spare_part_cost"
                                                           type="number"
                                                           min="1"
                                                           name="spare_part_cost"
                                                           class="input-material"
                                                           required
                                                           data-msg-required="Please enter spare part cost."
                                                           data-msg-min="Please provide spare parts cost."
                                                           value="{{ $spare_part_cost?$spare_part_cost:'' }}">

                                                    <label for="spare_part_cost" class="label-material">
                                                        Spare part cost
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="line"></div>
                                        <div class="row">
                                            <label class="col-sm-4 form-control-label">Stock out cost</label>
                                            <div class="col-sm-8">
                                                <div class="form-group-material">

                                                    <input id="stock_out_cost"
                                                           type="number"
                                                           min="1"
                                                           name="stock_out_cost"
                                                           class="input-material"
                                                           required
                                                           data-msg-required="Please enter stock out cost."
                                                           data-msg-min="Please provide stock out cost."
                                                           value="{{ $stock_out_cost?$stock_out_cost:'' }}">

                                                    <label for="stock_out_cost" class="label-material">
                                                        Stock out cost
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="line"></div>
                                        <div class="row">
                                            <label class="col-sm-4 form-control-label">
                                                Rate of interest on working capital
                                            </label>
                                            <div class="col-sm-8">
                                                <div class="form-group-material">

                                                    <input id="rate_of_interest"
                                                           type="number"
                                                           min="0"
                                                           name="rate_of_interest"
                                                           class="input-material"
                                                           required
                                                           data-msg-required="Please enter rate of interest."
                                                           value="{{ $rate_of_interest?$rate_of_interest:'' }}">
                                                    <label for="rate_of_interest" class="label-material">
                                                        Rate of interest
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="line"></div>
                                        <div class="row">
                                            <label class="col-sm-4 form-control-label">Spare part in stock</label>
                                            <div class="col-sm-8">
                                                <div class="form-group-material">

                                                    <input id="total_spare_in_stock"
                                                           type="number"
                                                           min="0"
                                                           name="total_spare_in_stock"
                                                           class="input-material"
                                                           required
                                                           data-msg-required="Please enter total spare in stock."
                                                           value="{{ $total_spare_in_stock?$total_spare_in_stock:'' }}">

                                                    <label for="total_spare_in_stock" class="label-material">
                                                        Total spare in stock
                                                    </label>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <label class="col-sm-4 form-control-label">Inventory carrying cost
                                                 <br><small>(In percentage, per annum)</small></label>
                                            <div class="col-sm-8">
                                                <div class="form-group-material">

                                                    <input id="inventory_carrying_cost_rate"
                                                           type="number"
                                                           min="1"
                                                           name="inventory_carrying_cost_rate"
                                                           class="input-material"
                                                           required
                                                           data-msg-required="Please enter inventory carrying cost rate per."
                                                           value="{{ $inventory_carrying_cost_rate?$inventory_carrying_cost_rate:'' }}">
                                                    <label for="inventory_carrying_cost_rate" class="label-material">
                                                        Rate per annum
                                                    </label>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="line"></div>
                                        <div class="form-group row">
                                            <div class="col-sm-4 offset-sm-4 form-inline">


                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text btn-warning text-dark">
                                                            <i class="fa fa-refresh"></i>
                                                        </div>
                                                    </div>
                                                    <button type="reset" class="btn btn-outline-warning rounded-right">Reset</button>
                                                </div>
                                                <div class="input-group offset-1">
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text btn-info text-dark">
                                                            <i class="fa fa-check-square-o"></i>
                                                        </div>
                                                    </div>

                                                    <button type="submit" class="btn btn-outline-info rounded-right">Check Result</button>
                                                </div>


                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>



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
