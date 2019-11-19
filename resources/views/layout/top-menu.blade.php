<nav class="side-navbar">
    <div class="side-navbar-wrapper">
        <!-- Sidebar Header    -->
        <div class="sidenav-header d-flex align-items-center justify-content-center">
            <!-- User Info-->
            <div class="sidenav-header-inner text-center">
                <img src="{{url('/')}}/img/photos/img_avatar1.png" alt="person" class="img-fluid rounded-circle">
                <h2 class="h5">@if(Auth::check()) {{ Auth()->user()->name }} @endif </h2><span>Web Developer</span>
            </div>
            <!-- Small Brand information, appears on minimized sidebar-->
            <div class="sidenav-header-logo"><a href="index.html" class="brand-small text-center">
                    <strong>K</strong><strong class="text-primary">S</strong></a></div>
        </div>
        <!-- Sidebar Navigation Menus-->
{{--        <div class="main-menu">--}}
{{--            <h5 class="sidenav-heading">Main</h5>--}}
{{--            <ul id="side-main-menu" class="side-menu list-unstyled">--}}
{{--                <li class="{{ setActive('admin/category') }}"><a href="{{url('admin/category/list')}}"> <i class="icon-bill"></i> Category</a></li>--}}
{{--                <li class="{{ setActive('admin/sub-category') }}"><a href="{{url('admin/sub-category/list')}}"> <i class="icon-home"></i> Sub Category </a></li>--}}
{{--            </ul>--}}
{{--        </div>--}}




{{--        <div class="admin-menu">--}}
{{--        <h5 class="sidenav-heading">Second menu</h5>--}}
{{--        <ul id="side-admin-menu" class="side-menu list-unstyled">--}}

{{--            @foreach(clientLeftMenu() as $key=>$value)--}}
{{--                <li class="{{ setActive('client/demo') }}">--}}
{{--                    <a href="{{url('client/demo', $value)}}"> <i class="icon-flask"> </i>--}}
{{--                        {{$key}}--}}
{{--                    </a>--}}
{{--                </li>--}}
{{--            @endforeach--}}
{{--                <li class="{{ setActive('result') }}">--}}
{{--                    <a href="{{url('client/calculation')}}"> <i class="icon-bill"> </i>--}}
{{--                        Calculation--}}
{{--                    </a>--}}
{{--                </li>--}}

{{--            <!--<li>--}}
{{--                <a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse">--}}
{{--                    <i class="icon-interface-windows"></i>Example dropdown--}}
{{--                </a>--}}
{{--                <ul id="exampledropdownDropdown" class="collapse list-unstyled ">--}}
{{--                    <li><a href="#">Page</a><div class="badge badge-info">Special</div></li>--}}
{{--                    <li><a href="#">Page</a></li>--}}
{{--                    <li><a href="#">Page</a></li>--}}
{{--                </ul>--}}
{{--            </li>-->--}}
{{--        </ul>--}}
{{--        </div>--}}
        <div class="admin-menu">
        <h5 class="sidenav-heading">Menu</h5>
        <ul id="side-admin-menu" class="side-menu list-unstyled">
                <li class="{{ setActive('calculation') }}{{ setActive('result') }}">
                    <a href="{{url('calculation')}}"> <i class="icon-bill"> </i>
                        Calculation
                    </a>
                </li>
                <li class="{{ setActive('formula-explanations') }}{{ setActive('result') }}">
                    <a href="{{url('formula-explanations')}}"> <i class="icon-grid"> </i>
                        Formula Explanations
                    </a>
                </li>

            <!--<li>
                <a href="#exampledropdownDropdown" aria-expanded="false" data-toggle="collapse">
                    <i class="icon-interface-windows"></i>Example dropdown
                </a>
                <ul id="exampledropdownDropdown" class="collapse list-unstyled ">
                    <li><a href="#">Page</a><div class="badge badge-info">Special</div></li>
                    <li><a href="#">Page</a></li>
                    <li><a href="#">Page</a></li>
                </ul>
            </li>-->
        </ul>
        </div>




    </div>
</nav>
