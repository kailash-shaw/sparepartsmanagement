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
        <form class="text-left form-validate" action="{{url('register')}}" method="post">
          @csrf
          <div class="form-group-material">
            <input id="register-username" type="text" name="name" required data-msg="Please enter your username" data-rule-minlength="3" class="input-material" value="{{old('name')}}">
            <label for="register-username" class="label-material">Username</label>
          </div>
          <div class="form-group-material">
            <input id="register-email" type="email" name="email" required data-msg="Please enter a valid email address" class="input-material" value="{{old('email')}}">
            <label for="register-email" class="label-material">Email Address      </label>
          </div>
          <div class="form-group-material">
            <input id="register-password" type="password" name="password" required data-msg="Please enter your password" class="input-material" bvalue="{{old('password')}}">
            <label for="register-password" class="label-material">Password        </label>
          </div>
          <div class="form-group-material">
            <input id="register-confirmed" type="password" name="password_confirmation" required data-rule-equalTo="#register-password" data-msg="Please enter your confirmed password" class="input-material" value="{{old('confirmed')}}">
            <label for="register-confirmed" class="label-material">Confirmed Password</label>
          </div>
          {{--<div class="form-group terms-conditions text-center">--}}
            {{--<input id="register-agree" name="registerAgree" type="checkbox" required value="1" data-msg="Your agreement is required" class="form-control-custom">--}}
            {{--<label for="register-agree">I agree with the terms and policy</label>--}}
          {{--</div>--}}
          <div class="form-group text-center">
            <input id="register" type="submit" value="Register" class="btn btn-primary">
          </div>
        </form><small>Already have an account? </small><a href="{{url('login')}}" class="signup">Login</a>
      </div>

    </div>
  </div>

</div>



@include('layout.global-js')
@include('layout.footer-js')
</body>
</html>



























