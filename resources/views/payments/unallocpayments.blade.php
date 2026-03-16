@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <div class="card">
              <div class="mt-3">
                <b><h5 class="card-title">Unallocated payments</h5></b>
              </div><br>
              <div>
              <form action="{{url('filterunallocpayments')}}" method="post">
                            @csrf
                           <div class="row mb-3" style="justify-content: center;">
                              <label class="col-md-3 col-lg-1 col-form-label">From</label>
                              <div class="col-md-8 col-lg-2">
                                <input name="fdate" type="date" class="form-control" id=""  required>
                              </div>
                              <label class="col-md-3 col-lg-1 col-form-label">To</label>
                              <div class="col-md-8 col-lg-2">
                                <input name="tdate" type="date" class="form-control" id=""  required>
                              </div>
                              <div class="col-md-8 col-lg-1">
                              <button type="submit"  style="background-color:#84e084; border-color:#84e084; color:white" class="btn ">Filter</button>
                              </div>                            
                            </div>                  
                           </form>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="ex2" class="table datatable table-bordered table-striped">
                  
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>#Receipt no</th>
                    <th>Amount(Ksh)</th>
                    <th>Ref no</th>
                    <th>Mode</th>
                    <th>Name</th>
                    <th>ID no</th>
                    <th>Apartment</th>
                    <th>Unit</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($data as $key=>$item)
                    @if(empty($item->apt_name)&&empty($item->first_name))
                    <tr>
                    <td>{{$key+1}}</td>
                    <td>{{\Carbon\Carbon::parse($item->date_paid)->format('M jS Y, g:i A')}}</td>
                    <td style="color:blue">{{$item->id}}</td>
                    <td>{{number_format($item->amount,2)}}</td>
                    <td>{{$item->ref_no}}</td>
                    <td>{{$item->mode}}</td>
                    <td>{{$item->first_name}}&nbsp;{{$item->last_name}}</td>
                    <td>{{$item->client_idno}}</td>
                    <td>{{$item->apt_name}}</td>
                    <td>{{$item->name}}</td>
                    <td>
                    <div class="btn-group ">
                        <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
                        <div class="dropdown-menu col-md-2" >        
                        <a class=" dropdown-item" href="{{url('paymentupdate/'.$item->id)}}"><i class="fa fa-edit"></i>Update</a>
                        <a class=" dropdown-item" href="{{url('dlpayment/'.$item->id)}}"><i class="fa fa-download"></i>Download</a>                  
                        </div>
                        </div> 
                      </td>
                    </tr>
                  @endif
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