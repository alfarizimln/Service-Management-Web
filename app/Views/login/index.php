<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Difo.Com | Login</title>

  <!-- Google Font -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= base_url() ?>/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?= base_url() ?>/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= base_url() ?>/dist/css/adminlte.min.css">

  <style>
     body {
      background: linear-gradient(to right, #D48D2A
      ,rgb(212, 141, 42), #D48D2A
    );
      font-family: 'Source Sans Pro', sans-serif;
    }

    .login-box {
      width: 100%;
      max-width: 400px;
      margin: 7% auto;
    }

    .card {
      border-radius: 1rem;
    }

    .logo-container {
      text-align: center;
      margin-bottom: 20px;
    }

    .logo-container img {
      width: 100px;
      margin-bottom: 10px;
    }

    .logo-container h3 {
      margin: 0;
      font-weight: 600;
      color: #28a745;
    }

    .login-card-body {
      padding: 2rem;
    }

    .btn-success {
      background-color: #28a745;
      border-color: #28a745;
    }

    .btn-success:hover {
      background-color: #218838;
      border-color: #1e7e34;
    }

    .form-control:focus {
      border-color: #28a745;
      box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }

    .invalid-feedback {
      font-size: 0.875em;
    }

    .login-box-msg {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #6c757d;
    }
  </style>
</head>

<body class="hold-transition login-page">
  <div class="login-box">
    <div class="card shadow">
      <div class="card-body login-card-body">

        <!-- Logo dan Judul -->
        <div class="logo-container">
          <img src="<?= base_url() ?>/dist/img/logo.png" alt="Logo">
          <h3>Silakan Login</h3>
        </div>

        <p class="login-box-msg">Masukkan ID dan Password Anda</p>

        <?= form_open('login/cekUser'); ?>
        <?php if (session()->getFlashdata('sukses')): ?>
          <div class="alert alert-success">
            <?= session()->getFlashdata('sukses') ?>
          </div>
        <?php endif; ?>
        <?= csrf_field(); ?>

        <!-- Input ID User -->
        <div class="input-group mb-3">
          <?php $isInvalidUser = (session()->getFlashdata('errIdUser')) ? 'is-invalid' : ''; ?>
          <input type="text" name="iduser" class="form-control <?= $isInvalidUser ?>" placeholder="ID User" autofocus>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <?php if (session()->getFlashdata('errIdUser')): ?>
          <div class="invalid-feedback d-block">
            <?= session()->getFlashdata('errIdUser') ?>
          </div>
        <?php endif; ?>

        <!-- Input Password -->
        <div class="input-group mb-3 mt-3">
          <?php $isInvalidPassword = (session()->getFlashdata('errPassword')) ? 'is-invalid' : ''; ?>
          <input type="password" name="pass" class="form-control <?= $isInvalidPassword ?>" placeholder="Password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <?php if (session()->getFlashdata('errPassword')): ?>
          <div class="invalid-feedback d-block">
            <?= session()->getFlashdata('errPassword') ?>
          </div>
        <?php endif; ?>

        <!-- Tombol Login -->
        <div class="mt-4 mb-3">
          <button type="submit" class="btn btn-success btn-block">Login</button>
        </div>

        <!-- Link Tambahan -->
        <div class="text-center">
          <p class="mb-1">Belum punya akun?
            <a href="<?= site_url('register') ?>">Daftar di sini</a>
          </p>
          <p class="mb-1">
            <a href="<?= site_url('/') ?>">Kembali</a>
          </p>
        </div>

        <?= form_close(); ?>

      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="<?= base_url() ?>/plugins/jquery/jquery.min.js"></script>
  <script src="<?= base_url() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url() ?>/dist/js/adminlte.min.js"></script>

  <script>
  // Auto hide alerts after 3 seconds
  $(document).ready(function() {
    // Hide alert after 3 seconds
    setTimeout(function() {
      $('.alert').fadeOut('slow');
    }, 3000); // 3000 milliseconds = 3 seconds
  });
</script>
</body>

</html>