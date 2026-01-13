<?php include('partials/menu.php'); ?>

    <div class="main-content">
        <div class = "wrapper">
          <h1>Dashboard</h1>
            <br><br>
          <?php
                if(isset($_SESSION['login'])) // Display the login message and unset it from session
                {
                    echo $_SESSION['login'];
                    unset($_SESSION['login']);
                }
             
            ?>
            <br><br>   
          <div class="col-4 text-center ">

                <?php
                    $sql = "SELECT * FROM tbl_category";// SQL query to count the number of categories

                    $res = mysqli_query($conn, $sql);

                    $count = mysqli_num_rows($res);

                
                ?>

              <h1><?php echo $count; ?></h1> 
              <br />
              Categories
          </div>

          <div class="col-4 text-center ">
                
                <?php
                    $sql2 = "SELECT * FROM tbl_food";// SQL query to count the number of food items

                    $res2 = mysqli_query($conn, $sql2 );

                    $count2 = mysqli_num_rows($res2);

                
                ?>


              <h1><?php echo $count2; ?></h1> 
              <br />
             Foods
          </div>

          <div class="col-4 text-center ">
          <?php
                    $sql3 = "SELECT * FROM tbl_order";// SQL query to count the total number of orders

                    $res3 = mysqli_query($conn, $sql3 );

                    $count3 = mysqli_num_rows($res3);

                
                ?>

              <h1><?php echo $count3; ?></h1> 
              <br />
              Total Orders
          </div>

          <div class="col-4 text-center ">

          <?php
                    $sql4 = "SELECT  SUM(total) AS Total FROM  tbl_order  WHERE status='Delivered'"; // SQL query to calculate the total revenue generated from delivered orders
                    

                    $res4 = mysqli_query($conn, $sql4);

                    $row4 = mysqli_fetch_assoc($res4);

                    $total_revenue = $row4['Total'];
                
                ?>
            
              <h1>£<?php echo $total_revenue; ?></h1> 
              <br />
              Revenue Generated
          </div>

          <div class="clearfix"></div>

        </div>
    </div>

<?php include('partials/footer.php'); ?>