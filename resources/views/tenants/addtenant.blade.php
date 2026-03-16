@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
<main>
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('addtenant')}}" method="post">
    @csrf
    <div class="row mt-3">
        <div class="col-md-6">
          <div class="card card-secondary">
            <div class="card-header">
              <h5 class="card-title">Tenant details</h5>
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
                <label>Payment day</label>
                <input type="number" name="expdate" class="form-control" required>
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
                <label>Apartment unit</label>
                <select name="unitid" class="form-control select22" required>
                <option selected disabled>Select Unit</option>
                @foreach($units as $unit)
                  <option value="{{$unit->id}}/{{$unit->deposit}}/{{$unit->apartment_id}}">{{$unit->apt_name}}({{$unit->name}})({{$unit->category}})</option>
                @endforeach
                </select>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <div class="col-md-6">
          <div class="card card-secondary">
            <div class="card-header">
              <h5 class="card-title">Employment details</h5>
            </div>
            <div class="row card-body">
              <div class="form-group col-xl-6">
                <label>Employer</label>
                <input type="text" name="employer" class="form-control">
              </div>
              <div class="form-group col-xl-6">
                <label>Position</label>
                <input type="text" name="position" class="form-control">
              </div>
              <div class="form-group col-xl-6">
                <label>Branch</label>
                <input type="text" name="branch" class="form-control">
              </div>
              <div class="form-group col-xl-6">
                <label>Cell</label>
                <input type="text"name="cellno" class="form-control">
              </div>
              <div class="form-group col-xl-6">
                <label >Contact person</label>
                <input type="text"  name="contactperson" class="form-control">
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
      <div class="row">
        <div class="col-12" style="margin-left:20px">
          <button type="submit" class="btn btn-primary">Add</button>
        </div>
      </div>
     </form>
      
    </div>
@endsection