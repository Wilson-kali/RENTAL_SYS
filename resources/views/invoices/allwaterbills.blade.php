@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <div class="card">
              <div class="mt-3">
                <b><h5 class="card-title">Water bills</h5></b>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="ex2" class="table datatable table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Notes</th>
                    <th>Tenant</th>
                    <th>ID No</th>
                    <th>Unit</th>
                    <th>Apartment</th>
                    <th><div class="row">Previous&nbsp;reading&nbsp;<p style="color:blue;margin-left:5px">M<sup>3</sup></p></div></th>
                    <th><div class="row">Current&nbsp;reading <p style="color:blue;margin-left:5px">M<sup>3</sup></p></div></th>
                    <th><div class="row">Consumption <p style="color:blue;margin-left:5px">M<sup>3</sup></p></div></th>
                    <th>Monthly charge(Ksh)</th>
                    <th>Sub total(Ksh)</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($data as $k=>$item)
                  <tr>
                    <td>{{$k+1}}</td>
                    <td>{{\Carbon\Carbon::parse($item->date)->format('M jS Y')}}</td>
                    <td>{{$item->notes}}</td>
                    <td>{{$item->first_name}}&nbsp;{{$item->last_name}}</td>
                    <td>{{$item->clientid}}</td>
                    <td>{{$item->name}}</td>
                    <td>{{$item->apt_name}}</td>
                    <td>{{$item->previous}}</td>
                    <td>{{$item->current}}</td>
                    <td>{{(float)$item->current - (float)$item->previous}}</td>
                    <td>{{number_format($item->unitcharge,2)}}</td>
                    <td>{{number_format($item->subtotal,2)}}</td>
                    <td>
                    <a href="{{url('deletewaterbill/'.$item->id)}}" onclick="return confirm('Are you sure?')"><b style="color:red">Delete</b></a>   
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