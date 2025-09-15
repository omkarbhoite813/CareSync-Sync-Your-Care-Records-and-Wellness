<?php

    session_start();
    include_once "php/config.php";
    $sql = pg_fetch_row(pg_query($con , "select * from patient where unique_id= ".$_SESSION['unique_id']));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PATIENT HOME</title>
    <link rel="stylesheet" href="css/p1.css?v=<?php echo time(); ?>" >
</head>
<body>
    <header class="header">
        <a href="" class="logo">HEALTHCARE</a>

        <nav class="navbar">
            <a href="p1.php">HOME</a>
            <a href="p2.php">REPORT</a>
            <a href="p5.php">APPOINTMENT</a>
            <a href="p4.php">PROFILE</a>
            <a href="php/logout.php">LOGOUT</a>
        </nav>
    </header>

    <section class="main">
        <section class="s1">
            <h1>Welcome , <?php echo $sql[1]; ?></h1>
            <?php
                $datee = date('m/d/Y');
                $sql1 = pg_query($con , "select * from alert where p_id=$sql[0] and curr_date='$datee' ");
                while($row = pg_fetch_row($sql1)){
                    echo <<<EOD
                                <div class="alrt">
                                    ALERT  ,  $row[4] 
                            </div>
                            EOD;
                }
            ?>
            <?php
                $sql1 = pg_query($con , "select * from apointment where p_id=$sql[0] and a_status='APPROVED' ");
                while($row = pg_fetch_row($sql1)){
                    $sqld = pg_fetch_row(pg_query($con , "select * from doc where d_id=$row[3] "));
                    echo <<<EOD
                                <div class="approv">
                                    YOUR APPOINTMENT APPROVED FOR DOCTOR ,  $sqld[1] $sqld[2] $sqld[3]
                            </div>
                            EOD;
                }
            ?>
            <?php
                $sql1 = pg_query($con , "select * from apointment where p_id=$sql[0] and a_status='REJECT' ");
                while($row = pg_fetch_row($sql1)){
                    $sqld = pg_fetch_row(pg_query($con , "select * from doc where d_id=$row[3] "));
                    echo <<<EOD
                                <div class="approv">
                                    YOUR APPOINTMENT REJECTED FOR DOCTOR ,  $sqld[1] $sqld[2] $sqld[3]
                            </div>
                            EOD;
                }
            ?>
        </section>
     
        <section class="s2">
            <div class="med1">
                <h2>BooK Appointment</h2>
                <hr>
                <p>Book apointment for your better health </p>
            </div>
            <div class="med1">
                <h2>Reports</h2>
                <hr>
                <p>View your records at single place </p>
            </div>
            <div class="med1">
                <h2>Lab Test</h2>
                <hr>
                <p>Book Quick lab test  </p>
            </div>
        </section>
    </section>
    
</body>
</html>