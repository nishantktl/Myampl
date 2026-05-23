<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Sign Up || MY AMPL</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- App favicon -->
    <link rel="shortcut icon" href="assets_old/logo/amp_logo.png">

    <!-- Theme Config Js -->
    <script src="dash_assets/js/config.js"></script>

    <!-- App css -->
    <link href="dash_assets/css/app.min.css" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Icons css -->
    <link href="dash_assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    
    <style>
      .registration-modal .modal-content {
          border: none;
          border-radius: 18px;
          overflow: hidden;
          box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
      }

      .registration-modal .modal-body {
          padding: 2rem;
      }

      .registration-modal .success-icon {
          width: 72px;
          height: 72px;
          border-radius: 50%;
          background: linear-gradient(135deg, #22c55e, #16a34a);
          color: #fff;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 34px;
          margin: 0 auto 1rem;
          box-shadow: 0 10px 25px rgba(34, 197, 94, 0.35);
      }

      .registration-modal .modal-title {
          font-size: 1.5rem;
          font-weight: 700;
          color: #212529;
          margin-bottom: 0.25rem;
      }

      .registration-modal .modal-subtitle {
          color: #6c757d;
          font-size: 0.95rem;
          margin-bottom: 1.5rem;
      }

      .registration-modal .details-card {
          background: #f8f9fa;
          border: 1px solid #eef0f2;
          border-radius: 14px;
          padding: 0;
          overflow: hidden;
      }

      .registration-modal .detail-row {
          display: flex;
          justify-content: space-between;
          gap: 12px;
          padding: 12px 16px;
          border-bottom: 1px solid #e9ecef;
      }

      .registration-modal .detail-row:last-child {
          border-bottom: none;
      }

      .registration-modal .detail-label {
          font-size: 0.85rem;
          color: #6c757d;
          font-weight: 500;
          min-width: 120px;
      }

      .registration-modal .detail-value {
          font-size: 0.9rem;
          font-weight: 600;
          color: #212529;
          text-align: right;
          word-break: break-word;
      }

      .registration-modal .detail-value.primary {
          color: #0d6efd;
      }

      .registration-modal .detail-value.success {
          color: #198754;
      }

      .registration-modal .detail-value.warning {
          color: #f59f00;
      }

      .registration-modal .note-text {
          font-size: 0.8rem;
          color: #6c757d;
          margin-top: 1rem;
          margin-bottom: 1.5rem;
      }

      .registration-modal .btn-login {
          border-radius: 10px;
          font-weight: 600;
          padding: 0.75rem 1rem;
          font-size: 0.95rem;
          box-shadow: 0 6px 18px rgba(25, 135, 84, 0.2);
      }
    </style>
</head>

<body class="authentication-bg">

    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5 position-relative">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-8 col-lg-10">
                    <div class="card overflow-hidden bg-opacity-25">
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
                                    <div class="p-2 my-auto" id="signup_form">
                                       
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
                    <p class="text-dark-emphasis">Already have account? <a href="<?= base_url('/auth_signin') ?>"
                            class="text-dark fw-bold ms-1 link-offset-3 text-decoration-underline"><b>Log In</b></a>
                    </p>
                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->

    <footer class="footer footer-alt fw-medium">
        <span class="text-dark-emphasis">
            <script>document.write(new Date().getFullYear())</script> © myampl.in
        </span>
    </footer>

    <!-- Vendor js -->
    <script src="dash_assets/js/vendor.min.js"></script>

    <!-- App js -->
    <script src="dash_assets/js/app.min.js"></script>

</body>
</html>
<script>
var auth_signup = (function () {

    var signup_obj = {
        
        action: false,
        type: "",
        

        signup_form : function () {
            if(signup_obj.action === false && signup_obj.type == "" ){
                
                signup_obj.type = "Show Signup Form Window";
                signup_obj.action = true;
                
                let htmlx = ` <h4 class="fs-20 text-center">Sign Up</h4>

                                        <!-- form -->
                                            <div class="mb-3">
                                                <label for="sponser_id" class="form-label">Sponser ID</label>
                                                <input class="form-control" type="text" id="sponser_id"
                                                    placeholder="Enter Sponser ID" required="">
                                            </div>
                                            <div class="mb-3">
                                                <label for="fullname" class="form-label">Full Name</label>
                                                <input class="form-control" type="text" id="fullname"
                                                    placeholder="Enter your name" required="">
                                            </div>
                                            <div class="mb-3">
                                                <label for="phone" class="form-label">Mobile</label>
                                                <input class="form-control" type="text" id="phone" required=""
                                                    placeholder="Enter your Mobile">
                                            </div>
                                            <div class="mb-3">
                                                <label for="emailaddress" class="form-label">Email Address</label>
                                                <input class="form-control" type="email" id="emailaddress" required=""
                                                    placeholder="Enter your E-Mail">
                                            </div>
                                            <div class="mb-3">
                                                <label for="password" class="form-label">Password</label>
                                                <input class="form-control" type="password" required="" id="password"
                                                    placeholder="Enter your password">
                                            </div>
                                            <div class="mb-3">
                                                <label for="conf_password" class="form-label">Confirm Password</label>
                                                <input class="form-control" type="password" required="" id="conf_password"
                                                    placeholder="Enter your password">
                                            </div>
                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input"
                                                        id="term_condition">
                                                    <label class="form-check-label" for="checkbox-signup">I accept <a
                                                            href="javascript: void(0);" class="text-muted">Terms &
                                                            Conditions</a></label>
                                                </div>
                                            </div>
                                            <div class="mb-0 d-grid text-center">
                                                <button class="btn btn-primary fw-semibold" id="register_user">Sign Up</button>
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
                                        `;
                                    $('#signup_form').html(htmlx).show();  
                                    
                                    $('#register_user').on('click',function(){
                                        
                                        if(signup_obj.action === true && signup_obj.type == "Show Signup Form Window"){
                                            
                                            
                                            var params = {
                                                valid : true,
                                            }
                                            
                                            params.sponser_id = $('#sponser_id').val();
                                            params.username = $('#fullname').val();
                                            params.phone = $('#phone').val();
                                            params.email = $('#emailaddress').val();
                                            params.password = $('#password').val();
                                            params.conf_password = $('#conf_password').val();
                                            params.term_condition = $('#term_condition').is(':checked');
                                            
                                            if(params.sponser_id ==''){
                                                alert('Please Enter the Sponser ID');
                                                params.valid = false;
                                                return false;
                                            }
                                            
                                            if(params.username ==''){
                                                alert('Please Enter the User Name');
                                                params.valid = false;
                                                return false;
                                            }
                                            
                                            if(params.phone ==''){
                                                alert('Please Enter the Mobile');
                                                params.valid = false;
                                                return false;
                                            }
                                            
                                            if(params.email ==''){
                                                alert('Please Enter the Email Address');
                                                params.valid = false;
                                                return false;
                                            }
                                            
                                            if(params.password ==''){
                                                alert('Please Enter the Password');
                                                params.valid = false;
                                                return false;
                                            }
                                            
                                            if(params.conf_password ==''){
                                                alert('Please Enter the Confirm Password');
                                                params.valid = false;
                                                return false;
                                            }
                                            
                                            
                                            
                                            if(params.valid === true){
                                                
                                                
                                                signup_obj.type = "Show Insert User Signup Form Window";
                                                signup_obj.action = true;
                                            
                                                
                                                $.ajax({
                                                    url : '<?= base_url("User/auth_signup") ?>',
                                                    dataType : 'JSON',
                                                    method : 'POST',
                                                    data : params
                                                    
                                                })
                                                .done(function(res){
                                                    signup_obj.type = "Show Signup Form Window";
                                                    signup_obj.action = false;
                                                
                                                    // remove old errors
                                                    $('.error-msg').remove();
                                                
                                                    if(res.Resp_code === 'ERR'){
                                                
                                                        // Validation errors object
                                                        if(typeof res.data === 'object'){
                                                
                                                            $.each(res.data, function(key, value){
                                                                let fieldId = key;
                                                
                                                                if(key == 'username'){
                                                                    fieldId = 'fullname';
                                                                }
                                                
                                                                if(key == 'email'){
                                                                    fieldId = 'emailaddress';
                                                                }
                                                
                                                                $('#' + fieldId).after(
                                                                    '<small class="text-danger error-msg">'+value+'</small>'
                                                                );
                                                            });
                                                
                                                        }else{
                                                            alert(res.Resp_desc);
                                                        }
                                                
                                                    }else if(res.Resp_code === 'RCS'){
                                                
                                                        //alert(res.Resp_desc);
                                                
                                                        // redirect
                                                        // window.location.href = "<?= base_url('/auth_signin') ?>";
                                                        let modalHtml = `
                                                            <div class="modal fade registration-modal"
                                                                id="registrationSuccessModal"
                                                                tabindex="-1"
                                                                aria-hidden="true">
                                
                                                                <div class="modal-dialog modal-dialog-centered">
                                                                    <div class="modal-content">
                                
                                                                        <div class="modal-body text-center">
                                
                                                                            <div class="success-icon">
                                                                                <i class="mdi mdi-check"></i>
                                                                            </div>
                                
                                                                            <h4 class="modal-title">${res.Resp_desc}</h4>
                                                                            <div class="details-card text-start">
                                
                                                                                <div class="detail-row">
                                                                                    <div class="detail-label">User ID</div>
                                                                                    <div class="detail-value primary">
                                                                                        ${res.data.user_id}
                                                                                    </div>
                                                                                </div>
                                
                                                                                <div class="detail-row">
                                                                                    <div class="detail-label">Username</div>
                                                                                    <div class="detail-value">
                                                                                        ${res.data.username}
                                                                                    </div>
                                                                                </div>
                                
                                                                                <div class="detail-row">
                                                                                    <div class="detail-label">Email</div>
                                                                                    <div class="detail-value">
                                                                                        ${res.data.email}
                                                                                    </div>
                                                                                </div>
                                
                                                                                <div class="detail-row">
                                                                                    <div class="detail-label">Phone</div>
                                                                                    <div class="detail-value">
                                                                                        ${res.data.phone}
                                                                                    </div>
                                                                                </div>
                                
                                                                                <div class="detail-row">
                                                                                    <div class="detail-label">Password</div>
                                                                                    <div class="detail-value">
                                                                                        ${res.data.password}
                                                                                    </div>
                                                                                </div>
                                
                                                                                <div class="detail-row">
                                                                                    <div class="detail-label">Transaction PIN</div>
                                                                                    <div class="detail-value warning">
                                                                                        ${res.data.txn_pin}
                                                                                    </div>
                                                                                </div>
                                
                                                                                <div class="detail-row">
                                                                                    <div class="detail-label">Signup Bonus</div>
                                                                                    <div class="detail-value success">
                                                                                        ₹${res.data.bonus}
                                                                                    </div>
                                                                                </div>
                                
                                                                            </div>
                                
                                                                            <p class="note-text">
                                                                                Please save your login credentials and transaction PIN for future use.
                                                                            </p>
                                
                                                                            <a href="<?= base_url('login') ?>"
                                                                              class="btn btn-success btn-login w-100">
                                                                                Go to Login
                                                                            </a>
                                
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        `;
                                
                                                          $('body').append(modalHtml);
                                
                                                          // Initialize Bootstrap modal
                                                          var modalElement = document.getElementById('registrationSuccessModal');
                                                          var successModal = new bootstrap.Modal(modalElement);
                                
                                                          // Show modal
                                                          successModal.show();
                                
                                                          // Remove modal from DOM after it is hidden
                                                          modalElement.addEventListener('hidden.bs.modal', function () {
                                                              successModal.dispose();
                                                              $('#registrationSuccessModal').remove();
                                                          });
                                                    }
                                                
                                                })
                                                .fail(function(xhr){
                                                
                                                    signup_obj.type = "Show Signup Form Window";
                                                    signup_obj.action = false;
                                                
                                                    $('.error-msg').remove();
                                                
                                                    // backend validation error
                                                    if(xhr.responseJSON){
                                                
                                                        let res = xhr.responseJSON;
                                                
                                                        if(res.data){
                                                
                                                            $.each(res.data, function(key, value){
                                                
                                                                let fieldId = key;
                                                
                                                                if(key == 'username'){
                                                                    fieldId = 'fullname';
                                                                }
                                                
                                                                if(key == 'email'){
                                                                    fieldId = 'emailaddress';
                                                                }
                                                
                                                                $('#' + fieldId).after(
                                                                    '<small class="text-danger error-msg">'+value+'</small>'
                                                                );
                                                            });
                                                
                                                        }else{
                                                            alert(res.Resp_desc);
                                                        }
                                                
                                                    }else{
                                                        alert('Something went wrong');
                                                    }
                                                
                                                });
                                                
                                            }
                                            
                                            
                                        }else{
                                            alert("Please Wait!!");
                                            
                                        }
                                        
                                    });
                                        
                
            }else{
                alert("Please Wait!!");
            }
        },

        bye: function () {
            console.log('bye');
        },

        init: function () {
            signup_obj.signup_form();
            signup_obj.bye();
        }
    };

    return signup_obj;

})();

$(document).ready(function () {
    auth_signup.init();
});
</script>