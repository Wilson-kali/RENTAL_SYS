@extends('layouts.app', [
    'class' => '',
    'elementActive' => ''
])

@section('content')
    <div class="container-fluid">
    @include('layouts.partials.flashmsg')
    <form action="{{url('addwaterbill/'.$aptid.'/'.$unid)}}" method="post">
    @csrf
    <div class="row mt-3">
        <div class="col-md-12">
          <div class="card card-secondary">
            <div class="card-header">
              <h5 class="card-title">Add Water bill</h5>
            </div>
            <div class="row card-body">
            @foreach($client as $client)
            <div class="form-group col-xl-4">
                <label>Tenant</label>
                <input type="text" name="name" class="form-control" value="{{$client->first_name}} {{$client->last_name}}"readonly>
              </div>
              <div class="form-group col-xl-4">
                <label>ID no</label>
                <input type="text" name="idno" value="{{$client->id_no}}" class="form-control" readonly>
              </div>
              @endforeach
              <div class="form-group col-xl-4">
                <label>Date</label>
                <input type="date" name="date" class="form-control" required>
              </div>
              @if(isset($previous))
              <div class="form-group col-xl-4">
                <label>Unit charge(Ksh)</label>
                <input type="number" step="any" name="unitcharge" class="form-control" value="{{$previous['unitcharge']}}" required>
              </div><br>
              <div class="form-group col-xl-4">
                <label>Previous reading</label>
                <input type="number" step="any" name="preading" class="form-control" value="{{$previous['current']}}" required>         
             </div>
             @else
              <div class="form-group col-xl-4">
                <label>Unit charge(Ksh)</label>
                <input type="number" step="any" name="unitcharge" class="form-control" value="0" required>
              </div><br>
              <div class="form-group col-xl-4">
                <label>Previous reading</label>
                <input type="number" step="any" name="preading" class="form-control" value="0" required>         
             </div>
             @endif
              <div class="form-group col-xl-4">
                <label>Current reading</label>
                <input type="text" name="creading" class="form-control" required>
              </div>
              <div class="form-group col-xl-6">
                <label>Notes</label>
                <textarea name="notes" class="form-control" rows="3"></textarea>
              </div><br>
              <div class="col-12" >
                <button type="submit" style="float:left" class="btn btn-primary">Add</button>
                </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
     </form>
      
    </div>
@endsection