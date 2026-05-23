<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Log In | MY AMPL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets_old/logo/amp_logo.png">

    <!-- Theme Config Js -->
    <script src="dash_assets/js/config.js"></script>

    <!-- App css -->
    <link href="dash_assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Icons css -->
    <link href="dash_assets/css/icons.min.css" rel="stylesheet" type="text/css" />
</head>

<body class="authentication-bg position-relative">
    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5 position-relative">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-8 col-lg-10">
                    <div class="card overflow-hidden">
                        <div class="row g-0">
                            <div class="col-lg-6 d-none d-lg-block p-2">
                                <img src="dash_assets/images/auth-img.jpg" alt="" class="img-fluid rounded h-100">
                            </div>
                            <div class="col-lg-6">
                                <div class="d-flex flex-column h-100">
                                    <div class="auth-brand p-2">
                                        <a href="<?= base_url('/') ?>" class="logo-light">
                                            <img src="assets_old/logo/amp_logo.png" alt="logo" height="200">
                                        </a>
                                        <a href="<?= base_url('/') ?>" class="logo-dark">
                                            <img src="assets_old/logo/amp_logo.png" alt="dark logo" height="200">
                                        </a>
                                    </div>
                                    <div class="p-2 my-auto">
                                        <h4 class="fs-20 text-center">Sign In</h4>
                                        <p class="text-muted mb-3">Enter your email address and password to access
                                            account.
                                        </p>

                                        <!-- form -->
                                        <div class="alert alert-danger d-none" id="form_error_alert"></div>
                                        <form action="#">
                                            <div class="mb-3">
                                                <label for="login_id" class="form-label">User ID / Username *</label>
                                                <input class="form-control" type="text" id="login_id" required=""
                                                    placeholder="Enter your Id or Username">
                                                    <div class="error-message" id="login_id_error"></div>
                                            </div>
                                            <div class="mb-3">
                                                <a href="#" class="text-muted float-end"><small>Forgot
                                                        your
                                                        password?</small></a>
                                                <label for="password" class="form-label">Password</label>
                                                <input class="form-control" type="password" required="" id="password"
                                                    placeholder="Enter your password">
                                                    <div class="error-message" id="password_error"></div>
                                            </div>
                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input"
                                                        id="checkbox-signin">
                                                    <label class="form-check-label" for="checkbox-signin">Remember
                                                        me</label>
                                                </div>
                                            </div>
                                            <div class="mb-0 text-start">
                                                <button class="btn btn-soft-primary w-100"  id="login_btn"type="button"><i
                                                        class="ri-login-circle-fill me-1"></i> <span class="fw-bold">Log
                                                        In</span> </button>
                                            </div>

                                            <div class="text-center mt-4">
                                                <p class="text-muted fs-16">Sign in with</p>
                                                <div class="d-flex gap-2 justify-content-center mt-3">
                                                    <a href="javascript: void(0);" class="btn btn-soft-primary"><i
                                                            class="ri-facebook-circle-fill"></i></a>
                                                    <a href="javascript: void(0);" class="btn btn-soft-danger"><i
                                                            class="ri-google-fill"></i></a>
                                                    <a href="javascript: void(0);" class="btn btn-soft-info"><i
                                                            class="ri-twitter-fill"></i></a>
                                                    <a href="javascript: void(0);" class="btn btn-soft-dark"><i
                                                            class="ri-github-fill"></i></a>
                                                </div>
                                            </div>
                                        </form>
                                        <!-- end form-->
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>
            <div class="row">
                <div class="col-12 text-center">
                    <p class="text-dark-emphasis">Don't have an account? <a href="<?= base_url('/auth_signup') ?>"
                            class="text-dark fw-bold ms-1 link-offset-3 text-decoration-underline"><b>Sign up</b></a>
                    </p>
                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->

    <footer class="footer footer-alt fw-medium">
        <span class="text-dark">
            <script>document.write(new Date().getFullYear())</script> © myampl.in
        </span>
    </footer>
    <!-- Vendor js -->
    <script src="dash_assets/js/vendor.min.js"></script>

    <!-- App js -->
    <script src="dash_assets/js/app.min.js"></script>
    <script>
      $(document).ready(function() {
            function clearErrors() {
                $('.error-message').text('');
            }

            function displayErrors(errors) {
                if (!errors) {
                    return;
                }

                Object.keys(errors).forEach(function(field) {
                    $('#' + field + '_error').text(errors[field]);
                });
            }

            function validateForm() {
                clearErrors();

                var loginId = $('#login_id').val().trim();
                var password = $('#password').val();
                var valid = true;

                if (loginId === '') {
                    $('#login_id_error').text('User ID or Username is required');
                    valid = false;
                }

                if (password === '') {
                    $('#password_error').text('Password is required');
                    valid = false;
                } else if (password.length < 6) {
                    $('#password_error').text('Password must be at least 6 characters');
                    valid = false;
                }

                return valid;
            }

            $('#login_id, #password').on('input change', function() {
                $(this).closest('.form-group').find('.error-message').text('');
            });

            $('#login_btn').click(function(e) {
                e.preventDefault();

                if (!validateForm()) {
                    return;
                }

                var params = {
                    login_id: $('#login_id').val().trim(),
                    password: $('#password').val(),
                };

                $.ajax({
                  url: '<?= base_url('login/submit') ?>',
                  type: 'POST',
                  data: params,
                  dataType: 'json',
                  success: function(response) {
                      if (response.Resp_code === 'RCS') {
                          window.location.href = response.data.redirect_url;
                      } else {
                          clearErrors();

                          if (response.data && typeof response.data === 'object') {
                              displayErrors(response.data);
                          }

                          // Show general error message in alert box above the form
                          if (response.Resp_desc) {
                              $('#form_error_alert')
                                  .removeClass('d-none')
                                  .html(response.Resp_desc);
                          } else {
                              $('#form_error_alert')
                                  .removeClass('d-none')
                                  .html('Something went wrong. Please try again.');
                          }

                          // Scroll to the error alert
                          $('html, body').animate({
                              scrollTop: $('#form_error_alert').offset().top - 20
                          }, 300);
                      }
                  },
                  error: function(xhr) {
                    clearErrors();

                    var json = xhr.responseJSON;

                    if (json) {
                        // Display field-level validation errors
                        if (json.data && typeof json.data === 'object') {
                            displayErrors(json.data);
                        }

                        // Display general error alert
                        $('#form_error_alert')
                            .removeClass('d-none')
                            .html(json.Resp_desc || 'An error occurred. Please try again.');
                    } else {
                        $('#form_error_alert')
                            .removeClass('d-none')
                            .html('An error occurred. Please try again.');
                    }

                    // Scroll to alert
                    $('html, body').animate({
                        scrollTop: $('#form_error_alert').offset().top - 20
                    }, 300);
                }
              });
            });
        }); 
    </script>

</body>
</html>