@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <div class="card-header mt-3">
      <h5 class="card-title">Report | section</h5>
    </div>
    <form action="{{url('reportsection')}}" method="post">
    @csrf
    <div class="row">
        <div class="col-md-12">
          <div class="card card-secondary">
           
            <div class="row card-body">
            <div class="form-group col-xl-3">
                <label>Cover & Balances</label>
                <select name="type" class="form-control " required>
                <option value="" disabled selected hidden>select...</option>
               <option value="cover">Cover report</option>
               <option value="balance">Balance summary</option>
                </select>
              </div>
              <div class="form-group col-xl-3">
                <label>From</label>
                <input type="date" name="fdate" class="form-control" required>
              </div>
              <div class="form-group col-xl-3">
                <label>To</label>
                <input type="date" name="tdate" class="form-control" required>
              </div>
              <div class="col-xl-3 mt-4">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-download"></i></button>
                </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
     </form>

     <form action="{{url('collectreport')}}" method="post">
    @csrf
    <div class="row">
        <div class="col-md-12">
          <div class="card card-secondary">
           
            <div class="row card-body">
            <div class="form-group col-xl-3">
                <label>Apartments Collection</label>
                <select name="type" class="form-control " required>
                <option value="" disabled selected hidden>select apartment...</option>
                @foreach($item as $item)
                <option value="{{$item->id}}">{{$item->apt_name}}</option>
                @endforeach
                </select>
              </div>
              <div class="form-group col-xl-3">
                <label>From</label>
                <input type="date" name="fdate" class="form-control" required>
              </div>
              <div class="form-group col-xl-3">
                <label>To</label>
                <input type="date" name="tdate" class="form-control" required>
              </div>
              <div class="col-xl-3 mt-4">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-download"></i></button>
                </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
     </form>

     <form action="{{url('balancereport')}}" method="post">
    @csrf
    <div class="row">
        <div class="col-md-12">
          <div class="card card-secondary">
           
            <div class="row card-body">
            <div class="form-group col-xl-3">
                <label>Apartments Balances</label>
                <select name="type" class="form-control " required>
                <option value="" disabled selected hidden>select apartment...</option>
                @foreach($apartment as $apt)
                <option value="{{$apt->id}}">{{$apt->apt_name}}</option>
                @endforeach
                </select>
              </div>
              <div class="form-group col-xl-3">
                <label>From</label>
                <input type="date" name="fdate" class="form-control" required>
              </div>
              <div class="form-group col-xl-3">
                <label>To</label>
                <input type="date" name="tdate" class="form-control" required>
              </div>
              <div class="col-xl-3 mt-4">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-download"></i></button>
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