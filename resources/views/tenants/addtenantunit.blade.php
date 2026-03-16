@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
<main>
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('addtntunit/'.$idno)}}" method="post">
    @csrf
    <div class="row mt-3">
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header">
              <h5 class="card-title">Add tenant unit</h5>
            </div>
            <div class="row card-body">
            @foreach($client as $client)
              <div class="form-group col-xl-4">
                <label>First Name</label>
                <input type="text" name="fname" class="form-control" value="{{$client->first_name}}" readonly>
              </div>
              <div class="form-group col-xl-4">
                <label>Last Name</label>
                <input type="text" name="lname" class="form-control" value="{{$client->last_name}}" readonly>
              </div>
              <div class="form-group col-xl-4">
                <label>ID no.</label>
                <input type="text" name="idno" class="form-control" value="{{$client->id_no}}" readonly>
              </div>
            @endforeach
              <div class="form-group col-xl-6">
                <label>Apartment unit</label>
                <select name="unitid" class="form-control select22" required>
                <option selected disabled>Select Unit</option>
                @foreach($units as $unit)
                  <option value="{{$unit->id}}/{{$unit->rent}}/{{$unit->apartment_id}}">{{$unit->apt_name}}({{$unit->name}})({{$unit->category}})</option>
                @endforeach
                </select>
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