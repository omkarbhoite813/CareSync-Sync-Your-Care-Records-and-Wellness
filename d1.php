<?php

    $d = date("m/d/Y");
    session_start();
    include_once "php/config.php";
    $sql = pg_fetch_row(pg_query($con , "select * from doc where unique_id= ".$_SESSION['unique_id']));
    $a = pg_fetch_row(pg_query($con , "select count(a_id) from apointment where d_id=$sql[0]"));
    $b = pg_fetch_row(pg_query($con , "select count(a_id) from apointment where d_id=$sql[0]"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOCTOR HOME</title>
    <link rel="stylesheet" href="css/d1.css?v=<?php echo time(); ?>" >
</head>
<body>
    <header class="header">
        <a href="" class="logo">HEALTHCARE , DOCTOR's PORTAL</a>

        <nav class="navbar">
            <a href="d1.php"  class="d1o"  >HOME</a>
            <a href="d2.php">APPOINTMENT</a>
            <a href="d4.php">ACCEPTED PATIENT</a>
            <a href="d3.php">PROFILE</a>
            <a href="php/logout.php">LOGOUT</a>
        </nav>
    </header>

    <section class="main">
        <section class="s1">
            <h1>Welcome Doctor , <?php echo $sql[1]  ?></h1>
        </section>
     
        <section class="s2">
            <div class="med1">
                <h2>TODAY's APPOINTMENT</h2>
                <hr>
                <p>APPOINTMENTS : <?php echo $a[0] ?> </p>
            </div>
            <div class="med1">
                <h2>Reports  Query</h2>
                <hr>
                <p>QUERY  : 4 </p>
            </div>
            <div class="med1">
                <h2>APPROVED APPOINTMENTS</h2>
                <hr>
                <p>APPROVED : 6 </p>
            </div>
        </section>
    </section>
    
</body>
</html>