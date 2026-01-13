<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Change Password</h1>
        <br><br>

        <?php 
            // Check if ID is set in the URL
            if(isset($_GET['id']))
            {
                $id=$_GET['id'];
            }
        ?>

        <form action="" method="POST">
            <table class="tbl-30">
                <tr>
                    <td>Current Password:</td>
                    <td><input type="password" name="current_password" placeholder="Current Password"></td>
                </tr>
                <tr>
                    <td>New Password:</td>
                    <td><input type="password" name="new_password" placeholder="New Password"></td>
                </tr>
                <tr>
                    <td>Confirm Password:</td>
                    <td><input type="password" name="confirm_password" placeholder="Confirm Password"></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="Change Password" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</div>

<?php 
    if(isset($_POST['submit']))
    {
        // Get form data
        $id=$_POST['id'];
        $current_password = md5($_POST['current_password']);
        $new_password = md5($_POST['new_password']);
        $confirm_password = md5($_POST['confirm_password']);

        // Check if the current password matches the one in the database
        $sql = "SELECT * FROM tbl_admin WHERE id=$id AND password='$current_password'";
        $res = mysqli_query($conn, $sql);

        if($res==true)
        {
            $count=mysqli_num_rows($res);
                
            if($count==1)
            {
                // Check if the new password matches the confirm password
                if($new_password==$confirm_password)
                {
                    // Update password in the database
                    $sql2 = "UPDATE tbl_admin SET 
                                password='$new_password'
                                WHERE id=$id";

                    $res2 = mysqli_query($conn, $sql2);

                    if($res2==true ) 
                    {
                        // Redirect with success message if password is changed successfully
                        $_SESSION['change-pwd'] = "<div class='success'>Password changed successfully.</div>";
                        header('location:'.SITEURL.'admin/manage-admin.php');
                    }
                    else
                    {
                        // Redirect with error message if password change fails
                        $_SESSION['change-pwd'] = "<div class='error'>Failed to change password.</div>";
                        header('location:'.SITEURL.'admin/manage-admin.php');
                    }

                }
                else 
                {
                    // Redirect with error message if new password and confirm password do not match
                    $_SESSION['pwd-not-match'] = "<div class='error'>New password and confirm password do not match.</div>";
                    header('location:'.SITEURL.'admin/manage-admin.php');
                }

            }
            else 
            {
                // Redirect with error message if user is not found
                $_SESSION['user-not-found'] = "<div class='error'>User not found.</div>";
                header('location:'.SITEURL.'admin/manage-admin.php');
            }
        }
    }
?>

<?php include('partials/footer.php'); ?>
