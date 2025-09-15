<?php

    session_start();
    include_once "php/config.php";
    $res = pg_fetch_row(pg_query($con , "select * from doc where unique_id= ".$_SESSION['unique_id']));
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PATIENT HOME</title>
    <link rel="stylesheet" href="css/p6.css?v=<?php echo time(); ?>" >
</head>
<body>
    <header class="header">
        <a href="" class="logo">YOUR PROFILE </a>

        <nav class="navbar">
        <a href="d1.php">HOME</a>
            <a href="d2.php">APPOINTMENT</a>
            <a href="d4.php">ACCEPTED PATIENT</a>
            <a href="d3.php"  class="d1o"  >PROFILE</a>
            <a href="php/logout.php">LOGOUT</a>
        </nav>
    </header>    

    <section class="main">
    <div class="sec1">
                <img src="php/user_image/<?php echo $res[17] ?>" alt="">
                <h5>NAME : <?php echo $res[1]." ".$res[3] ?></h5>
                <h5>EXPERIENCE : <?php echo $res[19]?> YEAR's</h5>
            </div>
            <div class="sec1">
                <h5>QUALIFICATION : <?php echo $res[6]?></h5>
                <h5>DOCTOR TYPE : <?php echo $res[10] ?></h5>
                <h5>DOCTOR SPECILIZATION : <?php echo $res[5] ?></h5>
                <h5>ADDRESS : <?php echo $res[18]; ?></h5>
                <h5>PHONE NO : <?php echo $res[4]; ?> </h5>
                <h5>EMAIL : <?php echo $res[9] ?> </h5>
                <h5>ASSOCIATE : <?php echo $res[20] ?> </h5>
            </div>
            <div class="sec1">  
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.4505704989338!2d72.81669337596497!3d19.043917452977293!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c945f2fb1149%3A0xa2ba742a39963b31!2sTaj%20Lands%20End%2C%20Mumbai!5e0!3m2!1sen!2sin!4v1709923152203!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <input type="hidden" name="did" id="did" value="<?php echo $did?>">
                    <input type="hidden" name="did" id="pid" value="<?php echo $sql[0]?>">
            </div>
    </section>
    
</body>
</html>