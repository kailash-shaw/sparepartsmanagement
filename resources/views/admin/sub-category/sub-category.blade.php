@extends('layout.index')

@section('content')


  <!-- navbar-->
  <!-- Breadcrumb-->
  <div class="breadcrumb-holder">
    <div class="container-fluid">
      <ul class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{url('/')}}"><i class="icon-home"></i> Home</a></li>
        <li class="breadcrumb-item active">sub category</li>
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
                        <select  name="category_id" id="category_id" class=" show-tick form-control"  data-style="btn-outline-primary">
                            <option selected>Select</option>
                          @foreach($category as $cat)
                            <option value="{{$cat['id']}}" {{ isset($data)? decrypt($cat['id'])==decrypt($data->category_id)?'selected':'':'' }}>{{$cat['category_name']}}</option>
                          @endforeach
                        </select>
                      @if ($errors->has('category_id'))
                        <div class="error"><span class="text-small text-gray help-block-none">{{ $errors->first('category_id') }}</span></div>
                      @endif
                    </div>
                  </div>
                </div>

                <div class="line"></div>
                <div class="row">
                  <label class="col-sm-2 form-control-label">Sub category</label>
                  <div class="col-sm-10">
                    <div class="form-group-material">
                      <input id="register-username"
                             type="text"
                             name="sub_category_name"
                             class="input-material"
                             required
                             data-msg-required="Please enter sub category name."
                             value="{{ isset($data)?$data['sub_category_name']:old('sub_category_name') }}"
                      >
                      <label for="register-username" class="label-material">Sub Category Name</label>

                      @if ($errors->has('sub_category_name'))
                        <div class="error"><span class="text-small text-gray help-block-none">{{ $errors->first('sub_category_name') }}</span></div>
                      @endif
                    </div>
                  </div>
                </div>
                <div class="line"></div>
                <div class="row">
                  <label class="col-sm-2 form-control-label">Content</label>
                  <div class="col-sm-10">
                    <div class="form-group-material">
                      <textarea id="editor"
                                name="description">
                          {{ isset($data)?$data['description'] : old('description') }}
                      </textarea>

                      @if ($errors->has('sub_category_name'))
                        <div class="error"><span class="text-small text-gray help-block-none">{{ $errors->first('sub_category_name') }}</span></div>
                      @endif
                    </div>
                  </div>
                </div>

                <div class="line"></div>

                <div class="form-group row">
                  <label class="col-sm-2 form-control-label "></label>
                  <div class="col-sm-10">
                    <div class="i-checks">

                      <input id="register-agree" name="status" type="checkbox" {{ isset($data)?$data['status'] == 1?'checked':'':'checked' }}  value="1"  class="form-control-custom">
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

@section('header-css')
    <!--:-  select picker -:-->
    <link rel="stylesheet" href="{{url('/')}}/vendor/select-picker/css/bootstrap-select.css">
@endsection

@section('header-js') @endsection
@section('footer-js')
    <!--:-  select picker -:-->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.bundle.min.js"></script>
    <script src="{{url('/')}}/vendor/select-picker/js/bootstrap-select.js"></script>

    <!--:- ck editor -:-->
    <script src="{{url('/')}}/vendor/ck-editor/ckeditor.js"></script>
    <script src="{{url('/')}}/vendor/ck-editor/samples/js/customCkeditor.js"></script>



    <script>
        initCkeditor();
        $(document).ready(function () {
            $('#category_id').selectpicker({
                liveSearch: true//
            });
        });

    </script>

@endsection
