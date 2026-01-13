<?php include('partials/menu.php'); ?>


<div class="main-content">
    <div class= "wrapper">
        <h1>Update Admin</h1>

        <br><br>


        <?php
            $id=$_GET['id'];  

            $sql="SELECT * FROM tbl_admin WHERE id=$id";

            $res=mysqli_query($conn, $sql);


            if($res==true)
            {
                $count = mysqli_num_rows($res);

                if($count==1)
                {
                    //echo "Admin Available";
                    $row=mysqli_fetch_assoc($res);

                    $full_name= $row['full_name'];
                    $username= $row['username'];
                
                }
                else
                {
                    header('location:'.SITEURL.'admin/manage-admin.php');
                }
            }

        ?>


            <form action="" method="POST">
         
            <table class= "tbl-30">
                <tr>
                    <td> FULL Name: </td>
                    <td>
                        <input type="text" name="full_name" value="<?php echo $full_name; ?>"> <!-- Displaying current full name in input field -->
                    </td>

                </tr>

                <tr>

                    <td>Username: </td>
                    <td>
                        <input type="text" name="username" value="<?php echo $username; ?>">  <!-- Displaying current username in input field -->
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                      <input type="hidden" name="id"  value="<?php echo $id; ?>">    <!-- Hidden input field to pass admin ID -->
                      <input type="submit"  name="submit" value="Update Admin" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>
    </div>

</div>    


<?php 

    if(isset($_POST['submit']))
    {
        echo $id = $_POST['id'];// Getting values from form submission
        echo $full_name = $_POST['full_name'];
        echo $username = $_POST['username']; // SQL query to update admin details

        $sql = "UPDATE tbl_admin SET
        full_name = '$full_name',
        username = '$username'
        WHERE id= '$id'
        
        ";

        $res = mysqli_query($conn,  $sql);  // Executing query

        if($res==true)
        {

            $_SESSION['update'] = "<div class='success'>Admin Update Successfully.</div>";  // Checking if query executed successfully
            header('location:'.SITEURL.'admin/manage-admin.php'); // Admin updated successfully
        }
        else
        {
            $_SESSION['update'] = "<div class='error'>Failed to Delete Admin .</div>";  // Failed to update admin
            header('location:'.SITEURL.'admin/manage-admin.php');    
        }
        
    }

?> 

<?php include('partials/footer.php'); ?>

