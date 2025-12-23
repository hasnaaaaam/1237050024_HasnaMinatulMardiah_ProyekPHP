<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - Hasna Digital</title>
  <link rel="stylesheet" href="css/style1.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
  <div class="container">
    <div class="form-box box">

      <?php
      include "connection.php";

      $login_error = '';
      $login_success = '';

      if (isset($_POST['login'])) {
        // Validate inputs
        $email = trim($_POST['email'] ?? '');
        $pass = trim($_POST['password'] ?? '');

        if (empty($email) || empty($pass)) {
          $login_error = "Email dan kata sandi harus diisi";
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          $login_error = "Format email tidak valid";
        } else {
          // Use prepared statement to prevent SQL injection
          $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE email = ?");
          $stmt->bind_param("s", $email);
          $stmt->execute();
          $res = $stmt->get_result();

          if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $password = $row['password'];

            if (password_verify($pass, $password)) {
              $_SESSION['id'] = $row['id'];
              $_SESSION['username'] = $row['username'];
              $_SESSION['email'] = $row['email'];
              header("location: home.php");
              exit();
            } else {
              $login_error = "Kata sandi salah";
            }
          } else {
            $login_error = "Pengguna tidak ditemukan";
          }
          $stmt->close();
        }
      }
      ?>

      <?php if ($login_error != ''): ?>
        <div class="message alert alert-danger">
          <p><?php echo htmlspecialchars($login_error); ?></p>
        </div><br>
        <a href="login.php"><button class="btn">Coba Lagi</button></a>
      <?php else: ?>

        <header>Masuk</header>
        <hr>
        <form action="#" method="POST">

          <div class="form-box">

            <div class="input-container">
              <i class="fa fa-envelope icon"></i>
              <input class="input-field" type="email" placeholder="Alamat Email" name="email" required>
            </div>

            <div class="input-container">
              <i class="fa fa-lock icon"></i>
              <input class="input-field password" type="password" placeholder="Kata Sandi" name="password" required>
              <i class="fa fa-eye toggle icon"></i>
            </div>

            <div class="remember">
              <input type="checkbox" class="check" name="remember_me">
              <label for="remember">Ingat saya</label>
              <span><a href="forgot.php">Lupa kata sandi?</a></span>
            </div>

          </div>

          <input type="submit" name="login" id="submit" value="Masuk" class="button">

          <div class="links">
            Belum punya akun? <a href="signup.php">Daftar Sekarang</a>
          </div>

        </form>
      </div>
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