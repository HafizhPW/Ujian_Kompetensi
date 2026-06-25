<?php
session_start();
include "config/koneksi.php";

// Jika sudah login
if(isset($_SESSION['login'])){
    header("Location: index.php");
    exit;
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if($username == "" || $password == ""){

        $error = "Username dan Password harus diisi!";

    }else{

        $query = mysqli_query($conn,"SELECT * FROM admin WHERE username='$username'");

        if(mysqli_num_rows($query) == 1){

            $data = mysqli_fetch_assoc($query);

            // Password masih plaintext
            if(password_verify($password, $data['password'])){

                $_SESSION['login'] = true;
                $_SESSION['id_admin'] = $data['id_admin'];
                $_SESSION['username'] = $data['username'];

                header("Location: index.php");
                exit;

            }else{

                $error = "Password salah!";

            }

        }else{

            $error = "Username tidak ditemukan!";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="login-container">

<div class="login-box">

<h2>LOGIN ADMIN</h2>

<p>Sistem Faktur Penjualan</p>

<?php if(!empty($error)){ ?>

<div class="error">

<?= $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="input-group">

<label>Username</label>

<input
type="text"
name="username"
placeholder="Masukkan Username"
required>

</div>

<div class="input-group">

<label>Password</label>

<input
type="password"
name="password"
placeholder="Masukkan Password"
required>

</div>

<button
type="submit"
class="btn-login">

LOGIN

</button>

</form>

</div>

</div>

</body>

</html>