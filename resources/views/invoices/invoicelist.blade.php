@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <div class="card">
              <div class=" mt-3">
                <b><h5 class="card-title">Invoice list</h5></b>
              </div>
              <div class="card-body">
              <div>
              <a class="btn btn-default rounded-pill btn-success btn-sm" href="{{url('bulk-invoice')}}">
                <i class="fas fa-file-invoice"></i>&nbsp;
                Bulk Invoice
                </a>
              </div><br>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="ex2" class="table datatable table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>#Invoice no</th>
                    <th>Description</th>
                    <th>Amount(Ksh)</th>
                    <th>Name</th>
                    <th>ID no</th>
                    <th>Apartment</th>
                    <th>Location</th>
                    <th>Unit</th>
                    <th>Category</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($data as $k=>$item)
                  <tr>
                    <td>{{$k+1}}</td>
                    <td>{{\Carbon\Carbon::parse($item->created_at)->format('M jS Y')}}</td>
                    <td style="color:blue">{{$item->invoice_no}}</td>
                    <td>{{$item->note}}</td>
                    <td>{{number_format($item->amount,2)}}</td>
                    <td>{{$item->first_name}}&nbsp;{{$item->last_name}}</td>
                    <td>{{$item->clientid}}</td>
                    <td>{{$item->apt_name}}</td>
                    <td>{{$item->apt_location}}</td>
                    <td>{{$item->name}}</td>
                    <td>{{$item->category}}</td>
                    <td><a href="{{url('deletetenantinvoice/'.$item->id)}}" style="color:red">delete</a></td>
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