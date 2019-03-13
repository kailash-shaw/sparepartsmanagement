@extends('layout.index')

@section('content')


    <!-- navbar-->
    <!-- Breadcrumb-->
    <div class="breadcrumb-holder">
        <div class="container-fluid">
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/')}}"><i class="icon-home"></i> Home</a></li>
                <li class="breadcrumb-item active">category</li>
                <li class="breadcrumb-item active">list</li>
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
                            <h4>Category List</h4>

                            <a href="{{url('/admin/category/create')}}" class="btn btn-primary offset-10"> Add</a>

                        </div>
                        <div class="card-body">

                            <table id="category_list" class="table table-striped table-bordered" style="width:100%">
                                <thead class="bg-primary text-dark">
                                <tr>
                                    <th>sl</th>
                                    <th >Name</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($data as $key => $category)
                                <tr>
                                    <td> {{ $key+1 }}.</td>
                                    <td> {{ $category['category_name'] }} </td>
                                    <td class="text-center">
                                        <span class="badge badge-{{ $category['status']==1?'success':'danger' }}">{{ $category['status']==1?'active':'Inactive' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <a class="btn btn-outline-primary" href="{{url('admin/category/edit')}}/{{ $category['id'] }}">edit</a>
                                        <a class="btn btn-outline-danger cat_delete" href="{{url('admin/category/list')}}" data-id="{{$category['id']}}">delete</a>
                                    </td>
                                </tr>
                                @endforeach


                                </tfoot>
                            </table>
                        </div>

                    </div>
                    </div>
                </div>
            </div>
    </section>

@endsection

@section('header-css')

@endsection

@section('header-js')


@endsection


@section('footer-js')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.0/jquery-confirm.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>



    <script type="text/javascript" >
        $(document).ready(function() {
             $('#category_list').DataTable();
            $('.cat_delete').click(function (e) {
                e.preventDefault();
                var catId= $(this).data('id');
                $.confirm({
                    title: 'Delete !',
                    content: 'Are you sure want to delete category?',
                    autoClose: 'cancel|10000',
                    type: 'blue',
                    icon: 'fa fa-trash',
                    typeAnimated: true,
                    buttons: {
                        deleteUser: {
                            text: 'delete user',
                            btnClass: 'btn-blue',
                            action: function () {
                                $.ajax({
                                    type        : 'POST',
                                    url         : '{{ url('/admin/category/list')}}',
                                    data        : {id:catId}, // our data object
                                    dataType    : 'json',
                                    success:function (data) {
                                        if(data.status==1){
                                            $.alert(data.msg);
                                        }
                                    }
                                })
                            }
                        },
                        cancel:{
                            btnClass: 'btn-danger',
                            action:function () {
                                //$.alert('action is canceled')
                            }
                        }
                    }
                });
            });

        });



        @if(Session()->has('alert-type'))
             $.alert('{{Session()->get('msg')}}');
        @endif
    </script>

@endsection