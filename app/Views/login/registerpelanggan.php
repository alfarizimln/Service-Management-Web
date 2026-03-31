<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Difo.Com | Registrasi Pelanggan</title>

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
      background: linear-gradient(to right, #D48D2A, rgb(212, 141, 42), #D48D2A);
      font-family: 'Source Sans Pro', sans-serif;
    }

    .register-box {
      width: 100%;
      max-width: 500px;
      margin: 5% auto;
    }

    .logo-container {
      text-align: center;
      margin-bottom: 20px;
    }

    .logo-container img {
      width: 100px;
    }

    .logo-container h3 {
      color: #28a745;
      margin-top: 10px;
    }

    .btn-primary:hover {
      background-color: #218838;
      border-color: #1e7e34;
    }

    .btn-primary {
      background-color: #28a745;
      border-color: #28a745;
    }
  </style>
</head>

<body class="hold-transition register-page">
  <div class="register-box">
    <div class="card shadow">
      <div class="card-body register-card-body">
        <div class="logo-container">
          <img src="<?= base_url() ?>/dist/img/logo.png" alt="Logo">
          <h3>Registrasi Pelanggan</h3>
        </div>

        <?= form_open('register/simpan'); ?>
        <?= csrf_field(); ?>
        <?php $validation = session()->getFlashdata('validation'); ?>

        <div class="input-group mb-1">
          <input type="text" name="username" class="form-control" placeholder="Username" value="<?= old('username') ?>"
            autofocus>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user-circle"></span>
            </div>
          </div>
        </div>
        <?php if ($validation && $validation->getError('username')): ?>
          <small class="text-danger"><?= $validation->getError('username') ?></small>
        <?php endif; ?>

        <div class="input-group mb-1 mt-3">
          <input type="text" name="namapelanggan" class="form-control" placeholder="Nama Lengkap"
            value="<?= old('namapelanggan') ?>" >
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <?php if ($validation && $validation->getError('namapelanggan')): ?>
          <small class="text-danger"><?= $validation->getError('namapelanggan') ?></small>
        <?php endif; ?>

        <div class="input-group mb-1 mt-3">
          <input type="password" name="password" class="form-control" placeholder="Password" >
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <?php if ($validation && $validation->getError('password')): ?>
          <small class="text-danger"><?= $validation->getError('password') ?></small>
        <?php endif; ?>

        <div class="input-group mb-1 mt-3">
          <input type="text" name="alamat" class="form-control" placeholder="Alamat" value="<?= old('alamat') ?>"
            >
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-map-marker-alt"></span>
            </div>
          </div>
        </div>
        <?php if ($validation && $validation->getError('alamat')): ?>
          <small class="text-danger"><?= $validation->getError('alamat') ?></small>
        <?php endif; ?>

        <div class="input-group mb-1 mt-3">
          <input type="text" name="notelp" class="form-control" placeholder="No. Telepon" value="<?= old('notelp') ?>"
            >
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-phone"></span>
            </div>
          </div>
        </div>
        <?php if ($validation && $validation->getError('notelp')): ?>
          <small class="text-danger"><?= $validation->getError('notelp') ?></small>
        <?php endif; ?>

        <div class="row mt-4">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Daftar</button>
          </div>
        </div>

        <?= form_close(); ?>

        <p class="mt-3 text-center">
          Sudah punya akun? <a href="<?= site_url('login') ?>">Login di sini</a>
        </p>
      </div>
    </div>
  </div>

  <script src="<?= base_url() ?>/plugins/jquery/jquery.min.js"></script>
  <script src="<?= base_url() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url() ?>/dist/js/adminlte.min.js"></script>

  <script>
    // Auto hide alerts after 3 seconds
    $(document).ready(function () {
      // Hide alert after 3 seconds
      setTimeout(function () {
        $('.alert').fadeOut('slow');
      }, 3000); // 3000 milliseconds = 3 seconds
    });
  </script>
</body>

</html>