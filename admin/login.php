<?php include('../config/constants.php'); ?>

<html>
    <head>

        <title>login - Food Order System</title>
        <link rel="stylesheet" href="../css/admin.css">

    </head>

    <body>
        <div class="login">  <!-- Display the login heading -->
            <h1 class="text-center">login</h1>
            <br><br>

            <?php
                if(isset($_SESSION['login']))     // Check if there is any login message stored in session and display it
                {
                    echo $_SESSION['login'];   // Unset the login message from the session to prevent displaying it again
                    unset($_SESSION['login']);
                }

                if(isset($_SESSION['no-login-message'])) // Check if there is any no-login-message stored in session and display it

                {
                    echo $_SESSION['no-login-message'];     // Unset the no-login-message from the session to prevent displaying it again
                    unset($_SESSION['no-login-message']);
                }

            ?>
            <br><br>

            <form action="" method="POST" class="text-center"><!-- Login form -->
            Username: <br>

            <input type="text "name="username"placeholder = "Enter Username"><br><br><!-- Input field for entering username -->

            Password: <br>
            <input type="password" name="password" placeholder="Enter Password"><br><br>  <!-- Input field for entering password -->

            <input type="submit" name="submit" value="Login" class="btn-primary">            <!-- Submit button to submit the login form -->
            <br><br>     
            </form>
       
            <!-- Display the creator information -->
            <p class="text-center">Created By - <a href="www.PedroSantos.com">Pedro Santos</a></p>


        </div>



    </body>
</html>

<?php    // Check if the login form is submitted
if(isset($_POST['submit']))
{
    $username = $_POST['username'];// Retrieve the username and password from the form
    $password = md5($_POST['password']);// Encrypt the password using md5 hashing
    $sql = "SELECT * FROM tbl_admin WHERE username='$username' AND  password='$password'";  // SQL query to check if the provided username and password match an entry in the tbl_admin table

    $res = mysqli_query($conn, $sql);        // Execute the SQL query

    $count = mysqli_num_rows($res);    // Count the number of rows returned by the query

    if($count==1)// If a matching record is found, set a success message in the session and redirect to the admin dashboard
    {
        $_SESSION['login'] = "<div class='success'>login successful.</div>";
        $_SESSION['user'] = $username;// Store the username in the session for further use

        header('location:'.SITEURL.'admin/' );// Redirect to the admin dashboard
    }
    else // If no matching record is found, set an error message in the session and redirect back to the login page
    {
        $_SESSION['login'] = "<div class='error text-center' >Username or Password did not match .</div>";
        header('location:'.SITEURL.'admin/login.php');// Redirect back to the login page
    }

}

?>