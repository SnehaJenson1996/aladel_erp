<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Al Adel|ERP</title>
    <link rel="icon" href="<?= base_url('public/assets/images/favicon.ico'); ?>" type="image/x-icon">

    <!-- Bootstrap -->
    <link href=<?php echo base_url()."/vendors/bootstrap/dist/css/bootstrap.min.css"; ?> rel="stylesheet">
    <!-- Font Awesome -->
    <link href=<?php echo base_url()."/vendors/font-awesome/css/font-awesome.min.css"; ?> rel="stylesheet">
    <!-- NProgress -->
    <link href=<?php echo base_url()."/vendors/nprogress/nprogress.css"; ?> rel="stylesheet">
    <!-- Animate.css -->
    <link href=<?php echo base_url()."/vendors/animate.css/animate.min.css"; ?> rel="stylesheet">

    <!-- Custom Theme Style -->
    <link href=<?php echo base_url()."public/build/css/custom.min.css"; ?> rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
      /* Client colours, taken from the Al Adel logo */
      :root { --brand: #b07d0a; --brand-dark: #7d5808; }
      body.login {
        min-height: 100vh;
        background: #3d2c06 url("<?= base_url('public/assets/images/login_bg.svg'); ?>") center / cover no-repeat fixed;
      }
      .login_wrapper { max-width: 400px; margin: 0 auto; padding: 5vh 15px; }
      .login_form { position: static; }
      .login_content {
        background: #fff; border-top: 5px solid var(--brand); border-radius: 10px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, .3); padding: 25px 30px; text-shadow: none;
      }
      .login_content h1 { color: var(--brand-dark); }
      .login_content .field { margin-bottom: 15px; text-align: left; }
      .login_content form .field input.form-control { margin: 0; }
      .login_content form .field input.form-control:focus { border-color: var(--brand); }
      .field-error { display: block; color: #c0392b; font-size: 12px; margin-top: 4px; }
      .login_content .btn-login, .login_content .btn-login:focus {
        float: none; width: 100%; margin: 0; background: var(--brand); border-color: var(--brand); color: #fff;
      }
      .login_content .btn-login:hover { background: var(--brand-dark); color: #fff; }
      .login_content a { color: var(--brand-dark); }
      @media (max-width: 480px) {
        .login_wrapper { padding-top: 15px; }
        .login_content { padding: 20px 18px; }
      }
    </style>
  </head>

  <body class="login">
    <div>
      <div class="login_wrapper">
        <div class="animate form login_form">
          <section class="login_content">
          <div class="text-center mb-3">
          <img src="<?= base_url() ?>public/assets/images/adellogo.png" alt="AL Adel ERP Logo" style="width:100px;height:auto;">
          <!-- <h2 style="margin-top:10px;">AL Adel ERP</h2> -->
        </div>
            <?php
              $errors   = $this->session->flashdata('login_errors') ?: array();
              $failed   = $this->session->flashdata('login_error');
              $username = $this->session->flashdata('login_username');
            ?>
            <form id="loginForm" action="<?php echo base_url().'index.php/Login/validate_credentials'; ?>" method="post" novalidate>
              <h1>Login</h1>
              <?php if ($failed): ?>
                <div class="alert alert-danger" role="alert"><?= html_escape($failed) ?></div>
              <?php endif; ?>
              <div class="field">
                <input type="text" class="form-control" placeholder="Username" name="user_login" value="<?= html_escape($username) ?>" />
                <span class="field-error"><?= isset($errors['user_login']) ? html_escape($errors['user_login']) : '' ?></span>
              </div>
              <div class="field">
                <input type="password" class="form-control" placeholder="Password" name="user_password" />
                <span class="field-error"><?= isset($errors['user_password']) ? html_escape($errors['user_password']) : '' ?></span>
              </div>
              <div>
                <button type="submit" class="btn btn-default btn-login">Log in</button>
                <!-- <a class="reset_pass" href="#">Lost your password?</a> -->
              </div>
            </form>
              <div class="clearfix"></div>

              <div class="separator">
                <!-- <p class="change_link">New to site?
                  <a href="#signup" class="to_register"> Create Account </a>
                </p> -->

                <div class="clearfix"></div>
                <br />

                <div>
                  <h1><i class="fas fa-door-open"></i> AL Adel ERP</h1>
                  <p>©<?php echo date('Y'); ?> Design and developed 
                  <span class="">
                      <svg class="icon-15" width="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path fill-rule="evenodd" clip-rule="evenodd" d="M15.85 2.50065C16.481 2.50065 17.111 2.58965 17.71 2.79065C21.401 3.99065 22.731 8.04065 21.62 11.5806C20.99 13.3896 19.96 15.0406 18.611 16.3896C16.68 18.2596 14.561 19.9196 12.28 21.3496L12.03 21.5006L11.77 21.3396C9.48102 19.9196 7.35002 18.2596 5.40102 16.3796C4.06102 15.0306 3.03002 13.3896 2.39002 11.5806C1.26002 8.04065 2.59002 3.99065 6.32102 2.76965C6.61102 2.66965 6.91002 2.59965 7.21002 2.56065H7.33002C7.61102 2.51965 7.89002 2.50065 8.17002 2.50065H8.28002C8.91002 2.51965 9.52002 2.62965 10.111 2.83065H10.17C10.21 2.84965 10.24 2.87065 10.26 2.88965C10.481 2.96065 10.69 3.04065 10.89 3.15065L11.27 3.32065C11.3618 3.36962 11.4649 3.44445 11.554 3.50912C11.6104 3.55009 11.6612 3.58699 11.7 3.61065C11.7163 3.62028 11.7329 3.62996 11.7496 3.63972C11.8354 3.68977 11.9247 3.74191 12 3.79965C13.111 2.95065 14.46 2.49065 15.85 2.50065ZM18.51 9.70065C18.92 9.68965 19.27 9.36065 19.3 8.93965V8.82065C19.33 7.41965 18.481 6.15065 17.19 5.66065C16.78 5.51965 16.33 5.74065 16.18 6.16065C16.04 6.58065 16.26 7.04065 16.68 7.18965C17.321 7.42965 17.75 8.06065 17.75 8.75965V8.79065C17.731 9.01965 17.8 9.24065 17.94 9.41065C18.08 9.58065 18.29 9.67965 18.51 9.70065Z" fill="currentColor"></path>
                      </svg>
                  </span> by <a target='_blank' href="https://www.concepts360plus.com/">Concepts 360 Plus</a>.
                  </p>
                </div>
              </div>
          </section>
        </div>

      </div>
    </div>
    <script>
      // Validate both fields together before submitting
      document.getElementById('loginForm').addEventListener('submit', function (e) {
        var messages = { user_login: 'Username is required.', user_password: 'Password is required.' };
        var first = null;
        for (var name in messages) {
          var input = this.elements[name];
          var value = name === 'user_login' ? input.value.trim() : input.value;
          input.parentNode.querySelector('.field-error').textContent = value ? '' : messages[name];
          if (!value && !first) { first = input; }
        }
        if (first) { e.preventDefault(); first.focus(); }
      });
    </script>
  </body>
</html>
