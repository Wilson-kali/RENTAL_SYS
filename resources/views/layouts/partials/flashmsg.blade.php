
            @if ($message = Session::get('success'))
              <div class="alert alert-success bg-success text-light border-0 alert-dismissible fade show mt-2" role="alert">
              <strong>{{ $message }}</strong>
                <button type="button" class="close btn-close-white" data-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif


            @if ($message = Session::get('error'))
            <div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show mt-2" role="alert">
            <strong>{{ $message }}</strong>
                <button type="button" class="close btn-close-white" data-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif


            @if ($message = Session::get('warning'))
            <div class="alert alert-warning bg-warning border-0 alert-dismissible fade show mt-2" role="alert">
                    <strong>{{ $message }}</strong>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif


            @if ($message = Session::get('info'))
            <div class="alert alert-info bg-info border-0 alert-dismissible fade show mt-2" role="alert">
            <strong>{{ $message }}</strong>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
              </div>

            @endif


            @if ($errors->any())
            <div class="alert alert-info bg-info border-0 alert-dismissible fade show mt-2" role="alert">
            <strong>{{ $message }}</strong>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

  <!-- End #main -->
 
            
