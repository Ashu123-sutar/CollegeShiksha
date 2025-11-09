<?php
session_start();
if (isset($_SESSION['username'])) {
    unset($_SESSION['username']);
}
session_destroy();

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if (isset($_POST['login'])) {
    $username = test_input($_POST['Username']);
    $password = test_input($_POST['Password']);

    // ✅ Correct database connection
    $link = mysqli_connect("127.0.0.1", "root", "root", "usertable", 3307);

    if (!$link) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // ✅ Check credentials
    $query = "SELECT * FROM usertable WHERE BINARY Username='$username' AND BINARY Password='$password'";
    $results = mysqli_query($link, $query);

    if (!$results) {
        die("Query failed: " . mysqli_error($link));
    }

    if (mysqli_num_rows($results) > 0) {
        $_SESSION['username'] = $username;
        header("Location: home.php");
        exit;
    } else {
        $login_error = "Login failed: Invalid username or password.";
    }

    mysqli_close($link);
}

// ✅ SIGNUP handling
if (isset($_POST['signup'])) {
    $usernameSub = test_input($_POST['Username']);
    $password1 = test_input($_POST['Password']);
    $password2 = test_input($_POST['ConfirmPassword']);

    $link = mysqli_connect("127.0.0.1", "root", "root", "usertable", 3307);
    if (!$link) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    if ($password1 !== $password2) {
        $signup_error = "Passwords do not match!";
    } else {
        $check_user = "SELECT * FROM usertable WHERE Username='$usernameSub'";
        $result = mysqli_query($link, $check_user);

        if (mysqli_num_rows($result) > 0) {
            $signup_error = "Username already exists!";
        } else {
            $insert_query = "INSERT INTO usertable (Username, Password) VALUES ('$usernameSub', '$password1')";
            if (mysqli_query($link, $insert_query)) {
                $signup_success = "Registration successful! You can now log in.";
            } else {
                $signup_error = "Error during signup: " . mysqli_error($link);
            }
        }
    }
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>College Shiksha</title>
    <link rel="stylesheet" type="text/css" href="Login.css">
    <link rel="icon" href="jagran_logo1.jpg" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Quicksand&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<div>
    <div class="form" id="login">
        <div class="box">
            <h3>LOGIN</h3>
            <div class="social-container">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-google-plus"></i></a>
                <a href="#"><i class="fa fa-linkedin"></i></a>
            </div>

            <?php
            if (isset($login_error)) {
                echo "<p style='color:red;'>$login_error</p>";
            }
            if (isset($signup_success)) {
                echo "<p style='color:green;'>$signup_success</p>";
            }
            ?>

            <form action="login.php" method="POST">
                <input class="input" type="text" name="Username" placeholder="Username" required><br>
                <input class="input" type="password" name="Password" placeholder="Password" required><br>
                <input class="button" type="submit" name="login" value="LOGIN"><br>
                <a id="oksignup">Sign Up here</a> | <a href="#">Forgot Password?</a>
            </form>
        </div>
    </div>

    <div class="form reg" id="signup">
        <div class="box">
            <h3>SIGN UP</h3>
            <div class="social-container">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-google-plus"></i></a>
                <a href="#"><i class="fa fa-linkedin"></i></a>
            </div>

            <?php
            if (isset($signup_error)) {
                echo "<p style='color:red;'>$signup_error</p>";
            }
            ?>

            <form action="login.php" method="POST">
                <input class="input" type="text" name="Username" placeholder="Username" required><br>
                <input class="input" type="password" name="Password" placeholder="Password" required><br>
                <input class="input" type="password" name="ConfirmPassword" placeholder="Confirm Password" required><br>
                <input class="button" type="submit" name="signup" value="SIGN UP"><br>
                <a id="oklogin">Login Here</a>
            </form>
        </div>
    </div>
</div>

<script src="http://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="Login.js"></script>
</body>
</html>
