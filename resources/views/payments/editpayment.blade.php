@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('updatereceivedpay/'.$id)}}" method="post">
    @csrf
    <div class="row">
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header mt-3">
              <h5 class="card-title">Update received payment</h5>
            </div>
            @foreach($data as $data)
            <div class="row card-body"> 
              <div class="form-group col-xl-4">
                <label>ID no</label>
                <input type="number" name="idno" value="{{$data->client_idno}}" class="form-control" required>
              </div><br>
              <div class="form-group col-xl-4">
                <label>Reference no</label>
                <input type="text" name="ref" value="{{$data->ref_no}}" class="form-control" readonly>
              </div><br>
              <div class="form-group col-xl-4">
                <label>Amount</label>
                <input type="text" name="amount" value="{{$data->amount}}" class="form-control" readonly>
              </div><br>
             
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