<?php

    session_start();
    include_once "php/config.php";
    $sql = pg_fetch_row(pg_query($con , "select * from doc where unique_id= ".$_SESSION['unique_id']));
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PATIENT LIST</title>
    <link rel="stylesheet" href="css/d4.css?v=<?php echo time(); ?>" >
</head>
<body>
    <header class="header">
        <a href="" class="logo">ACCEPTED PATIENT LIST</a>

        <nav class="navbar">
        <a href="d1.php">HOME</a>
            <a href="d2.php">APPOINTMENT</a>
            <a href="d4.php"  class="d1o"  >ACCEPTED PATIENT</a>
            <a href="d3.php">PROFILE</a>
            <a href="php/logout.php">LOGOUT</a>
        </nav>
    </header>

    <section class="main">
        <section class="s1">
        <?php 
            $a = pg_query($con , "select * from apointment where d_id=$sql[0] and a_status='APPROVED' ");
            $i=1;
            while($row = pg_fetch_row($a)){
                $sqlp = pg_fetch_row(pg_query($con , "select * from patient where p_id=$row[2]"));
                $op = <<<EOD
                    <div class="pats" onclick="location.href='d5.php?pid=$sqlp[0]&aid=$row[0]'">
                    <img src="php/user_image/$sqlp[15]" alt="">
                    <h5>NAME : $sqlp[1] $sqlp[2] $sqlp[3] </h5>
                    </div>
                EOD;
                $i++;
                echo $op;
            }
        ?>
        <!--
            <div class="pats">
                <img src="css/img/img9.jpg" alt="">
                <h5>NAME : PATIENT NAME</h5>
            </div><div class="pats">
                <img src="css/img/img9.jpg" alt="">
                <h5>NAME : PATIENT NAME</h5>
            </div>
            <div class="pats">
                <img src="css/img/img9.jpg" alt="">
                <h5>NAME : PATIENT NAME</h5>
            </div>
            <div class="pats">
                <img src="css/img/img9.jpg" alt="">
                <h5>NAME : PATIENT NAME</h5>
            </div>
            <div class="pats">
                <img src="css/img/img9.jpg" alt="">
                <h5>NAME : PATIENT NAME</h5>
            </div>
            <div class="pats">
                <img src="css/img/img9.jpg" alt="">
                <h5>NAME : PATIENT NAME</h5>
            </div>
            <div class="pats">
                <img src="css/img/img9.jpg" alt="">
                <h5>NAME : PATIENT NAME</h5>
            </div>
        -->
        </section>
    </section>
    
    


</body>
</html>