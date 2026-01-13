<?php 
    include('../config/constants.php');

   // Include necessary files

    if(isset($_GET['id']) AND isset($_GET['image_name']))// Check if both id and image_name are set in the GET request
    {
        //echo "Get Value and Delete";

        $id = $_GET['id'];// Get id and image_name from GET parameters
        $image_name = $GET['image_name'];

    if($image_name != "")   // Check if image_name is not empty
    {
            $path = "../images/category/".$image_name; // Construct path to the image
            $remove = unlink($path);     // Attempt to remove the image file


        if($remove==false) // If removal fails, set error message and redirect
        {
            $_SESSION['remove'] = "<div class='error'>Failed to Remove Category Image.</div>";
            header('location:'.SITEURL.'admin/manage-category.php');
            die();
        }  
    
    }
    
        $sql = "DELETE FROM tbl_category WHERE id=$id";// SQL query to delete category with the specified ID


        $res = mysqli_query($conn, $sql); // Execute the query

        if($res==true)// Check if deletion was successful
        {
            $_SESSION['delete'] = "<div class='success'>Category Deleted Sucessfully.</div>"; // Set success message in session variable and redirect to manage-category page
            header('location:'.SITEURL.'admin/manage-category.php');
        }
        else
        {// If deletion fails, set error message in session variable and redirect to manage-category page
            $_SESSION['delete'] = "<div class='error'> Failed to Delete Category.</div>";
            header('location:'.SITEURL.'admin/manage-category.php');

        }
    }


    else
        // If id or image_name is not set, redirect to manage-category page 
    {
        header('location:'.SITEURL.'admin/manage-category.php');
    }
?>