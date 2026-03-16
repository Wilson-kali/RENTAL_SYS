@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <div class="card">
              <div class="mt-3">
                <b><h5 class="card-title">Budget list</h5></b>
              </div>
              <!-- /.card-header -->
              <div class="card-body">          
                <table id="ex2" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>ID</th>
                    <th>Amount(Ksh)</th>
                    <th>Created by</th>
                    <th>Status</th>
                    <th>Month</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($data as $key=>$item)
                  <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$item->budget_id}}</td>
                    <td>{{number_format($item->amount,2)}}</td>
                    <td>{{$item->created_by}}</td>
                    <td>
                    @if(($item->status)==0)
                    <div style="color:blue">
                        Open
                    </div>
                    @else
                    <div style="color:orange">
                        Closed
                    </div>
                    @endif
                    </td>
                    <td>{{\Carbon\Carbon::parse($item->date)->format('M Y')}}</td>
                    <td>
                    <div class="btn-group ">
                        <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                        <div class="dropdown-menu col-md-2" >            
                        <a class=" dropdown-item"  href="{{url('budgetprofile/'.$item->budget_id)}}"><i class="fa fa-fw fa-eye"></i>View</a> 
                        @if(($item->status)==0)
                        <a class=" dropdown-item"  href="{{url('closebudget/'.$item->budget_id)}}"><i class="fa fa-fw fa-check"></i>Close</a>  
                        @endif       
                        </div>
                    </td>
                  </tr>
                  @endforeach
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
    </div>
@endsection