@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('bulkyemail')}}" method="post">
    @csrf
    <div class="row">
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header mt-3">
              <h5 class="card-title">Send Email</h5>
            </div>
            <div class="card-body">
            <div class="form-group col-xl-6">
                <label>Apartment</label>
                <select name="apt" class="form-control select22" required>
                <option selected disabled>Select Apartment</option>
                @foreach($data as $client)
                  <option value="{{$client->id}}">{{$client->apt_name}}</option>
                @endforeach
                </select>
              </div> 
              <div class="form-group col-xl-6">
                <input type="text" class="form-control" placeholder="Subject:" name="subject">
                </select>
              </div>          
              <div class="form-group col-xl-6">
                    <label>Message</label>
                    <textarea name="body" class="form-control" cols="1" rows="10"></textarea>
                  </div><br>
              <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="far fa-envelope"></i> Send</button>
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