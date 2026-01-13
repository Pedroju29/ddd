<?php  


    include('../config/constants.php');     // Get the ID of the admin to be deleted from the URL parameter
        
     $id = $_GET['id'];// SQL query to delete admin with the specified ID
               
     $sql = "DELETE FROM tbl_admin WHERE id=$id";

     $res = mysqli_query($conn, $sql);// Execute the query// Check if deletion was successful



    if($res==true)
    {
        // Set success message in session variable and redirect to manage-admin page

        $_SESSION['delete'] = "<div class='success'>Admin Deleted Successfully.</div>";

        header('location:'.SITEURL.'admin/manage-admin.php');// If deletion fails, set error message in session variable and redirect to manage-admin page
        
    }
    else 
    { 
        //echo "Failed to Delete Ad";
        $_SESSION['delete'] = "<div class='error'>Failed to Delete Admin.Try Again later.</div>";
        header('location:'.SITEURL.'admin/manage-admin.php');
    }

?>