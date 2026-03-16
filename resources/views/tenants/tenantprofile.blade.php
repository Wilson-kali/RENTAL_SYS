@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
          <div class="col-md-12">
            <!-- Profile Image -->
            <div  class="card card-outline col-md-12">
              <div class="card-body ">
                <div >
                <table class="table table-bordered ">
                  @foreach($details as $details) 
                  <tr>
                    <td><b>Name:</b> <br><br>{{$details->first_name}}&nbsp;{{$details->last_name}}</td>
                    <td><b>ID:</b><br><br>{{$details->id_no}}</td>
                    <td><b>Phone:</b><br><br>{{$details->phone_no}}</td>
                      <td><b>Email:</b> <br><br>{{$details->email}}</td>
                  </tr>
                  @endforeach
                </table><br>
                </div> 
                </div>
            </div>
            <div>
           @if((Auth::user()->role)=='admin') 
            <button type="button" class="btn btn-default rounded-pill btn-primary" data-backdrop="false" data-toggle="modal" data-target="#modal-lg">
              <i class="fas fa-plus"></i>&nbsp;
              invoice
             </button>&nbsp;&nbsp;
             <button type="button" class="btn btn-default rounded-pill btn-warning" data-backdrop="false" data-toggle="modal" data-target="#modal-lg2">
              <i class="fas fa-minus"></i>&nbsp;
              Refund
             </button>&nbsp;&nbsp;
             @endif
             <a class="btn btn-default rounded-pill btn-info" href="{{url('downloadinvoice/'.$idno)}}">
              <i class="fas fa-download"></i>&nbsp;
              Rent statement
              </a>
              </button>&nbsp;&nbsp;
             <a class="btn btn-default rounded-pill btn-success" href="{{url('dlwaterstatement/'.$idno)}}">
              <i class="fas fa-download"></i>&nbsp;
              Water statement
              </a>
             <form action="{{url('addmanualinvoice/'.$idno)}}" method="post">
              @csrf
             <div class="modal fade mt-5" id="modal-lg">
              <div class="modal-dialog modal-lg">
                <div class="modal-content" style="background-color:#F9F4F3">
                  <div class="modal-header">
                    <h4 class="modal-title">Add Invoice</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="row modal-body">
                  <div class="form-group col-xl-6">
                    <label>Amount</label>
                    <input type="number" name="amount" class="form-control" required>
                  </div>
                  <div class="form-group col-xl-6">
                    <label>Unit</label>
                    <select name="unitid" class="form-control" required>
                      <option value="" select disabled>Select unit--</option>
                      @foreach($tunits as $tunit)
                      <option value="{{$tunit->unit_id}}">{{$tunit->name}}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group col-xl-6">
                    <label>Purpose</label>
                    <select name="purpose" class="form-control">
                      <option value="deposit">Deposit</option>
                      <option value="rent">Rent</option>
                      <option value="garbage">Garbage</option>
                      <option value="arrears">Arrears</option>
                      <option value="electricity">Electricity</option> 
                      <option value="internet">Internet</option>
                      <option value="repairs">Repairs/Maintenance</option> 
                    </select>
                  </div>
                  <div class="form-group col-xl-6">
                    <label>Note</label>
                    <textarea name="note" class="form-control" cols="1" rows="5"></textarea>
                  </div>
                  </div>
                  <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                  </div>
                  </form>
                  </div>
               </div>
               </div>
                  <!-- <div></div> -->
            <form action="{{url('addrefund/'.$idno)}}" method="post">
              @csrf
             <div class="modal fade mt-5" id="modal-lg2">
              <div class="modal-dialog modal-lg">
                <div class="modal-content" style="background-color:#F9F4F3">
                  <div class="modal-header">
                    <h4 class="modal-title">Add Refund</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="row modal-body">
                  <div class="form-group col-xl-6">
                    <label>Amount</label>
                    <input type="number" name="amount" class="form-control" required>
                  </div>
                  <div class="form-group col-xl-6">
                    <label>Note</label>
                    <textarea name="notes" class="form-control" cols="1" rows="5"></textarea>
                  </div>
                  </div>
                  <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                  </div>
                  </form>
            </div>
            </div>
            </div>
          <!-- /.col -->
          <div class="col-md-12 mt-3">
            <div class="card">
              <div class="card-header p-2">
                <ul class="nav nav-pills">
                  <li class="nav-item"><a class="nav-link active" href="#activity" data-toggle="tab">Statement</a></li>
                  <li class="nav-item"><a class="nav-link" href="#timeline" data-toggle="tab">Invoices</a></li>
                  <li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">Payments</a></li>
                  <li class="nav-item"><a class="nav-link" href="#settings2" data-toggle="tab">Units</a></li>
                  <li class="nav-item"><a class="nav-link" href="#employment" data-toggle="tab">Employment details</a></li>
                </ul>
              </div><!-- /.card-header -->
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="activity">
                  <table id="example1" class="table datatable table-bordered table-hover">
                      <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Reference</th>
                        <th>Debit(DR)</th>
                        <th>Credit(CR)</th>
                        <th>Balance</th>
                      </tr>
                        @foreach($sorted as $sorted)
                                @php($drbal = isset($drbal) ? $drbal : 0)
                                @php($crbal = isset($crbal) ? $crbal : 0)
                                @php($bal = isset($bal) ? $bal : 0)
                                @if($sorted->type=='payment'||$sorted->type=='refund')
                                @php($bal -= $sorted->amount)
                                @else
                                @php($bal += $sorted->amount)
                                @endif
                                    <tr>
                                    <td>{{\Carbon\Carbon::parse($sorted->date)->format('M jS Y')}}</td>
                                    <td>
                                    @if($sorted->type=='payment')
                                    Rent receipt
                                    @elseif($sorted->type=='garbage')
                                    Garbage invoice
                                    @elseif($sorted->type=='waterbill')
                                    Water invoice
                                    @elseif($sorted->type=='refund') 
                                    Deposit refund
                                    @elseif($sorted->type=='rent') 
                                    Rent invoice
                                    @elseif($sorted->type=='deposit') 
                                    Deposit invoice
                                    @elseif($sorted->type=='arrears') 
                                    Rent arrears
                                    @elseif($sorted->type=='electricity') 
                                    Electricity deposit
                                    @elseif($sorted->type=='internet') 
                                    Internet
                                    @elseif($sorted->type=='repairs') 
                                    {{$sorted->note}}
                                    @endif  
                                    </td>
                                    <td>{{$sorted->ref}}</td>
                                    <td>
                                    @if($sorted->type=='garbage'||$sorted->type=='waterbill'||$sorted->type=='rent'|| $sorted->type=='deposit'|| $sorted->type=='arrears' || $sorted->type=='electricity' || $sorted->type=='internet' || $sorted->type=='repairs')
                                    {{number_format($sorted->amount,2)}}
                                    @else
                                    &nbsp;
                                    @endif
                                    </td>
                                    <td>
                                    @if($sorted->type=='payment'||$sorted->type=='refund') 
                                    {{number_format($sorted->amount,2)}}
                                    @else
                                    &nbsp;
                                    @endif
                                    </td>
                                    <td>
                                     {{number_format($bal,2)}}
                                    </td>
                                    @if($sorted->type=='garbage'||$sorted->type=='waterbill'||$sorted->type=='rent'|| $sorted->type=='deposit'|| $sorted->type=='arrears' || $sorted->type=='electricity' || $sorted->type=='internet' || $sorted->type=='repairs')
                                    @php($drbal += $sorted->amount)
                                    @endif
                                    @if($sorted->type=='payment'||$sorted->type=='refund')
                                    @php($crbal += $sorted->amount)
                                    @endif
                                    </tr>
                                    @endforeach
                                    @if(isset($drbal)&&isset($crbal))
                                    <tr>
                                      <td colspan="3"><b>Total</b></td>
                                      <td><b>{{number_format($drbal)}}</b></td>
                                      <td><b>{{number_format($crbal)}}</b></td>
                                      <td><b>{{number_format(((float)$drbal-(float)$crbal),2)}}</b></td>
                                    </tr>
                                    @endif
                    </table>
                    </div>
                    <!-- /.post -->
                  <!-- /.tab-pane -->
                  <div class="tab-pane" id="timeline">
                    <table id="dataTable" class="table datatable table-bordered table-hover">
                      <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Invoice no</th>
                        <th>Amount(Ksh)</th>
                        <th>Notes</th>
                      </tr>
                      @foreach($sortinvoice as $key=>$sortinvoice)
                      <tr>
                        <td>{{$key+1}}</td>
                        <td>{{\Carbon\Carbon::parse($sortinvoice->date)->format('M jS Y')}}</td>
                        <td>{{$sortinvoice->type}}</td>
                        <td style="color:blue">{{$sortinvoice->ref}}</td>
                        <td>{{number_format($sortinvoice->amount,2)}}</td>
                        <td>{{$sortinvoice->note}}</td>
                      </tr>
                      @endforeach
                    </table>
                  </div>
                  <!-- /.tab-pane -->

                  <div class="tab-pane" id="settings">
                  <table id="dataTable" class="table datatable table-bordered table-hover">
                    <tr>
                        <th>#</th>
                        <th>Reference no.</th>
                        <th>Amount</th>
                        <th>Mode</th>
                        <th>Created By</th>
                        <th>Date paid</th>
                    </tr>
                        @foreach($payments as $key=>$payment)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td style="color:blue">{{$payment->ref_no}}</td>
                            <td>{{number_format($payment->amount,2)}}</td>
                            <td>{{$payment->mode}}</td>
                            <td>{{$payment->created_by}}</td>
                            <td>{{\Carbon\Carbon::parse($payment->date_paid)->format('M jS Y')}}</td>
                        </tr>
                        @endforeach
                   </table>
                  </div>
                  <div class="tab-pane" id="settings2">
                  <table id="dataTable" class="table datatable table-bordered table-hover">
                    <tr>
                        <th>#</th>
                        <th>Unit</th>
                        <th>Action</th>
                    </tr>
                        @foreach($activeunits as $key=>$activeunit)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{$activeunit->name}}</td>
                            <td>@if((Auth::user()->role)=='admin') <a href="{{url('vacatetunit/'.$activeunit->unit_id.'/'.$activeunit->id)}}" style="color:red">Vacate</a> @endif</td>
                        </tr>
                        @endforeach
                   </table>
                  </div>
                  
                  <div class="tab-pane" id="employment">
                  @foreach($employment as $employment)
                  <div class="card-body">
                            <strong><i class="fas fa-book mr-1"></i> Employer</strong>

                            <p class="text-muted">
                            {{$employment->employer}}
                            </p>

                            <hr>

                            <strong><i class="fas fa-map-marker-alt mr-1"></i>Branch</strong>

                            <p class="text-muted">{{$employment->branch}}</p>

                            <hr>

                            <strong><i class="fas fa-pencil-alt mr-1"></i>Position</strong>

                            <p class="text-muted">
                              <span class="tag tag-danger">{{$employment->position}}</span>
                            </p>

                            <hr>
                            <strong><i class="fas fa-map-marker-alt mr-1"></i>Contact person</strong>

                            <p class="text-muted">{{$employment->contactperson}}</p>

                            <hr>

                            <strong><i class="far fa-file-alt mr-1"></i>Phone</strong>

                            <p class="text-muted">{{$employment->cellno}}</p>
                          </div>
                          <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                      </div>
                      @endforeach
                    </div>
                  <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
@endsection