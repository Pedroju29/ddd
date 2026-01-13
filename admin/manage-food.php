<?php include('partials/menu.php');?>

<div class="main-content">
    <div class="wrapper" >
        <h1>Manage food</h1>

        <br />

            <a href="<?php echo SITEURL; ?>admin/add-food.php" class="btn-primary">Add Food</a>  <!-- Link to add food -->
            <br /><br /><br />

            <?php
                if(isset($_SESSION['add']))  // Display success message if 'add' session is set
                {
                    echo $_SESSION['add'];
                    unset($_SESSION['add']);

                }

                if(isset($_SESSION['delete']))  // Display delete message if 'delete' session is set
                {
                    echo $_SESSION['delete'];
                    unset($_SESSION['delete']);

                }

                if(isset($_SESSION['upload']))// Display upload message if 'upload' session is set
                {
                    echo $_SESSION['upload'];
                    unset($_SESSION['upload']);

                }
                if(isset($_SESSION['unauthorize']))  // Display unauthorized access message if 'unauthorize' session is set
                {
                    echo $_SESSION['unauthorize'];
                    unset($_SESSION['unauthorize']);

                }

                if(isset($_SESSION['update']))// Display update message if 'update' session is set
                {
                    echo $_SESSION['update'];
                    unset($_SESSION['update']);

                }



            ?>
            <table class="tbl-full">   <!-- Table to display food data -->
                <tr>
                    <th>S.N.</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Featured</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>

                <?php
                    $sql = "SELECT * FROM tbl_food";


                    $res = mysqli_query($conn, $sql);

                    $count = mysqli_num_rows($res);

                    $sn=1;

                    if($count>0)
                    {
                        while($row=mysqli_fetch_assoc($res))  // Loop through each row and display food data
                        {
                            $id = $row['id'];
                            $title = $row['title'];
                            $price = $row['price'];
                            $image_name = $row['image_name'];
                            $featured = $row['featured'];
                            $active = $row['active'];
                            ?>

                            <tr>
                                <td><?php echo $sn++; ?>.</td>
                                <td><?php echo $title; ?></td>
                                <td>$<?php echo $price; ?></td>
                                <td>
                                    <?php 

                                        if($image_name=="")  // Check if image is available
                                        {
                                            echo"<div class=error>Image not Added</div>";
                                        }
                                        else
                                        {
                                            ?>
                                            <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>"width ="100px">     <!-- Display image -->
                                            <?php
                                        }
                                    ?>
                                </td>
                                <td><?php echo $featured; ?></td><!-- Link to update food -->
                                <td><?php echo $active; ?></td>  <!-- Link to delete food -->
                                <td>
                                    <a href="<?php echo SITEURL; ?>admin/update-food.php?id=<?php echo $id; ?>" class="btn-secondary">Update Food</a>
                                    <a href="<?php echo SITEURL; ?>admin/delete-food.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>" class="btn-danger">Delete Food</a>
                       
                                </td>
                            </tr>

                            <?php
                        }

                    }
                    else
                    {
                        echo "<tr> <td colspan='7' class='error >Food not Added Yet. </td> </tr>"; // Display a message if no food data found
                    }

                ?>

            </table>
    </div>
</div>

<?php include('partials/footer.php');?>