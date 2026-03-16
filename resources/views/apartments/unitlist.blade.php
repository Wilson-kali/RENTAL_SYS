@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <div class="card">
              <div class="mt-3">
                <b><h5 class="card-title">Units</h5></b>
              </div>
              <!-- /.card-header -->
              <div class="card-body">          
                <table id="ex2" class="table table-bordered table-striped">
                <thead>
                <th>#</th>
                <th>Unit</th>
                <th>Apartment</th>
                <th>Category</th>
                <th>Status</th>
                <th>Rent(Ksh)</th>
                <th>Deposit(Ksh)</th> 
                <th>Action</th>
              </thead>
              <tbody>
              @foreach($aptunits as $key=>$aptunit)
                <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$aptunit->name}}</td>
                    <td>{{$aptunit->apt_name}}</td>
                    <td>{{$aptunit->category}}</td>
                    <td>
                        @if(($aptunit->occupied_status)==0)
                        <div class="badge bg-orange">
                        Vacant
                        @else
                        <div class="badge bg-primary">
                        Occupied
                        @endif
                    </td>
                    <td>{{number_format($aptunit->rent,2)}}</td>
                    <td>{{number_format($aptunit->deposit,2)}}</td>
                    <td>
                    <div class="btn-group ">
                        <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                        <div class="dropdown-menu col-md-2" >           
                        <a class=" dropdown-item"  href="{{url('editapartmentunit/'.$aptunit->id)}}"><i class="fa fa-fw fa-eye"></i>Edit</a>        
                    </div>
                    </td>
                </tr> 
              @endforeach
              </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
    </div>
@endsection