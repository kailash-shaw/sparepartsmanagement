@if( Session()->has('alert-type') )
    <div class="alert {{Session()->has('alert-type')?Session()->get('alert-type'):'info'}} small"  role="alert">
        <strong> {{ Session()->has('msg')?Session()->get('msg'):'' }}</strong>
    </div>
@endif


@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="list-group list-inline">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


