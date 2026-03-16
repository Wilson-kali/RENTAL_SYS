@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('forwardsms')}}" method="post">
    @csrf
    <div class="row">
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header mt-3">
              <h5 class="card-title">Send SMS</h5>
            </div>
            <div class="card-body">
            <div class="form-group col-xl-6">
                <label>Tenant</label>
                <select name="phone" class="form-control select22" required>
                <option selected disabled>Select tenant</option>
                @foreach($clients as $client)
                  <option value="{{$client->phone_no}}">{{$client->first_name}}&nbsp{{$client->last_name}}</option>
                @endforeach
                </select>
              </div>          
              <div class="form-group col-xl-6">
                    <label>Message</label>
                    <textarea name="msg" class="form-control" cols="1" rows="5"></textarea>
                  </div><br>
              <div class="col-12">
                <button type="submit" class="btn btn-primary">Send</button>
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