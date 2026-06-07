<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';

// Debugging
// var_dump($koneksi);
if (!isset($koneksi)) {
    die("Koneksi database tidak tersedia");
}

// Tambahkan fungsi untuk membersihkan input
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<style>
    .main{
        height: 100vh;
    }

    .login-box{
        width: 500px;
        height: 300px;
        box-sizing: border-box;
        border-radius: 10px;
    }
</style>

<body>
    <div class="main d-flex flex-column justify-content-center align-items-center">
        <div class="login-box p-5 shadow">
            <form action="" method="post">
                <div>
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username">
                </div>

                <div class="position-relative">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                    <button type="button" class="btn btn-outline-secondary position-absolute end-0 top-50 translate-middle-y" id="togglePassword" style="margin-top: 12px;">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <div>
                    <button class="btn btn-success form-control mt-3" type="submit" name="loginbtn">Login</button>
                </div>
            </form>
        </div>

        <div class="mt-3" style="width: 500px;">
            <?php
                if(isset($_POST['loginbtn'])){
                    // Gunakan fungsi clean_input untuk membersihkan input
                    $username = clean_input($_POST['username']);
                    $password = clean_input($_POST['password']);
                    
                    // Debugging
                    echo "Username: " . $username . "<br>";
                    
                    // Gunakan query biasa untuk debugging
                    $query = "SELECT * FROM users WHERE username = '$username'";
                    $result = mysqli_query($koneksi, $query);
                    
                    if (!$result) {
                        die("Error in query: " . mysqli_error($koneksi));
                    }
                    
                    $data = mysqli_fetch_assoc($result);
                    
                    // Debugging
                    var_dump($data);
                    
                    if($data){
                        // Debugging
                        echo "Password dari database: " . $data['password'] . "<br>";
                        echo "Password yang diinput: " . $password . "<br>";
                        
                        if (password_verify($password, $data['password'])){
                            $_SESSION['user_id'] = $data['id'];
                            $_SESSION['username'] = $data['username'];
                            $_SESSION['login'] = true;
                            header('location: ../adminpanel');
                            exit();
                        }
                        else{
                            $error_message = "Password atau Username salah";
                        }
                    }
                    else{
                        $error_message = "Akun tidak tersedia";
                    }
                    
                    // Tampilkan pesan error jika ada
                    if (isset($error_message)) {
                        echo '<div class="alert alert-warning" role="alert">' . $error_message . '</div>';
                    }
                }
            ?>
        </div>
    
    
    
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.querySelector('i').classList.toggle('bi-eye');
            this.querySelector('i').classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>
