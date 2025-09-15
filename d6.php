<?php
 session_start();
 include_once "php/config.php";
 $sql = pg_fetch_row(pg_query($con , "select * from doc where unique_id= ".$_SESSION['unique_id']));
 $pid = $_GET['pid'];
 $sqlname =pg_fetch_row( pg_query($con , "select * from folder where p_id= $pid and status='YES' "));
            
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PATIENT HOME </title>
    <link rel="stylesheet" href="css/p2.css?v=<?php echo time(); ?>" >
</head>
<body>
    <header class="header">
        <a href="" class="logo">PATIENT REPORTS  </a>

        <nav class="navbar">
            <a href="d1.php">HOME</a>
            <a href="d2.php">APPOINTMENT</a>
            <a href="d4.php">ACCEPTED PATIENT</a>
            <a href="d3.php">PROFILE</a>
            <a href="php/logout.php">LOGOUT</a>
        </nav>
    </header>    

    <div class="main" id="folder">
        <?php
            $sql1 = pg_query($con , "select * from folder where p_id= $pid and status='YES' ");
            while($row = pg_fetch_row($sql1)){
                $op = "";
                $op .= <<<EOD
                <div class="med1" >
                <div class="flx">
                <h2>$row[1]</h2>
                    <button onclick="location.href='d7.php?rid=$row[0]'" >></button>
                </div>
                 
                EOD;
                $op .= "</div></div>";
                echo $op;
            }
        ?>
        
        </div>
    

</body>
</html>