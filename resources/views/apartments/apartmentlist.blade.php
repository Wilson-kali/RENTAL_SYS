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
              <h5 class="card-title">Apartment list</h5>
            </div>
            <div class="card-body">
             <div>
             <button type="button" class="btn btn-default rounded-pill btn-success" data-backdrop="false" data-toggle="modal" data-target="#modal-lg">
                 <i class="fas fa fa-plus"></i>&nbsp;Add Apartment
              </button>
             <form action="{{url('addapartment')}}" method="post">
              @csrf
             <div class="modal fade mt-5" id="modal-lg">
              <div class="modal-dialog modal-lg">
                <div class="modal-content" style="background-color:#F9F4F3">
                  <div class="modal-header">
                    <h4 class="modal-title">Add Apartment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="row modal-body">
                  <div class="form-group col-xl-6">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                  </div>
                  <div class="form-group col-xl-6">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" required>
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
             <table id="ex2" class="table datatable table-bordered table-striped">
              <thead>
              <tr>
                <td>#</td>
                <td>Name</td>
                <td>Location</td>
                <td>Action</td>
              </tr>
              </thead>
              <tbody>
              @foreach($item as $key=>$item)
              <tr>
                <td>{{$key+1}}</td>
                 <td>{{$item->apt_name}}</td>
                 <td>{{$item->apt_location}}</td>
                 <td>
                 <div class="btn-group ">
                        <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                        <div class="dropdown-menu col-md-2" >           
                        <a class=" dropdown-item"  href="{{url('aptunits/'.$item->id)}}"><i class="fa fa-fw fa-eye"></i>View units</a>        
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