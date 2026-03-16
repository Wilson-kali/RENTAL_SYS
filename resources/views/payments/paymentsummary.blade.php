@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <div class="card">
              <div class="mt-3">
                <b><h5 class="card-title">Daily Collection Summary</h5></b> 
              </div><br>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="ex2" class="table datatable table-bordered table-striped">
                  
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Amount</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($data as $key=>$item)
                  <tr>
                    <td>{{$key+1}}</td>
                    <td>{{\Carbon\Carbon::parse($item->date)->format('M jS Y')}}</td>
                    <td>{{number_format($item->amount)}}</td>
                  </tr>
                  @endforeach
                  </tfoot>
                </table>
              </div>
          </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
    </div>
@endsection