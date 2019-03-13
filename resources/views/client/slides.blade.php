@extends('layout.index')

@section('header-css')

  <style>

    .carousel-inner {
      height: 85vh;
      min-height: 300px;

    } .carousel-inner {
            background: no-repeat center center scroll;
            -webkit-background-size: 100% 100%;
            -moz-background-size: 100% 100%;
            -o-background-size: 100% 100%;
            background-size: 100% 100%;

    }
    nav.navbar a .menu-btn{
      padding-top: 5px !important;
    }
    .carousel-caption {
      text-align: left;
      top: 30px;
      left:8%;
      right:5%;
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
        <li class="breadcrumb-item active">{{$data[0]['category_name']}}</li>
      </ul>
    </div>
  </div>


  <section class="forms">
    <div class="container-fluid">
      <!-- Page Header-->
      {{--<header>--}}
      {{--<h1 class="h3 display">Category</h1>--}}
      {{--</header>--}}
    @foreach($data as $key=>$value)
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header  d-flex align-items-center">
                <h4>{{ $value['category_name'] }}</h4>

                @if( Session()->has('msg') )
                  <spane class="card-text text-success offset-1">
                    {{ Session()->get('msg') }}
                  </spane>
                @endif
              </div>
              <div class="card-body">
                <p>{!! $value['cat_desc'] !!}</p>
                <header>
                  <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" data-interval="false" >
                    <ol class="carousel-indicators">

                      @foreach($value['active_sub_category'] as $key=>$sub_cat)
                        <li data-target="#carouselExampleIndicators" data-slide-to="{{$key}}" class="{{$key==0?'active':''}}" data-placement="bottom" data-toggle="tooltip" title="{{$key+1}}">{{$key+1}}</li>
                      @endforeach
                    </ol>


                    <div class="carousel-inner" role="listbox" style="background-image: url('{{url('public/spare-parts-management/bg-images', $value['bg_image'])}}')">
                    @foreach($value['active_sub_category'] as $key=>$sub_cat)

                      <!-- Slide {{$key}} - Set the background image for this slide in the line below -->
                        <div class="carousel-item {{$key==0?'active':''}}">
                          <div class="carousel-caption d-none d-md-block custom-caption">
                            <h1>{{ $sub_cat['sub_category_name'] }}</h1>
                            {!! $sub_cat['description'] !!}
                          </div>
                        </div>

                    @endforeach
                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev" style="width: 15%;">
                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                      <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next" style="width: 15%;">
                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                      <span class="sr-only">Next</span>
                    </a>
                  </div>


                </header>
              </div>
            </div>
          </div>

        </div>
      @endforeach

      <p></p>
    </div>
  </section>


@endsection

