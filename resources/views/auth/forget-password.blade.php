<!DOCTYPE html>
<html>
<head>
  @include('layout.meta')

  @include('layout.global-css')

  @include('layout.header-css')

  @include('layout.header-js')

</head>
<body>
<!-- Side Navbar -->



  <div class="page login-page">
    <div class="container">
      <div class="form-outer text-center d-flex align-items-center">
        <div class="form-inner">
          <div class="logo text-capitalize">
            <strong class="text-primary"> Spare Parts Management  </strong> <span >  Mathematical Approach </span>
          </div>

          @include('layout.error-msg')

          <form  class="text-left form-validate" action="{{url('authenticate')}}" method="post">
            @csrf
            <div class="form-group-material">
              <input id="email" type="email" name="email" required data-msg="Please enter a valid email address" class="input-material" value="{{old('email')}}">
              <label for="email" class="label-material">Username</label>
            </div>
            <div class="form-group text-center">
              <input id="register" type="submit" value="Reset" class="btn btn-primary">
            </div>
          </form><a href="{{url('login')}}" class="forgot-pass">Login</a><small>Do not have an account? </small><a href="{{url('register')}}" class="signup">Signup</a>
        </div>
      </div>
    </div>
  </div>



@include('layout.global-js')
@include('layout.footer-js')
</body>
</html>















