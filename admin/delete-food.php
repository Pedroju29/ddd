<?php
include('../config/constants.php');

// Check if id and image_name are set in the GET request

if(isset($_GET['id'])  && isset($_GET['image_name']))
{
      // Retrieve id and image_name from GET parameters

    $id = $_GET['id'];
    $image_name = $_GET['image_name'];

    if($image_name != "")
    // Check if image_name is not empty
    {

        $path = "../images/food/".$image_name;  // Construct path to the food image


        $remove = unlink($path);   // Attempt to remove the image file

        if($remove==false)   // If removal fails, set error message and redirect
        {

            $_SESSION['upload'] = "<div class='error'>Failed to Remove Image File.</div> ";
            header('location:'.SITEURL.'admin/manage-food.php');
            die();
        }
    }

    $sql = "DELETE FROM tbl_food WHERE id=$id"; // SQL query to delete food with the specified ID

    $res = mysqli_query($conn, $sql);

    if($res==true)  // Check if deletion was successful
    {

        $_SESSION['delete'] = "<div class='success'>Food Deleted Successfully.</div> ";
        header('location:'.SITEURL.'admin/manage-food.php');
    }
    else
    {

        $_SESSION['delete'] = "<div class='error'>Failed to Deleted Food.</div> ";
        header('location:'.SITEURL.'admin/manage-food.php');
    }



}
else
{// If id or image_name is not set, redirect with unauthorized access message
    $_SESSION['unauthorize'] = "<div class='error'>Unauthorized Access.</div> ";
    header('location:'.SITEURL.'admin/manage-food.php');
}

?>