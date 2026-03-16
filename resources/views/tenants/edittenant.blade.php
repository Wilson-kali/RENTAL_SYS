@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('savetenantupdate/'.$idno)}}" method="post">
    @csrf
    <div class="row">
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header mt-3">
              <h5 class="card-title">Update tenant profile</h5>
            </div>
            @foreach($data as $data)
            <div class="row card-body">
              <div class="form-group col-xl-4">
                <label>First name</label>
                <input type="text" name="fname" value="{{$data->first_name}}" class="form-control" required>
              </div><br>
              <div class="form-group col-xl-4">
                <label>last name</label>
                <input type="text" name="lname" value="{{$data->last_name}}" class="form-control" required>
              </div><br>
              <div class="form-group col-xl-4">
                <label>ID no</label>
                <input type="number" name="idno" value="{{$data->id_no}}" class="form-control" required>
              </div><br>
              <div class="form-group col-xl-4">
                <label>Phone no</label>
                <input type="text"  name="phone" value="{{$data->phone_no}}" class="form-control" required>
              </div>
              <div class="form-group col-xl-4">
                <label>Email</label>
                <input type="email"  name="email" value="{{$data->email}}" class="form-control" required>
              </div>
              <div class="form-group col-xl-4">
                <label>Email</label>
                <input type="email"  name="email" value="{{$data->email}}" class="form-control" required>
              </div>
              <div class="form-group col-xl-4">
                <label>Payment day</label>
                <input type="number"  name="expdate" value="{{$data->payment_date}}" class="form-control" required>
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