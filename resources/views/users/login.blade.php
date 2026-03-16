<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Kodi - login</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <link href="{{asset('assets/img/favicon.png')}}" rel="icon">
  <link href="{{asset('assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="{{ asset('css/app.css')}}">

</head>

<body style="background-color:#F9F4F3">

  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container ">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">
              <div class="card mb-3" style="background-color:#94D567">
                <!--<div align="center" class="mt-2"><img src="{{asset('images/logo.png')}}"  width="200" height="100" alt="s-logo" /></div> -->
                <div class="card-body">
                  <div class="pt-1 pb-2">          
                    <h5 class="card-title text-center pb-0 fs-4" align="center" style="color:white">BENIN PROPERTIES</h5>
                    @include('layouts.partials.flashmsg')
                    <p class="text-center small" style="color:white">Enter your username & password to login</p>
                  </div>

                  <form class="row g-3 needs-validation" action="{{url('userlogin')}}" method="post" novalidate>
                    @csrf
                    <div class="col-12">
                      <label for="yourUsername" style="color:white" class="form-label">Username</label>
                      <div >
                        <input type="email" name="email" class="form-control"  required/>
                        <div class="invalid-feedback">Please enter your username.</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label  class="form-label" style="color:white">Password</label>
                      <input type="password" name="password" class="form-control" id="yourPassword" required>
                      <div class="invalid-feedback" style="color:white">Please enter your password!</div>
                    </div><br>
                    <div class="col-12" align="center"><br>
                      <button class="btn  rounded-pill w-50 bg-info" style=" border-color:#84e084; color:white" type="submit">Login</button>
                    </div>
                    <div class="col-12 text-center mt-2">
                      <a href="{{ route('forgot.password') }}" style="color:white; text-decoration: underline;">Forgot Password?</a>
                    </div>
                  </form>

                </div>
              </div>


            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <script src="{{asset('assets/js/scripts.js')}}"></script>

</body>

</html>