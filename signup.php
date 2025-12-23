<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar - Hasna Digital</title>
  <link rel="stylesheet" href="css/style1.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>

<body>
  <div class="container">
    <div class="form-box box">


      <header>Daftar Akun</header>
      <hr>

      <form action="#" method="POST">


        <div class="form-box">

          <?php

          session_start();

          include "connection.php";

          $error = '';
          $success = '';

          if (isset($_POST['register'])) {
            $name = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pass = trim($_POST['password'] ?? '');
            $cpass = trim($_POST['cpass'] ?? '');

            // Validation
            if (empty($name) || empty($email) || empty($pass) || empty($cpass)) {
              $error = "Semua bidang harus diisi";
            } else if (strlen($name) < 3) {
              $error = "Nama pengguna minimal 3 karakter";
            } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
              $error = "Format email tidak valid";
            } else if (strlen($pass) < 6) {
              $error = "Kata sandi minimal 6 karakter";
            } else if ($pass !== $cpass) {
              $error = "Kata sandi tidak cocok";
            } else {
              // Use prepared statement to prevent SQL injection
              $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
              $stmt->bind_param("s", $email);
              $stmt->execute();
              $res = $stmt->get_result();

              if ($res->num_rows > 0) {
                $error = "Email ini sudah terdaftar. Gunakan email lain";
              } else {
                $passwd = password_hash($pass, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO users(username, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $passwd);

                if ($stmt->execute()) {
                  $success = "Pendaftaran berhasil! Anda sekarang dapat masuk";
                } else {
                  $error = "Pendaftaran gagal. Silakan coba lagi";
                }
              }
              $stmt->close();
            }
          } else {
            ?>

            <?php if ($error != ''): ?>
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php endif; ?>

            <?php if ($success != ''): ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <center><a href="login.php"><button class="btn">Login Now</button></a></center>
            <?php else: ?>

            <div class="input-container">
              <i class="fa fa-user icon"></i>
              <input class="input-field" type="text" placeholder="Nama Pengguna" name="username" required>
            </div>

            <div class="input-container">
              <i class="fa fa-envelope icon"></i>
              <input class="input-field" type="email" placeholder="Alamat Email" name="email" required>
            </div>

            <div class="input-container">
              <i class="fa fa-lock icon"></i>
              <input class="input-field password" type="password" placeholder="Kata Sandi" name="password" required>
              <i class="fa fa-eye icon toggle"></i>
            </div>

            <div class="input-container">
              <i class="fa fa-lock icon"></i>
              <input class="input-field" type="password" placeholder="Konfirmasi Kata Sandi" name="cpass" required>
              <i class="fa fa-eye icon"></i>
            </div>

          </div>


          <center><input type="submit" name="register" id="submit" value="Daftar" class="btn"></center>


          <div class="links">
            Sudah punya akun? <a href="login.php">Masuk Sekarang</a>
          </div>

        </form>
      </div>
      <?php
          }
          ?>
            <?php endif; ?>
  </div>

  <script>
    const toggle = document.querySelector(".toggle"),
      input = document.querySelector(".password");
    toggle.addEventListener("click", () => {
      if (input.type === "password") {
        input.type = "text";
        toggle.classList.replace("fa-eye-slash", "fa-eye");
      } else {
        input.type = "password";
      }
    })
  </script>
</body>

</html>