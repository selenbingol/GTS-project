<?php

// Tarayıcıya doğru içerik türü gönderildiğinden emin olun
header("Content-Type: text/html; charset=UTF-8");

include("config.php");

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Variable to store error message
$error = '';
$success = '';

// When the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $author_name = $_POST['author_name'];
    $author_surname = $_POST['author_surname'];
    $author_password = $_POST['author_password'];

    // Check database connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Insert user details using prepared statement
    $stmt = $conn->prepare("INSERT INTO authors (author_name, author_surname, author_password) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("sss", $author_name, $author_surname, $author_password); // No password hashing here
        if ($stmt->execute()) {
            $success = "Sign up successful! You can now <a href='login.php'>log in</a>.";
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Database query failed: " . $conn->error;
    }
}
?>

<?php include('header.php'); ?>

<body>
<div id="wrapper">
    <div id="content">
        <div id="content-header">
            <h1>Sign Up</h1>
        </div> <!-- #content-header -->

        <div id="content-container">
            <div class="row">
                <div class="col-md-6 col-md-offset-3">
                    <?php if (!empty($error)) { ?>
                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>
                    <?php } ?>
                    <?php if (!empty($success)) { ?>
                        <div class="alert alert-success">
                            <?php echo $success; ?>
                        </div>
                    <?php } ?>

                    <form method="POST" action="sign_in.php">
                        <div class="form-group">
                            <label for="author_name">Author Name</label>
                            <input type="text" class="form-control" id="author_name" name="author_name" required>
                        </div>
                        <div class="form-group">
                            <label for="author_surname">Author Surname</label>
                            <input type="text" class="form-control" id="author_surname" name="author_surname" required>
                        </div>
                        <div class="form-group">
                            <label for="author_password">Password</label>
                            <input type="password" class="form-control" id="author_password" name="author_password" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Sign Up</button>
                    </form>
                </div> <!-- /.col -->
            </div> <!-- /.row -->
        </div> <!-- /#content-container -->
    </div> <!-- #content -->
</div> <!-- #wrapper -->

</body>
</html>
