<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>BENIN - Verify OTP</title>
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="{{ asset('css/app.css')}}">
</head>
<body style="background-color:#F9F4F3">
  <main>
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">
              <div class="card mb-3" style="background-color:#94D567">
                <div class="card-body">
                  <div class="pt-1 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4" style="color:white">BENIN PROPERTIES</h5>
                    @if(session('success'))
                      <div class="alert alert-success mt-2">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                      <div class="alert alert-danger mt-2">{{ session('error') }}</div>
                    @endif
                    <p class="text-center small" style="color:white">Enter the 6-digit OTP sent to {{ session('reset_email') }}</p>
                  </div>
                  <form class="row g-3" action="{{ route('verify.otp') }}" method="post">
                    @csrf
                    <div class="col-12">
                      <label style="color:white" class="form-label">OTP Code</label>
                      <input type="text" name="otp" class="form-control" placeholder="Enter 6-digit OTP" maxlength="6" required/>
                    </div>
                    <div class="col-12" align="center"><br>
                      <button class="btn rounded-pill w-50 bg-info" style="border-color:#84e084; color:white" type="submit">Verify OTP</button>
                    </div>
                    <div class="col-12 text-center mt-2">
                      <a href="{{ route('forgot.password') }}" style="color:white; text-decoration: underline;">Resend OTP</a>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </main>
</body>
</html>