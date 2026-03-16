@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
          <div class="card">
            <div class=" mt-3">
              <b><h5 class="card-title">Users</h5></b>
            </div>
            <div class="card-body">
             <table id="dataTable" class="table  table-bordered table-striped">
                <thead>
                <tr>
                <th>#</th>
                <th>Name</th>
                <th>Account</th>
                <th>Email</th>
                <th>Action</th>
              </tr>
                </thead>
              @foreach($data as $key=>$item)
              <tr>
                <td>{{$key+1}}</td>
                 <td>{{$item->fname}}&nbsp;{{$item->lname}}</td>
                 <td>
                    @if(($item->account_status)==0)
                    <div style="color:blue">Active</div>
                    @else
                    <div style="color:red">Inactive</div>
                    @endif
                 </td>
                 <td>{{$item->email}}</td>
                 <td>
                 <div class="btn-group ">
                        <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                        <div class="dropdown-menu col-md-2" >           
                        <!--<a class=" dropdown-item"  href="#"><i class="fa fa-fw fa-eye"></i>View</a>--> 
                        @if(($item->account_status)==0)   
                        <a class=" dropdown-item"  href="{{url('deactivateuser/'.$item->id)}}"><i class="fa fa-fw fa-ban"></i>deactivate</a> 
                        @else
                        <a class=" dropdown-item"  href="{{url('activateuser/'.$item->id)}}"><i class="fa fa-fw fa-check"></i>Activate</a> 
                        @endif
                </div>
                 </td>
              </tr>
              @endforeach
             </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
      </div>
      
    </div>
@endsection