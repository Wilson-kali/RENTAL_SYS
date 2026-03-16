@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid ">
    @include('layouts.partials.flashmsg')
    <div class="card">
              <div class="mt-3">
                <b><h5 class="card-title">Tenants list</h5></b>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="ex2" class="table datatable table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>ID no</th>
                    <th>Email</th>
                    <th>Apartment</th>
                    <th>Location</th>
                    <th>Unit</th>
                    <th>Category</th>
                    <th>Phone</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($clients as $key=>$client)
                  <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$client->first_name}}&nbsp;{{$client->last_name}}</td>
                    <td>{{$client->id_no}}</td>
                    <td>{{$client->email}}</td>
                    <td>{{$client->apt_name}}</td>
                    <td>{{$client->apt_location}}</td>
                    <td>{{$client->name}}</td>
                    <td>{{$client->category}}</td>
                    <td>{{$client->phone_no}}</td>
                    <td>  
                    <div class="btn-group ">
                        <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                        <div class="dropdown-menu col-md-2" >  
                             
                        <a class=" dropdown-item" href="{{url('tenantprofile/'.$client->id_no)}}"><i class="fa fa-fw fa-eye"></i>View</a>
                        @if((Auth::user()->role)=='admin') 
                        <a class=" dropdown-item" href="{{url('edittenantprofile/'.$client->id_no)}}"><i class="fa fa-edit"></i>Edit</a>                  
                        <a class=" dropdown-item" href="{{url('addtunit/'.$client->id_no)}}"><i class="fa fa-plus"></i>Add unit</a> 
                        <a class=" dropdown-item" href="{{url('deletetenant/'.$client->id_no)}}" onclick="return confirm('Are you sure you want to delete this tenant? This will remove all related records.')"><i class="fa fa-trash"></i>Delete</a>
                        @endif
                        <a class=" dropdown-item" href="{{url('unitwaterbill/'.$client->id_no)}}"><i class="fa fa-plus"></i>Water bill</a> 
                        <a class=" dropdown-item" href="{{url('tenantagreement/'.$client->id_no)}}" target="_blank"><i class="fa fa-download"></i>Agreement</a>    
                        <!--<a class=" dropdown-item"  href="{{url('newwaterbill/'.$client->id_no)}}"><i class="fa fa-fw fa-plus"></i>Add water bill</a> 
                        <a class=" dropdown-item" href="{{url('deactivatetenant/'.$client->id_no)}}"><i class="fa fa-ban"></i>Deactivate</a>       
                        <a class=" dropdown-item"  href="{{url('activatetenant/'.$client->id_no)}}"><i class="fa fa-fw fa-check"></i>Activate</a>
                        -->
                        </div>
                      </td>
                  </tr>
                  @endforeach
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
    </div>
@endsection