@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    @csrf
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header mt-3">
              <h5 class="card-title">Budget items</h5>
            </div>
            <div class="card-body">
             <table class="table table-bordered ">
              @foreach($budget as $budget)
              <tr>
                <td><b>Budget ID</b> <br>{{$budget->budget_id}}</td>
                <td><b>Amount</b><br> {{number_format($budget->amount,2)}}</td>
                <td><b>Status</b><br>
                  @if(($budget->status)==0)
                  <div class="badge bg-primary">Open</div>
                  @else
                  <div class="badge bg-warning">Closed</div>
                  @endif
                </td>
                  <td><b>Month</b><br> {{\Carbon\Carbon::parse($budget->date)->format('M Y')}}</td>
              </tr>
              @endforeach
             </table><br>
             <div>
             <button type="button" class="btn btn-default rounded-pill btn-success" data-backdrop="false" data-toggle="modal" data-target="#modal-lg">
                 <i class="fas fa fa-plus"></i>&nbsp;Add items
              </button>&nbsp;&nbsp; 
              <button type="button" class="btn btn-default rounded-pill btn-success" data-backdrop="false" data-toggle="modal" data-target="#modal-lg3">
                 <i class="fas fa fa-undo"></i>&nbsp;Edit budget amount
              </button>
             <form action="{{url('addbudgetitems/'.$budgetid)}}" method="post">
              @csrf
             <div class="modal fade mt-5" id="modal-lg">
              <div class="modal-dialog modal-lg">
                <div class="modal-content" style="background-color:#F9F4F3">
                  <div class="modal-header">
                    <h4 class="modal-title">Add budget item</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="row modal-body">
                  <div class="form-group col-xl-4">
                    <label>Unit price(Ksh)</label>
                    <input type="number" name="unitprice" class="form-control" required>
                  </div>
                  <div class="form-group col-xl-4">
                    <label>Quantity(Ksh)</label>
                    <input type="number" name="quantity" class="form-control" required>
                  </div>
                  <div class="form-group col-xl-4">
                    <label>Apartment</label>
                    <select name="apartment" class="form-control">
                      <option value="General expense">General expense</option>
                      @foreach($apt as $apt)
                      <option value="{{$apt->apt_name}}">{{$apt->apt_name}}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group col-xl-6">
                    <label>Item</label>
                    <textarea name="item" class="form-control" cols="1" rows="5" required></textarea>
                  </div>
                  </div>
                  <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add</button>
                  </div>
                  </form>
                  
                </div>
                <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
            </div>
            <!-- /.modal -->
                <form action="{{url('editbudgetamount/'.$budgetid)}}" method="post">
                  @csrf
                <div class="modal fade mt-5" id="modal-lg3">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content" style="background-color:#F9F4F3">
                      <div class="modal-header">
                        <h4 class="modal-title">Edit budget amount</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="row modal-body">
                      <div class="form-group col-xl-4">
                        <label>Amount</label>
                        <input type="number" name="amount" class="form-control" required>
                      </div>
                      </div>
                      <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Edit</button>
                      </div>
                      </form>
                      
                    </div>
                    <!-- /.modal-content -->
                  </div>
                  <!-- /.modal-dialog -->
                </div>
                <!-- /.modal -->
             </div><br>
             <table id="dataTable" class="table table-bordered ">
              <tr>
                <th>#</th>
                <th>Apartment</th>
                <th>Date</th>
                <th>Item</th>
                <th>Qty</th>
                <th>Unit price</th>
                <th>Subtotal</th>
              </tr>
              @foreach($budgetitem as $key=>$budgetitem)
              @php($bamount = isset($bamount) ? $bamount : 0)
              <tr>
                <td>{{$key+1}}</td>
                <td>{{$budgetitem->apartment}}</td>
                <td>{{\Carbon\Carbon::parse($budgetitem->created_at)->format('M jS Y')}}</td>
                <td>{{$budgetitem->description}}</td>
                <td>{{$budgetitem->quantity}}</td>
                <td>{{number_format($budgetitem->unitprice,2)}}</td>
                <td>{{number_format($budgetitem->subtotal,2)}}</td>
                @php($bamount+=$budgetitem->subtotal)
              </tr>
              @endforeach
              <tr>
                @if(isset($bamount))
                <td colspan="6"><b>Total</b></td>
                <td><b>Kes:{{number_format($bamount,2)}}</b></td>
                @endif
              </tr>
             </table>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
      </div>
     </form>
      
    </div>
@endsection