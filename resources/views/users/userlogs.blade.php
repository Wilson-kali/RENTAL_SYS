@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
          <div class="card">
            <div class=" mt-3">
              <b><h5 class="card-title">User Logs</h5></b>
            </div>
            <div class="card-body">
             <table id="dataTable" class="table  table-bordered table-striped">
                <thead>
                <tr>
                <th>#</th>
                <th>Name</th>
                <th>Last login</th>
              </tr>
                </thead>
              @foreach($data as $key=>$item)
              <tr>
                <td>{{$key+1}}</td>
                 <td>{{$item->fname}}&nbsp;{{$item->lname}}</td>
                 <td>{{\Carbon\Carbon::parse($item->date)->format('M jS Y, g:i A')}}</td>
              </tr>
              @endforeach
             </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
      </div>
      
    </div>
@endsection