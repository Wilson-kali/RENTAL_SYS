@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    @csrf
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header mt-3">
              <h5 class="card-title">Apartment units</h5>
            </div>
            <div class="card-body">
             <table class="table table-bordered ">
              @foreach($apt as $apt)
              <tr>
                <td><b>Apartment ID</b> <br>#{{$apt->id}}</td>
                <td><b>Name</b><br> {{$apt->apt_name}}</td>
                <td><b>Location</b><br> {{$apt->apt_location}}</td>
                <td><b>Created on</b><br> {{\Carbon\Carbon::parse($apt->created_at)->format('M jS Y')}}</td>
              </tr>
              @endforeach
             </table><br>
             <div>
             <button type="button" class="btn btn-default rounded-pill btn-success" data-backdrop="false" data-toggle="modal" data-target="#modal-lg">
                 <i class="fas fa fa-plus"></i>&nbsp;Add Unit
              </button>
             <form action="{{url('addaptunit/'.$id)}}" method="post">
              @csrf
             <div class="modal fade mt-5" id="modal-lg">
              <div class="modal-dialog modal-lg">
                <div class="modal-content" style="background-color:#F9F4F3">
                  <div class="modal-header">
                    <h4 class="modal-title">Add unit</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="row modal-body">
                  <div class="form-group col-xl-4">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                  </div>
                  <div class="form-group col-xl-4">
                    <label>Category</label>
                    <select name="category" class="form-control">
                        @foreach($category as $category)
                        <option value="{{$category->category_name}}">{{$category->category_name}}</option>
                        @endforeach
                    </select>
                  </div>
                  <div class="form-group col-xl-4">
                    <label>Rent(Ksh)</label>
                    <input type="number" name="rent" class="form-control" required>
                  </div>
                  <div class="form-group col-xl-4">
                    <label>Deposit(Ksh)</label>
                    <input type="number" name="deposit" class="form-control" required>
                  </div>
                  </div>
                  <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                  </div>
                  </form>
                </div>
                <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
            </div>
            <!-- /.modal -->
             </div><br>
             <table id="ex2" class="table datatable table-bordered">
             <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Category</th>
                <th>Status</th>
                <th>Rent(Ksh)</th>
                <th>Deposit(Ksh)</th>
                <th>Action</th>
              </tr>
              </thead>
              <tbody>
              @foreach($aptunits as $key=>$aptunit)
                <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$aptunit->name}}</td>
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
     </form>
      
    </div>
@endsection