<?php include('partials-front/menu.php');?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">
            
            <form action="<?php echo SITEURL; ?>food-search.php" method="POST">
                <input type="search" name="search" placeholder="Search for Food.." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary">
            </form>

        </div>
    </section>


    <style>
        /* Style for the audio player */
        audio {
            width: 300px; /* Adjust the width as needed */
            margin right:30px ; 
            
            display: block;
        }

        /* Style for the controls */
        audio::-webkit-media-controls-panel {
            background-color: #333; /* Background color */
            color: white; /* Text color */
            border-radius: 10px; /* Rounded corners */
            padding: 10px; /* Add padding */
        }

        /* Style for the play/pause button */
        audio::-webkit-media-controls-play-button {
            background-color: #f44336; /* Play button color */
            border-radius: 50%; /* Make it round */
            width: 40px; /* Set width */
            height: 40px; /* Set height */
        }

        /* Style for the volume control */
        audio::-webkit-media-controls-volume-slider {
            background-color: #ddd; /* Volume slider background color */
        }

        /* Style for the time display */
        audio::-webkit-media-controls-current-time-display,
        audio::-webkit-media-controls-time-remaining-display {
            color: #fff; /* Text color */
            
        }
 

    </style>
    
</head>
<body>

<audio id="audioPlayer" controls autoplay loop>
    <source src="Caramellow-yt1s-dot-lol-102174.mp3" type="audio/mpeg">
    <source src="Coastal-Town-yt1s-dot-lol-102181.mp3" type="audio/mpeg">
    <source src="Late-Night-Latte-yt1s-dot-lol-102180.mp3" type="audio/mpeg">
    <!-- Add more <source> elements for additional audio files if needed -->
    Your browser does not support the audio element.
</audio>

<button onclick="previousSong()">Previous</button>
<button onclick="nextSong()">Next</button>
<div class="home">
<p>Welcome to The Lofi Cafe the project aspires to create an extraordinary and inclusive space that effortlessly fuses a passion for music, coffee, and delicious cuisine with the varied interests of the customers, spanning gaming, studying, anime, and cosplay.</p>
</div>

<script>
    var audioPlayer = document.getElementById('audioPlayer');
    var sources = [
        "Caramellow-yt1s-dot-lol-102174.mp3",
        "Coastal-Town-yt1s-dot-lol-102181.mp3",
        "Late-Night-Latte-yt1s-dot-lol-102180.mp3",
        // Add more audio file paths as needed
    ];
    var currentSourceIndex = 0;

    function playSource(index) {
        audioPlayer.src = sources[index];
        audioPlayer.play();
        currentSourceIndex = index;
    }

    function previousSong() {
        if (currentSourceIndex > 0) {
            playSource(currentSourceIndex - 1);
        } else {
            playSource(sources.length - 1); // Loop to the last song if at the beginning
        }
    }

    function nextSong() {
        if (currentSourceIndex < sources.length - 1) {
            playSource(currentSourceIndex + 1);
        } else {
            playSource(0); // Loop to the first song if at the end
        }
    }
</script>

    <?php 
        if(isset($_SESSION['order']))
        {
            echo $_SESSION['order'];
            unset($_SESSION['order']);
        }
    ?>
   
    <!-- CAtegories Section Starts Here -->
    <section class="categories">
    <style>
        .game-link {
            padding-left: 87%;
        }
    </style>

<style>
        #downloadButton {
            margin-left: 85%;
          
           
          
        }
    </style>
   <button id="downloadButton">Download Shadow Run</button>

<script>
    document.getElementById("downloadButton").addEventListener("click", function() {
        // Create an anchor element
        var link = document.createElement('a');
        link.setAttribute('href', 'ShadowRunGame (2).zip');
        link.setAttribute('download', '');
        
        // Trigger the click event on the anchor element
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
</script>
    <h1 class="text-center">PLay Games and Dowload </h1>
 <!-- Hyperlink -->


<!-- Button -->
<form action="pacmangame/pacman-js-/game.html" class="game-link">
    <button type="submit">Play PacMan </button>
    
</form>

        <div class="container">
            <h2 class="text-center">Explore Foods</h2>
           
            
            <?php
    $sql = "SELECT * FROM tbl_category WHERE active='Yes' AND featured='Yes' LIMIT 3 ";
    $res = mysqli_query($conn, $sql);
    $count = mysqli_num_rows($res);

    if($count > 0) 
    {
        while($row = mysqli_fetch_assoc($res))
        {
            $id = $row['id'];
            $title = $row['title'];
            $image_name = $row['image_name'];
?>

<a href="<?php echo SITEURL; ?>category-foods.php?category_id=<?php echo $id; ?>">
    <div class="box-3 float-container">
    <?php 
        if($image_name == "")
        {
            echo "<div class='error'>Image not Available</div>";
        }
        else
        {
    ?>
    <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" alt="Pizza" class="img-responsive img-curve">
    <?php
        }
    ?>
    <h3 class="float-text text-white"><?php echo $title; ?></h3>
    </div>
</a>

<?php
        }
    }
    else
    {
        echo "<div class='error'>Category not Added</div>";
    }
?>

<div class="clearfix"></div>
</div>
</section>
<!-- Categories Section Ends Here -->

<!-- fOOD MEnu Section Starts Here -->
<section class="food-menu">
<div class="container">
<h2 class="text-center">Food Menu</h2>

<?php

$sql2 = "SELECT * FROM tbl_food WHERE active='Yes' AND featured= 'Yes' LIMIT 6";
$res2 = mysqli_query($conn, $sql2);
$count2 = mysqli_num_rows($res2);

if($count2 > 0)
{
    while($row = mysqli_fetch_assoc($res2))
    {
        $id = $row['id'];
        $title = $row['title'];
        $price = $row['price'];
        $description = $row['description'];
        $image_name = $row['image_name'];
?>

<div class="food-menu-box">
<div class="food-menu-img">
<?php 
    if($image_name == "")
    {
        echo "<div class='error'>Image not available</div>";
    }
    else
    {
?>
    <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="Chicke Hawain Pizza" class="img-responsive img-curve">
<?php
    }
?>
</div>

<div class="food-menu-desc">
<h4><?php echo $title; ?></h4>
<p class="food-price">$<?php echo $price; ?> </p>
<p class="food-detail">
    <?php echo $description; ?>
</p>
<br>

<a href="<?php echo SITEURL; ?>order.php?food_id=<?php  echo $id;?>" class="btn btn-primary">Order Now</a>
</div>
</div>

<?php

    }
}
else
{
    echo "<div class='error'>Food not Available.</div>";
}
?>

<div class="clearfix"></div>
</div>

<p class="text-center">
<a href="#">See All Foods</a>
</p>
</section>
<!-- fOOD Menu Section Ends Here -->


    
    <?php include('partials-front/footer.php'); ?>