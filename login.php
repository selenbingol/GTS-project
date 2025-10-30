<?php
session_start(); // Oturumu başlat

include("config.php");

// When the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Fetch user details from the database
    $sql = "SELECT * FROM authors WHERE author_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username); // 's' => string
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the result is not empty and access the first element
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['author_password'])) { // Assuming passwords are hashed
            // User is authenticated, store session data
            $_SESSION['author_id'] = $user['author_id'];
            $_SESSION['author_name'] = $user['author_name'];
            $_SESSION['author_logged_in'] = true;

            // Redirect to category_detail.php
            header("Location: index.html");
            exit;
        } else {
            // Invalid password
            $error = 'Invalid username or password';
        }
    } else {
        // Invalid username or password
        $error = 'Invalid username or password';
    }
}
?>

<?php include('index.html'); ?>

<body>
<div id="wrapper">
    <div id="content">
        <div id="content-header">
            <h1>Login</h1>
        </div> <!-- #content-header -->

        <div id="content-container">
            <div class="row">
                <div class="col-md-6 col-md-offset-3">
                    <?php if (!empty($error)) { ?>
                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>
                    <?php } ?>

                    <form method="POST" action="login.php">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Login</button>
                    </form>
                </div> <!-- /.col -->
            </div> <!-- /.row -->
        </div> <!-- /#content-container -->
    </div> <!-- #content -->
</div> <!-- #wrapper -->

<?php include('footer.php'); ?>

</body>
</html>
