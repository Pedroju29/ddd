<?php include('partials/menu.php'); ?>

<div class="main-content">
  <div class="wrapper">
    <h1>Add Category</h1>

    <br><br>

    <?php 
#echo statement that is used to show the output
        if(isset($_SESSION['add']))
        {
            echo $_SESSION['add'];
            unset($_SESSION['add']);// Unset the session variable after displaying
        }

        if(isset($_SESSION['upload']))
        {
            echo $_SESSION['upload'];
            unset($_SESSION['upload']);// Unset the session variable after displaying
        }
    
    
    ?>

    <br><br>

    <form action="" method="POST" enctype="multipart/form-data">

        <table class="tbl-30">
                <tr>
                    <!-- Input field for category title -->
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" placeholder ="Category Title" >
                    </td>
                </tr>

                <tr>
                     <!-- File input for selecting an image -->
                    <td>Select Image: </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr>
                    <!-- Radio buttons for selecting whether the category is featured or not -->
                    <td>Featured: </td>
                    <td>
                        <input type="radio" name="featured" value="Yes"> Yes
                        <input type="radio" name="featured" value="No"> No
                    </td>
                </tr>

                <tr>
                    <td>Active: </td><!-- Radio buttons for selecting whether the category is active or not -->
                    <td>
                        <input type="radio" name="active" value="Yes"> Yes
                        <input type="radio" name="active" value="No"> No
                    </td>
                </tr>
                
                <tr>
                     <td colspan="2"><!-- Submit button to add the category -->
                        <input type="submit" name="submit" value="Add Category" class="btn-secondary">
                     </td>
                </tr>

        </table>
    </form>

    <?php 

        if(isset($_POST['submit']))
        {
             // Retrieving and sanitizing category title

            $title = $_POST['title'];
                // Handling whether the category is featured or not
            if(isset($_POST['featured']))
            {
                $featured = $_POST['featured'];// Default value if not selected
            }
            else
            {
                $featured = "No";
            }
 // Handling whether the category is active or not
            if(isset($_POST['active']))
            {
                $active = $_POST['active'];
            }
            else
            {
                $active = "No";// Default value if not selected
            }

                //print_r($_FILES['image']);

                //die();
            if(isset($_FILES['image']['name']))
            {
                    
                
            
            // Uploading image if provided
                $image_name = $_FILES['image']['name'];

                if($image_name != "")
                {
                    // Generating unique image name
                    $ext = end(explode('.', $image_name));

                    $image_name = "Food_Category_".rand(000, 999).'.'.$ext;

                    // Setting source and destination paths for image upload
                    $source_path = $_FILES['image']['tmp_name'];

                    $destination_path = "../images/category/".$image_name;
                    // Moving uploaded image to destination folder
                    $upload = move_uploaded_file($source_path, $destination_path);
                    // Handling upload failure
                    if($upload==false)
                    {
                        $_SESSION['upload'] = "<div class='error'>Failed to Upload Image. </div>";
                        header('location:'.SITEURL.'admin/add-category.php');

                        die();

                    }  
                }
            
            } 
            else
            {
                $image_name="";// No image provided

            }
            // Inserting category data into the database
            $sql = "INSERT INTO tbl_category SET 
                title='$title',
                image_name='$image_name',
                featured='$featured',
                active='$active'
            ";
            $res = mysqli_query($conn, $sql);
              // Redirecting after insertion
            if($res==true)
            {
                $_SESSION['add'] = "<div class='success'>Category Added Successfully. </div>";
                header('location:'.SITEURL.'admin/manage-category.php');
            }
            else
            {
                $_SESSION['add'] = "<div class='success'> Failed to Add Category . </div>";
                header('location:'.SITEURL.'admin/add-category.php');

            }
        }
    ?>

  </div>
</div>

<?php include('partials/footer.php'); ?>