<script src="{{url('/')}}/js/grasp_mobile_progress_circle-1.0.0.min.js"></script>
<script src="{{url('/')}}/vendor/jquery.cookie/jquery.cookie.js"> </script>
<script src="{{url('/')}}/vendor/chart.js/Chart.min.js"></script>
<script src="{{url('/')}}/vendor/jquery-validation/jquery.validate.min.js"></script>
<script src="{{url('/')}}/vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js"></script>
{{--<script src="{{url('/')}}/js/charts-home.js"></script>--}}
<!-- Main File-->
<script src="{{url('/')}}/js/front.js"></script>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>