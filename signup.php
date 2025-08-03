<?php

include 'config.php';

$showalert=false;
$showsuc='';
$showerr='';
$showsuccess=false;

if (isset($_POST['submit']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'];
    $cpassowrd = $_POST['cpassword'];
    $username = $_POST['username'];
    $email = $_POST['email'];

    // Validate if the fields are set and not empty
    if (!empty($username) && !empty($email) && !empty($password) && !empty($cpassowrd)) {
        // Check if passwords match
        if ($cpassowrd == $password) {
            // Check if username already exists
            $sql = "SELECT * FROM `user` WHERE username='$username'";
            $res = mysqli_query($con, $sql);

            if (mysqli_num_rows($res) == 0) {
                // Username doesn't exist, proceed to check email
                $sql = "SELECT * FROM `user` WHERE email='$email'";
                $res = mysqli_query($con, $sql);

                if (mysqli_num_rows($res) == 0) {
                    // Email also doesn't exist, proceed with user registration
                    function user_id() {
                        return mt_rand(1, 999999999);
                    }
                    
                    $user_id = user_id();
                    $sql = "INSERT INTO `user` (`user_id`, `username`, `email`, `password`, `time`) VALUES ('$user_id', '$username', '$email', '$password', current_timestamp())";
                    $res = mysqli_query($con, $sql);

                    if ($res) {
                        // Registration successful
                        $showsuccess = true;
                        $showsuc = 'Account has been created';
                        header('Location: login.php');
                        exit();
                    } else {
                        // Error inserting user
                        $showalert = true;
                        $showerr = "Error creating account";
                    }
                } else {
                    // Email already exists
                    $showalert = true;
                    $showerr = "Email already exists";
                }
            } else {
                // Username already exists
                $showalert = true;
                $showerr = "Username already exists";
            }
        } else {
            // Passwords don't match
            $showalert = true;
            $showerr = "Please enter the same password";
        }
    } else {
        // Fields are not filled
        $showalert = true;
        $showerr = "Please fill in all fields";
    }
} else {
    // Form not submitted
    $showalert = true;
    $showerr = "Please click on the submit button";
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Signup</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Link</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Dropdown
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true">Disabled</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <?php

if($showalert){
  echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
  <strong>Danger!</strong> ".$showerr."
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div>";
}

if($showsuccess){
  echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
  <strong>Danger!</strong> ".$showsuc."
  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
</div>";
}

?>


    <div class="container my-4">
        <form action="signup.php" method="post">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Username</label>
                <input type="text" name="username" class="form-control" id="exampleInputEmail1"
                    aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" id="exampleInputEmail1"
                    aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="exampleInputPassword1">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">confirm Password</label>
                <input type="password" name="cpassword" class="form-control" id="exampleInputPassword1">
            </div>
            <button type="submit" class="btn btn-primary" name="submit">Submit</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
</body>

</html>