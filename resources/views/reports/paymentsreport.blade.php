@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <div class="card">
              <div class="mt-3">
                @if(isset($date))
                <b><h5 class="card-title">Collections report <span style="color:blue">| {{\Carbon\Carbon::parse($date)->format('M Y')}}</span></h5></b>
                @else
                <b><h5 class="card-title">Collections report <span style="color:blue">| {{\Carbon\Carbon::parse($fdate)->format('M jS Y')}} to {{\Carbon\Carbon::parse($tdate)->format('M jS Y')}}</span></h5></b>
                @endif
             </div><br>
              <div>
              <form action="{{url('filterpaymentsreport')}}" method="post">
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
                    <th>Apartment</th>
                    <th>Amount(Ksh)</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($data as $key=>$item)
                  <tr>
                    <td>{{$key+1}}</td>
                    <td>
                        @if(strlen($item->aptname)>0)
                        {{$item->aptname}}
                        @else
                        Not allocated
                        @endif
                    </td>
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