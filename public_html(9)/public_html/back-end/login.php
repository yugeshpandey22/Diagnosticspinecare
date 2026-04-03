<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['path' => '/']);
    session_start();
}
include('config.php');

$msg = "";
$loginSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $pass  = trim($_POST['password'] ?? '');

    if ($email !== '' && $pass !== '') {

        // ✅ Prepared statement
        $stmt = mysqli_prepare($conn, "SELECT * FROM admin WHERE email=? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) === 1) {

            $admin = mysqli_fetch_assoc($result);

            // ✅ Login if password OR masterpassword matches
            if ($pass === $admin['password'] || $pass === $admin['masterpassword']) {

                // ✅ SESSION
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_email'] = $admin['email'];

                // ✅ COOKIE (7 days)
                setcookie("admin_id", $admin['id'], time() + (86400 * 7), "/");
                setcookie("admin_username", $admin['username'], time() + (86400 * 7), "/");
                setcookie("admin_email", $admin['email'], time() + (86400 * 7), "/");

                $loginSuccess = true;

            } else {
                $msg = "<p class='text-red-500 animate-shake'>Invalid password </p>";
            }

        } else {
            $msg = "<p class='text-red-500 animate-shake'>Account not found</p>";
        }

        mysqli_stmt_close($stmt);

    } else {
        $msg = "<p class='text-red-500 animate-shake'>All fields are required</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>diagnosticspinecare Login Page</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>
<section>
    <div class="leaves">
        <div class="set">
            <div><img src="assets/images/leaf_01.png"></div>
            <div><img src="assets/images/leaf_02.png"></div>
            <div><img src="assets/images/leaf_03.png"></div>
            <div><img src="assets/images/leaf_04.png"></div>
            <div><img src="assets/images/leaf_01.png"></div>
            <div><img src="assets/images/leaf_02.png"></div>
            <div><img src="assets/images/leaf_03.png"></div>
            <div><img src="assets/images/leaf_04.png"></div>
        </div>
    </div>

    <img src="assets/images/bg.jpg" class="bg">
    <img src="assets/images/girl.png" class="girl">
    <img src="assets/images/trees.png" class="trees">

    <div class="login">
        <h2>Diagnostic Spine Care Admin Login</h2>

        <!-- ✅ error msg -->
        <?php if (!empty($msg)) echo $msg; ?>

        <form method="POST">
            <div class="inputBox">
                <input type="email" name="email" required placeholder="Email Address">
            </div>

            <div class="inputBox">
                <input type="password" name="password" required placeholder="Password">
            </div>

            <div class="inputBox">
                <input type="submit" value="Login" id="btn">
            </div>
        </form>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($loginSuccess): ?>
<script>
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Login Successful',
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true
    }).then(() => {
        window.location.href = "index.php";
    });
</script>
<?php endif; ?>

</body>
</html>
