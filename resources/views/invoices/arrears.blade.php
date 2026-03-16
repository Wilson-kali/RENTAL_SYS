@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <div class="card">
              <div class=" mt-3">
                <b><h5 class="card-title">Arrears list</h5></b>
              </div><br>
              <div>
              <a class="btn btn-default rounded-pill btn-info btn-sm" href="{{url('arrearsms')}}">
                <i class="fas fa-inbox"></i>&nbsp;
                send sms
                </a>
              </div><br>
                <table id="ex2" class="table datatable table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>Tenant</th>
                    <th>Phone no.</th>
                    <th>Apartment</th>
                    <th>Unit</th>
                    <th>Expected date</th>
                    <th>Paid</th>
                    <th>Status</th>
                    <th>Arrears(Ksh)</th>
                    <th>SMS</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($tenants as $key=>$item)
                    @if(((float)$item->invoice - (float)$item->refund + (float)$item->waterbill - (float)$item->paid)>0 && isset($item->aptname))
                    <tr>
                    <td>{{$key+1}}</td>
                    <td>{{$item->first_name}}&nbsp;{{$item->last_name}}</td>
                    <td>{{$item->phone_no}}</td>
                    <td>{{$item->aptname}}</td>
                    <td>{{$item->unitname}}</td>
                    <th>@if(isset($item->payment_date)){{$item->payment_date}}<sup>th</sup></p>@endif</th>
                    <td>{{number_format($item->mpaid,2)}}</td>
                    <td>
                      @if(($item->mpaid)>0)
                      <div style="color:blue">
                        Paid
                      </div>
                      @else
                      <div style="color:red">
                        Not paid
                      </div>
                      @endif
                    </td>
                    <td>{{number_format(((float)$item->invoice - (float)$item->refund + (float)$item->waterbill - (float)$item->paid),2)}}</td>
                    <td>
                        @if(Auth::user()->role=='admin')
                        <a href="{{url('arrearstxt/'.$item->id_no)}}"><i class="fa fa-phone"></i></a>
                        @endif
                        </td>
                    </tr>
                    @endif
                    @endforeach
                  </tfoot>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
    </div>
@endsection