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
              <input id="login-username" type="text" name="email" required data-msg="Please enter your username" data-rule-email="true" data-msg-email="Please enter valid email address." class="input-material" value="{{old('email')}}">
              <label for="login-username" class="label-material">Username</label>
            </div>
            <div class="form-group-material">
              <input id="login-password" type="password" name="password" required data-rule-minlength="6" data-msg="Please enter your password" class="input-material">
              <label for="login-password" class="label-material">Password</label>
            </div>
            <div class="form-group text-center">
              <input id="register" type="submit" value="Login" class="btn btn-primary">
            </div>
          </form>
            @if(Auth::check())
{{--                <a href="{{url('forget-password')}}" class="forgot-pass">Forgot Password?</a><small>Do not have an account? </small><a href="{{url('register')}}" class="signup">Signup</a>--}}
            @endif
        </div>
      </div>
    </div>
  </div>



@include('layout.global-js')
@include('layout.footer-js')
</body>
</html>















