@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('addpayment')}}" method="post">
    @csrf
    <div class="row">
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header mt-3">
              <h5 class="card-title">Add payment</h5>
            </div>
            <div class="row card-body">
            <div class="form-group col-xl-6">
                <label>Tenant</label>
                <select name="clientidno" class="form-control select22" required>
                <option selected disabled>Select tenant</option>
                @foreach($clients as $client)
                  <option value="{{$client->id_no}}">{{$client->first_name}}&nbsp{{$client->last_name}}</option>
                @endforeach
                </select>
              </div>
              <div class="form-group col-xl-6">
                <label>Date paid</label>
                <input type="date" name="date" class="form-control" required>
              </div>
              <div class="form-group col-xl-6">
                <label>Amount</label>
                <input type="number" name="amount" class="form-control" required>
              </div>
              <div class="form-group col-xl-6">
                <label>Mode of payment</label>
                <select name="mode" class="form-control custom-select" required>
                  <option value="Mpesa">Mpesa</option>
                  <option value="Bank">Bank</option>
                  <option value="Cash">Cash</option> 
                  <option value="Cheque">Cheque</option> 
                  <option value="Pesalink">Pesalink</option> 
                </select>
              </div>
              <div class="form-group col-xl-6">
                <label>Reference</label>
                <input type="text" name="reference" class="form-control" required>
              </div><br>
              <div class="col-12">
                <button type="submit" class="btn btn-primary">Add</button>
                </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
     </form>
      
    </div>
@endsection