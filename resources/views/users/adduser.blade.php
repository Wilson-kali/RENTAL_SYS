@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
<main>
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('savenewuser')}}" method="post">
    @csrf
    <div class="row mt-3">
        <div class="col-md-9">
          <div class="card card-secondary">
            <div class="card-header">
              <h5 class="card-title">Add user</h5>
            </div>
            <div class="row card-body">

              <div class="form-group col-xl-6">
                <label>First Name</label>
                <input type="text" name="fname" class="form-control" required>
              </div>
              <div class="form-group col-xl-6">
                <label>Last Name</label>
                <input type="text" name="lname" class="form-control" required>
              </div>
              <div class="form-group col-xl-4">
                <label>ID no.</label>
                <input type="text" name="idno" class="form-control" required>
              </div>
              <div class="form-group col-xl-4">
                <label>Role</label>
                <select name="role" id="roler" class="form-control custom-select">
                  <option selected disabled>Role..</option>
                  <option value="caretaker">Caretaker</option>
                  <option value="admin">Admin</option>
                </select>
              </div>
              <div class="form-group col-xl-4" id="roled" style="display:none">
                <label>Apartment</label>
                <select name="apartment"  class="form-control custom-select">
                  <option selected disabled>Apartment..</option>
                  @foreach($apartment as $apartment)
                  <option value="{{$apartment->id}}">{{$apartment->apt_name}}</option>
                  @endforeach
                </select>
              </div>
              <div class="form-group col-xl-4">
                <label>Gender</label>
                <select name="gender" class="form-control custom-select">
                  <option selected disabled>Gender</option>
                  <option value="male">Male</option>
                  <option value="female">Female</option>
                </select>
              </div>
              <div class="form-group col-xl-4">
                <label>Phone no</label>
                <input type="text" name="phone" class="form-control" required>
              </div>
              <div class="form-group col-xl-6">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
              </div>
              <div class="form-group col-xl-6">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>

            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
          <!-- /.card -->
        </div>
      </div>
      <div class="row">
        <div class="col-12" style="margin-left:40px">
          <button type="submit" class="btn btn-primary">Add</button>
        </div>
      </div>
     </form>
      
    </div>
@endsection