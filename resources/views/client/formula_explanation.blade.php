@extends('layout.index')

@section('header-css')
@endsection

@section('content')

    <!-- Custom styles for this template -->
    <!-- Breadcrumb-->
    <div class="breadcrumb-holder">
        <div class="container-fluid">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/')}}"><i class="icon-home"></i> Home</a></li>
                <li class="breadcrumb-item active text-danger">formula explanation</li>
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
                            <div class="jumbotron-fluid" style="width: 100%; height:450px;">

                                @include('spare_details.formula_details')
                            </div>
                        </div>
                    </div>
                </div>
            </section>



        </div>
    </section>


@endsection

@section('footer-js')

@endsection
