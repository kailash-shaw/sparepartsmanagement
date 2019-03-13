<!DOCTYPE html>
<html>
<head>
    @include('layout.meta')

    @include('layout.global-css')

    @include('layout.header-css')

    @include('layout.header-js')

    @yield('header-css')

    @yield('header-js')
</head>
<body>
<!-- Side Navbar -->
@include('layout.top-menu')

<div class="page">
    <!-- navbar-->
@include('layout.left-menu')
@yield('content')
    @include('layout.footer')
</div>

@include('layout.global-js')
@include('layout.footer-js')

@yield('footer-js')
</body>
</html>