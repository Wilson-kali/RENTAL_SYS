@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('fetchunitwaterbill/'.$idno)}}" method="post">
    @csrf
    <div class="row mt-3">
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header">
              <h5 class="card-title">Select unit</h5>
            </div><br>
            @foreach($client as $client)
            <div class="form-group col-xl-4">
                <label>Tenant</label>
                <input type="text" name="name" class="form-control" value="{{$client->first_name}} {{$client->last_name}}"readonly>
              </div><br>
              <div class="form-group col-xl-4">
                <label>ID no</label>
                <input type="text" name="idno" value="{{$client->id_no}}" class="form-control" readonly>
              </div><br>
              @endforeach
              <div class="form-group col-xl-4">
                <label>Unit</label>
                <select name="unitid" class="form-control" id="" required>
                @foreach($tunits as $tunit)
                <option value="{{$tunit->unit_id}}/{{$tunit->apartmentid}}">{{$tunit->name}}</option>
                @endforeach
                </select>
              </div>
              
              <div class="col-12" >
                <button type="submit" style="float:left" class="btn btn-primary">Submit</button>
                </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
     </form>
      
    </div>
@endsection