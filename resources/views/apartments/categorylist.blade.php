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
            <div class="mt-3">
              <b><h5 class="card-title">Category list</h5></b>
            </div>
            <div class="card-body">
             <div>
             <button type="button" class="btn btn-default btn-success" data-backdrop="false" data-toggle="modal" data-target="#modal-lg">
                 <i class="fas fa fa-plus"></i>&nbsp;Add category
              </button>
             <form action="{{url('addcategory')}}" method="post">
              @csrf
             <div class="modal fade mt-5" id="modal-lg">
              <div class="modal-dialog modal-lg">
                <div class="modal-content" style="background-color:#F9F4F3">
                  <div class="modal-header">
                    <h4 class="modal-title">Add category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="row modal-body">
                  <div class="form-group col-xl-6">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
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
             <table id="dataTable" class="table datatable table-bordered">
              <tr>
                <td>#</td>
                <td>Name</td>
              </tr>
              @foreach($units as $key=>$item)
              <tr>
                <td>{{$key+1}}</td>
                 <td>{{$item->category_name}}</td>
              </tr>
              @endforeach
             </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
      </div>
     </form>
      
    </div>
@endsection