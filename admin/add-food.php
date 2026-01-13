<?php include('partials/menu.php');  ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Food</h1>

        <br><br>

        <?php // Check if there is any message stored in session for upload
            if(isset($_SESSION['upload']))
            {
                echo $_SESSION['upload']; // Display the upload message and unset it from session
                unset ($_SESSION['upload']);
            }

        
        ?>
        <!-- Form for adding food -->
        <form action="#" method="POST" enctype="multipart/form-data">

            <table class="tbl-30">


                <tr><!-- Input field for food title -->
                    <td>Title:</td>
                    <td>
                        <input type="text" name="title" placeholder= "Title of the food" >
                    </td>
                </tr>

                <tr> <!-- Textarea for food description -->
                    <td>Description: </td>
                    <td>
                        <textarea name="description"  cols="30" rows="5" placeholder="Description of the Food."></textarea>
                    </td>
                </tr>

                <tr><!-- Input field for food price -->
                    <td>Price: </td>
                    <td>
                       <input type="number" name="price">
                    </td>
                </tr>

                <tr><!-- Input field for selecting food image -->
                    <td>Select Image:</td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr><!-- Dropdown menu for selecting food category -->
                    <td>Category: </td>
                    <td>
                    <select name="category">

                    <?php  // Fetching active categories from the database
                        $sql = "SELECT * FROM tbl_category WHERE active='Yes'";

                        $res = mysqli_query($conn, $sql);

                        $count = mysqli_num_rows($res);

                        if($count>0)// Iterating through each category and displaying as an option in the select menu
                        {
                            while($row=mysqli_fetch_assoc($res))
                            {
                                $id = $row['id'];
                                $title = $row['title'];


                                ?>


                                <option value="<?php echo $id; ?>"><?php echo $title; ?></option>
                                
                                <?php

                            }
                        }
                        else
                        { // If no categories found, display a default option
                            ?> 
                            <option value="1">No Category Found</option>
                            <?php
                        }

                    ?>

                       
                       </select>
                    </td>
                </tr>
                <tr><!-- Radio buttons for selecting if the food is featured -->
                    <td>Featured: </td>
                    <td>
                        <input type="radio" name="featured"  value="Yes"> Yes
                        <input type="radio" name="featured"  value="No" > No
                    </td>
                </tr>

                <tr> <!-- Radio buttons for selecting if the food is active -->
                    <td>Active: </td>
                    <td>
                        
                    <input type="radio" name="active"  value="Yes"> Yes
                    <input type="radio" name="active"  value="No" > No
                    </td>
                </tr>

                <tr>
                    <td colspan="2"> <!-- Radio buttons for selecting if the food is active -->
                        <input type="submit" name="submit"  value="Add Food" class="btn-secondary">
                    </td>
                    
                </tr>

            </table>

        </form>

           <?php
            if(isset($_POST['submit']))// Process the form submission
            {
                 // Get values from the form fields

                $title = $_POST['title'];
                $description = $_POST['description'];
                $price = $_POST['price'];
                $category = $_POST['category'];

                if(isset($_POST['featured'])) // Check if featured option is set, if not set it to "No"
                {
                    $featured = $_POST['featured'];
                }
                else
                {
                    $featured = "No";

                }

                if(isset($_POST['active'])) // Check if active option is set, if not set it to "No"
                {
                    $active = $_POST['active'];

                }
                else
                {
                    $active = "No";       // Check if image is uploaded
                }
                if(isset($_FILES['image']['name']))
                {
                    $image_name = $_FILES['image']['name'];


                    if ($image_name!="") // Generate a unique name for the image
                    {
                        $ext = end(explode('.', $image_name));

                        $image_name = "Food-Name-".rand(0000,9999).".".$ext;

                        $src = $_FILES['image']['tmp_name'];

                        $dst = "../images/food/".$image_name;

                        $upload = move_uploaded_file($src, $dst); // Move uploaded image to the destination folder

                        if($upload==false) // If image upload fails, set an error message and redirect
                        {
                            $_SESSION['upload'] = "<div class='error'>Failed to Upload Image.</div>";
                            header('location:'.SITEURL.'admin/add-food.php');
                           die();

                            
                        }


                    }

                }
                else
                {
                    $image_name = "";
                }
                // Insert food data into the database
                $sql2 =" INSERT INTO tbl_food SET
                    title = '$title',
                    description = '$description',
                    price = $price, 
                    image_name = '$image_name',
                    category_id = $category,
                    featured = '$featured',
                    active = '$active'
                    ";

                $res2 = mysqli_query($conn, $sql2);// Check if insertion was successful and set appropriate session message


                if($res2 == true)
                {
                    $_SESSION['add'] = "<div class='success'>Food Added Successfully.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                }
                else
                {
                    $_SESSION['add'] = "<div class='error'> Failed to add Food..</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                }
            }

           ?>

    </div>
</div>

<?php include('partials/footer.php');?>  