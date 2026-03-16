<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>BENIN - Reset Password</title>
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
                    @if(session('error'))
                      <div class="alert alert-danger mt-2">{{ session('error') }}</div>
                    @endif
                    <p class="text-center small" style="color:white">Enter your new password</p>
                  </div>
                  <form class="row g-3" action="{{ route('reset.password') }}" method="post">
                    @csrf
                    <div class="col-12">
                      <label style="color:white" class="form-label">New Password</label>
                      <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control" required/>
                        <div class="input-group-append">
                          <span class="input-group-text" onclick="togglePassword('password')" style="cursor: pointer;">
                            <i class="fas fa-eye" id="password-eye"></i>
                          </span>
                        </div>
                      </div>
                    </div>
                    <div class="col-12">
                      <label style="color:white" class="form-label">Confirm Password</label>
                      <div class="input-group">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required/>
                        <div class="input-group-append">
                          <span class="input-group-text" onclick="togglePassword('password_confirmation')" style="cursor: pointer;">
                            <i class="fas fa-eye" id="password_confirmation-eye"></i>
                          </span>
                        </div>
                      </div>
                    </div>
                    <div class="col-12" align="center"><br>
                      <button class="btn rounded-pill w-50 bg-info" style="border-color:#84e084; color:white" type="submit">Reset Password</button>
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
  <script>
    function togglePassword(fieldId) {
      const field = document.getElementById(fieldId);
      const eye = document.getElementById(fieldId + '-eye');
      
      if (field.type === 'password') {
        field.type = 'text';
        eye.classList.remove('fa-eye');
        eye.classList.add('fa-eye-slash');
      } else {
        field.type = 'password';
        eye.classList.remove('fa-eye-slash');
        eye.classList.add('fa-eye');
      }
    }
  </script>
</body>
</html>