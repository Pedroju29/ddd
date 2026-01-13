<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Category</h1>

        <br><br>

        <?php 
            // Check if category ID is set in the URL
            if(isset($_GET['id']))
            {
                $id = $_GET['id'];

                // SQL query to fetch category details based on ID
                $sql = "SELECT * FROM tbl_category WHERE id = $id";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);

                if($count == 1)
                {
                    // Category found, fetching details
                    $row = mysqli_fetch_assoc($res);
                    $title = $row['title'];
                    $current_image = $row['image_name'];
                    $featured = $row['featured'];
                    $active = $row['active'];
                }
                else
                {
                    // Category not found, redirect to manage-category page
                    $_SESSION['no-category-found'] = "<div class='error'>Category not found.</div>";
                    header('location:'.SITEURL.'admin/manage-category.php');
                    exit(); // Terminate script
                }
            }
            else
            {
                // Redirect to manage-category page if ID is not set in URL
                header('location:'.SITEURL.'admin/manage-category.php');
                exit(); // Terminate script
            }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">
                <tr>
                    <td>Title:</td>
                    <td>
                        <!-- Input field for category title -->
                        <input type="text" name="title" value="<?php echo $title; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Current Image:</td>
                    <td>
                        <!-- Display current category image -->
                        <?php  
                            if($current_image != "")
                            {
                                echo "<img src='".SITEURL."images/category/$current_image' width='150px'>";
                            }
                            else
                            {
                                echo "<div class='error'>Image not added.</div>";
                            }
                        ?>
                    </td>
                </tr>

                <tr>
                    <td>New Image:</td>
                    <td>
                        <!-- Input field for new category image -->
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr>
                    <td>Featured:</td>
                    <td>
                        <!-- Radio buttons for featured status -->
                        <input type="radio" name="featured" value="Yes" <?php if($featured=="Yes"){echo "checked";} ?>> Yes
                        <input type="radio" name="featured" value="No" <?php if($featured=="No"){echo "checked";} ?>> No
                    </td>
                </tr>

                <tr>
                    <td>Active:</td>
                    <td>
                        <!-- Radio buttons for active status -->
                        <input type="radio" name="active" value="Yes" <?php if($active=="Yes"){echo "checked";} ?>> Yes
                        <input type="radio" name="active" value="No" <?php if($active=="No"){echo "checked";} ?>> No
                    </td>
                </tr>
            
                <tr>
                    <td>
                        <!-- Hidden fields to pass category ID and current image name -->
                        <input type="hidden" name="current_image" value="<?php echo $current_image; ?>"> 
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <!-- Submit button to update category -->
                        <input type="submit" name="submit" value="Update Category" class="btn-secondary">
                    </td>   
                </tr>
            </table>
        </form>

        <?php 
            // Check if form is submitted
            if(isset($_POST['submit']))
            {
                // Get form data
                $id = $_POST['id'];
                $title = $_POST['title'];
                $current_image = $_POST['current_image'];
                $featured = $_POST['featured'];
                $active = $_POST['active'];

                // Check if new image is selected
                if(isset($_FILES['image']['name']))
                {
                    // Get new image name
                    $image_name = $_FILES['image']['name'];

                    // Check if image is selected
                    if($image_name != "")
                    {
                        // Rename image with a unique name
                        $ext = end(explode('.', $image_name));
                        $image_name = "Food_Category_" . rand(000, 999) . '.' . $ext;

                        // Upload new image
                        $source_path = $_FILES['image']['tmp_name'];
                        $destination_path = "../images/category/" . $image_name;
                        $upload = move_uploaded_file($source_path, $destination_path);

                        // Check if image upload is successful
                        if($upload == false)
                        {
                            // Redirect with error message if upload fails
                            $_SESSION['upload'] = "<div class='error'>Failed to upload image.</div>";
                            header('location:'.SITEURL.'admin/manage-category.php');
                            exit(); // Terminate script
                        }

                        // Delete current image if new image is uploaded
                        if($current_image != "")
                        {
                            $remove_path = "../images/category/" . $current_image;
                            $remove = unlink($remove_path);
    
                            if($remove == false)
                            {
                                $_SESSION['failed-remove'] = "<div class='error'>Failed to remove current image.</div>";
                                header('location:'.SITEURL.'admin/manage-category.php');
                                exit(); // Terminate script
                            }
                        }
                    }
                    else
                    {
                        // If no new image selected, set current image as image name
                        $image_name = $current_image;
                    }
                }
                else
                {
                    // If no image selected, set current image as image name
                    $image_name = $current_image;
                }

                // SQL query to update category details
                $sql2 = "UPDATE tbl_category SET
                            title = '$title',
                            image_name = '$image_name',
                            featured = '$featured',
                            active = '$active'
                            WHERE id = $id";
                
                // Execute SQL query
                $res2 = mysqli_query($conn, $sql2);

                // Check if query is executed successfully
                if($res2 == true)
                {
                    // Redirect with success message if update is successful
                    $_SESSION['update'] = "<div class='success'>Category updated successfully.</div>";
                    header('location:'.SITEURL.'admin/manage-category.php');
                }
                else
                {
                    // Redirect with error message if update fails
                    $_SESSION['update'] = "<div class='error'>Failed to update category.</div>";
                    header('location:'.SITEURL.'admin/manage-category.php');
                }
            }
        ?>
    </div>
</div>

<?php include('partials/footer.php'); ?>
