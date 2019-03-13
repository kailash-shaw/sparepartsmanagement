@extends('layout.index')


@section('header-css')

@endsection
@section('content')


  <!-- navbar-->
  <!-- Breadcrumb-->
  <div class="breadcrumb-holder">
    <div class="container-fluid">
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{url('/')}}"><i class="icon-home"></i> Home</a></li>
        <li class="breadcrumb-item active">category</li>
      </ul>
    </div>
  </div>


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
              <h4>Create Category </h4>
              @if( Session()->has('msg') )
                <spane class="card-text text-success offset-1">
                  {{ Session()->get('msg') }}
                </spane>
              @endif
            </div>
            <div class="card-body">
              <form class="form-horizontal form-validate" method="post" action="{{ url($url) }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                  <label class="col-sm-2 form-control-label">Category</label>
                  <div class="col-sm-10">
                    <div class="form-group-material">
                      <input id="register-username"
                             type="text"
                             name="category_name"
                             class="input-material"
                             required
                             data-msg-required="Please enter category name."
                             value="{{ isset($data)?$data->category_name:old('category_name') }}"
                      >
                      <label for="register-username" class="label-material">Category Name</label>

                      @if ($errors->has('category_name'))
                        <div class="error"><span class="text-small text-gray help-block-none">{{ $errors->first('category_name') }}</span></div>
                      @endif
                    </div>
                  </div>
                </div>
                <div class="line"></div>
                <div class="row">
                  <label class="col-sm-2 form-control-label">Description</label>
                  <div class="col-sm-10">
                    <div class="form-group-material">
                      <textarea id="editor"
                                class="input-material"
                                name="cat_desc">{{ isset($data)?$data->cat_desc:old('cat_desc') }}</textarea>
                      @if ($errors->has('sub_category_name'))
                        <div class="error"><span class="text-small text-gray help-block-none">{{ $errors->first('sub_category_name') }}</span></div>
                      @endif
                    </div>
                  </div>
                </div>
                <div class="line"></div>
                <div class="row">
                  <label class="col-sm-2 form-control-label">Back Ground Image</label>
                  <div class="col-sm-7">
                    <div class="form-group-material">
                         <div class="form-group inputDnD">
                            <label class="sr-only" for="inputFile">File Upload</label>
                            <input type="file" name="bg_image" class="form-control-file text-primary font-weight-bold" id="inputFile" accept="image/*" onchange="readUrl(this)" data-title="Drag and drop a file">
                          </div>
                          <button type="button" class="btn btn-primary btn-block" onclick="document.getElementById('inputFile').click()">Add Image</button>
                    </div>
                  </div>
                  @if(isset($data))
                    <img class="img-thumbnail mx-auto d-block col-sm-2" src="{{url('/')}}/public/spare-parts-management/bg-images/{{$data->bg_image}}" alt="{{$data->bg_image}}"  style="height: 110px;">
                  @endif

                </div>
                <div class="line"></div>

                <div class="form-group row">
                  <label class="col-sm-2 form-control-label "></label>
                  <div class="col-sm-10">
                    <div class="i-checks">

                      <input id="register-agree" name="status" type="checkbox" {{ isset($data)?$data->status == 1?'checked':'':'checked' }}  value="1"  class="form-control-custom">
                      <label for="register-agree">Status</label>


                    </div>
                  </div>
                </div>

                <div class="line"></div>
                <div class="form-group row">
                  <div class="col-sm-4 offset-sm-2 form-inline">


                    <div class="input-group">
                      <div class="input-group-prepend">
                        <div class="input-group-text btn-danger text-dark"><i class="fa fa-close"></i></div>
                      </div>
                      <a  href="{{url('admin/category/list')}}" class="btn btn-outline-danger">Cancel </a>
                    </div>
                    <div class="input-group offset-1">
                      <div class="input-group-prepend">
                        <div class="input-group-text btn-info text-dark"><i class="fa fa-save"></i></div>
                      </div>
                      <button type="submit" class="btn btn-outline-info">Save</button>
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

@endsection

@section('header-css') @endsection

@section('header-js') @endsection

@section('footer-js')

  <!--:- ck editor -:-->
  <script src="{{url('/')}}/vendor/ck-editor/ckeditor.js"></script>
  <script src="{{url('/')}}/vendor/ck-editor/samples/js/customCkeditor.js"></script>

  <script>
      function readUrl(input) {

          if (input.files && input.files[0]) {
              let reader = new FileReader();
              reader.onload = (e) => {
                  let imgData = e.target.result;
                  let imgName = input.files[0].name;
                  input.setAttribute("data-title", imgName);
                  console.log(e.target.result);
              }
              reader.readAsDataURL(input.files[0]);
          }

      }

      initCkeditor();
  </script>

@endsection