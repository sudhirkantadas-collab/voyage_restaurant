<?php
session_start();
ob_start();

// If already logged in, go to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

include "../connection.php";
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>voyage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- Prevent browser caching this page -->
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <!-- App favicon -->
    <link rel="shortcut icon" href="../voyagelogo.jpeg">
    <!-- Bootstrap Css -->
    <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
</head>

<body class="auth-body-bg">

    <div class="container-fluid">
        <!-- Log In page -->
        <div class="row">
            <div class="col-lg-3 pe-0">
                <div class="card mb-0 shadow-none">
                    <div class="card-body">

                        <h3 class="text-center m-0">
                            <a href="index.html" class="logo logo-admin">
                                <img src="../voyagelogo.jpeg" alt="logo" class="my-3"
                                    style="max-height: 80px; border-radius: 50%;">
                            </a>
                        </h3>

                        <div class="px-2 mt-2">
                            <h4 class="font-size-18 mb-2 text-center">Welcome Back !</h4>

                            <?php if (isset($error_message)): ?>
                                <div class="alert alert-danger text-center"><?= htmlspecialchars($error_message) ?></div>
                            <?php endif; ?>

                            <?php if (isset($success_message)): ?>
                                <div class="alert alert-success text-center"><?= htmlspecialchars($success_message) ?></div>
                            <?php endif; ?>

                            <form class="form-horizontal my-4" action="" method="post">

                                <div class="mb-3">
                                    <label class="form-label" for="username">Useremail</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon1">
                                            <i class="far fa-user"></i>
                                        </span>
                                        <input type="text" class="form-control" id="username" name="username"
                                            placeholder="Enter email id"
                                            value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                                            required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="userpassword">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon2">
                                            <i class="fa fa-key"></i>
                                        </span>
                                        <input type="password" class="form-control" id="userpassword" name="password"
                                            placeholder="Enter password" required>
                                    </div>
                                </div>

                                <div class="mb-3 mb-0 row mt-4">
                                    <div class="col-12 mt-2">
                                        <button class="btn btn-primary w-100 waves-effect waves-light"
                                            type="submit" name="save">Login</button>
                                    </div>
                                </div>

                            </form>
                        </div>

                        <div class="m-2 text-center bg-light p-4 text-primary">
                            <a href="../index.php" class="btn btn-primary waves-effect waves-light">
                                Back to Home
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end col -->

            <div class="col-lg-9 p-0 vh-100 d-flex justify-content-center">
                <div class="accountbg d-flex align-items-center">
                    <div class="account-title text-center text-white">
                        <h4 class="mt-3 text-white">Welcome To <span class="text-warning">Voyage</span></h4>
                        <h1 class="text-white">Let's Get Started</h1>
                        <p class="mt-3 font-size-14">"Authorized personnel only. Please sign in."</p>
                        <div class="border w-25 mx-auto border-warning"></div>
                    </div>
                </div>
            </div>
            <!-- end col -->
        </div>
        <!-- End Log In page -->
    </div>

    <!-- JAVASCRIPT -->
    <script src="assets/libs/jquery/jquery.min.js"></script>
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="assets/libs/simplebar/simplebar.min.js"></script>
    <script src="assets/libs/node-waves/waves.min.js"></script>
    <script src="assets/js/app.js"></script>

    <!-- Disable back button after logout -->
    <script>
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function () {
            window.history.pushState(null, "", window.location.href);
        };
    </script>

</body>
</html>

<?php
if (isset($_POST['save'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    if (empty($username) || empty($password)) {
        $error_message = "Email and password are required.";
    } else {
        $qry = "SELECT * FROM `login` WHERE `EMAIL`='$username' AND `PASSWORD`='$password'";
        $run = mysqli_query($conn, $qry);

        if ($run && mysqli_num_rows($run) > 0) {
            $data = mysqli_fetch_assoc($run);

            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);

            $_SESSION['user_id']    = $data['id'];
            $_SESSION['user_email'] = $data['EMAIL'];
            $_SESSION['logged_in']  = true;

            header("Location: index.php");
            exit;
        } else {
            $error_message = "Invalid email or password. Please try again.";
        }
    }
}

ob_end_flush();
?>