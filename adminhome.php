<?php
    session_start();
    include "php/config.php";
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
            <a href="p1.php">LOGOUT</a>
        </nav>
    </header>

    <section class="main">
        <?php
        $i=0;
        $sql = pg_query($con,"select * from patient ");
            while($res = pg_fetch_row($sql)){
                echo '<div class="app">
                <h4><?php echo $i++; ?></h4>
                <h4>NAME : <?php echo $res[1]." ".$res[3]; ?></h4>
                <h4>name</h4>
                <div class="butt" >
                    <button style="background: rgb(211, 255, 144);"  onclick="f1(1,1)">ACCEPT</button>
                    <button style="background:  rgb(255, 145, 145);" onclick="f1(2,1)">REJECT</button>
                </div>
                </div> ';
            }
        ?><!--
        <div class="app">
            <h4><?php echo $i++; ?></h4>
            <h4>NAME : <?php echo $res[1]." ".$res[3]; ?></h4>
            <h4>name</h4>
            <div class="butt" >
                <button style="background: rgb(211, 255, 144);"  onclick="f1(1,1)">ACCEPT</button>
                <button style="background:  rgb(255, 145, 145);" onclick="f1(2,1)">REJECT</button>
            </div>
        </div> -->
    </section>
    
</body>
</html>