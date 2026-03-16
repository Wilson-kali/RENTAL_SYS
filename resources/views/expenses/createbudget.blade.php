@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('addbudget')}}" method="post">
    @csrf
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header mt-3">
              <h5 class="card-title">Create budget</h5>
            </div>
            <div class="card-body">
              <div class="form-group col-xl-4">
                <label>Date</label>
                <input type="date" name="date" class="form-control" required>
              </div>
              <div class="form-group col-xl-4">
                <label>Amount</label>
                <input type="number" name="amount" class="form-control" required>
              </div><br>
              <div class="col-12">
                <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
      </div>
     </form>
      
    </div>
@endsection