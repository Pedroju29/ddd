<?php include('partials/menu.php');?>

<div class="main-content">
    <div class="wrapper">
        <h1>Manage category</h1>

        <br />

        <?php 

            if(isset($_SESSION['add']))// Display success message if 'add' session is set
            {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }

            if(isset($_SESSION['remove']))   // Display remove message if 'remove' session is set
            {
                echo $_SESSION['remove'];
                unset ($_SESSION['remove']);
            }

            if(isset($_SESSION['delete']))    // Display delete message if 'delete' session is set
            {
                echo $_SESSION['delete'];
                unset($_SESSION['delete']);
            }

            if(isset($_SESSION['no-category-found']))   // Display message if no category found
            {
                echo $_SESSION['no-category-found'];
                unset($_SESSION['no-category-found']);
            }
            
            if(isset($_SESSION['update']))           // Display update message if 'update' session is set
            {
                echo $_SESSION['update'];
                unset($_SESSION['update']);
            }

            if(isset($_SESSION['upload']))   // Display upload message if 'upload' session is set
            {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
            
            if(isset($_SESSION['failed-remove'])) // Display failed remove message if 'failed-remove' session is set
            {
                echo $_SESSION['failed-remove'];
                unset($_SESSION['failed-remove']);
            }

        ?>
        <br><br>

            <a href="<?php echo SITEURL; ?>admin/add-category.php" class="btn-primary">Add Category</a>   <!-- Link to add category -->
            <br /><br /><br />


            <table class="tbl-full"><!-- Table to display category data -->
                <tr>
                <th>S.N.</th>
                <th>Title</th>
                <th>image</th>
                <th>Featured</th>
                <th>Active</th>
                <th>Actions</th>
                    
                </tr>

                <?php
                    $sql = "SELECT * FROM tbl_category";// SQL query to fetch category data

                    $res = mysqli_query($conn,$sql);

                    $count = mysqli_num_rows($res);


                    $sn=1; 

                    if($count>0)
                    {
                        while($row=mysqli_fetch_assoc($res))     // Loop through each row and display category data
                        {
                            $id = $row['id'];
                            $title = $row['title'];
                            $image_name = $row['image_name'];
                            $featured = $row['featured'];
                            $active = $row['active'];

                            ?>
                                <tr>
                                    <td><?php echo $sn++; ?>. </td>
                                    <td><?php echo $title; ?></td>

                                        <td>
                                            <?php 
                                                if($image_name!="")    // Check if image is available
                                                {
                                                    ?>
                                                    <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" width="100px" >  <!-- Display image -->

                                                    <?php 
                                                }
                                                else
                                                {
                                                    echo"<div class='error'>Image not Added.</div>"; // Display error message if image is not available
                                                }
                                            ?>
                                </td>

                                        <td><?php echo $featured; ?></td><!-- Link to update category -->  <!-- Link to delete category -->
                                        <td><?php echo $active; ?></td>
                                        <td>
                                        <a href="<?php echo SITEURL; ?>admin/update-category.php?id=<?php echo $id; ?>" class= "btn-secondary">Update Category</a>
                                        <a href="<?php echo SITEURL; ?>admin/delete-category.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>" class="btn-danger">Delete Category</a>
                                        
                                        </td>
                                </tr>


                            <?php

                        }

                    }
                    else// Display a message if no category data found
                    {
                        ?>
                        <tr>
                            <td colspan="6"><div class="error">No Category Added.</div></td>

                        </tr>

                        <?php
                    }

                    
                ?>

                


            </table>
    </div>
</div>

<?php include('partials/footer.php');?>