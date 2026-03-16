@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('saveunitupdate/'.$id)}}" method="post">
    @csrf
    <div class="row">
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header mt-3">
              <h5 class="card-title">Update Unit</h5>
            </div>
            @foreach($data as $data)
            <div class="row card-body">
              <div class="form-group col-xl-4">
                <label>Apartment</label>
                <input type="text" name="apartment" value="{{$data->apt_name}}" class="form-control" readonly>
              </div><br>
              <div class="form-group col-xl-4">
                <label>Unit name</label>
                <input type="text" name="unitname" value="{{$data->name}}" class="form-control" required>
              </div><br>
              <div class="form-group col-xl-4">
                <label>Category</label>
                <input type="text" name="category" value="{{$data->category}}" class="form-control" required>
              </div><br>
              <div class="form-group col-xl-4">
                <label>Rent</label>
                <input type="number" step="0.01" name="rent" value="{{$data->rent}}" class="form-control" required>
              </div>
              <div class="form-group col-xl-4">
                <label>Deposit</label>
                <input type="number" step="0.01" name="deposit" value="{{$data->deposit}}" class="form-control" required>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </div>
            @endforeach
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
     </form>
      
    </div>
@endsection