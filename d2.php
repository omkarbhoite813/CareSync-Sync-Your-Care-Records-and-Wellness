<?php

    session_start();
    include_once "php/config.php";
    $sql = pg_fetch_row(pg_query($con , "select * from doc where unique_id= ".$_SESSION['unique_id']));
    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PATIENT HOME</title>
    <link rel="stylesheet" href="css/d2.css?v=<?php echo time(); ?>" >
</head>
<body>
    <header class="header">
        <a href="" class="logo">PATIENT REPORTS </a>

        <nav class="navbar">
            <a href="d1.php">HOME</a>
            <a href="d2.php"  class="d1o"  >APPOINTMENT</a>
            <a href="d4.php">ACCEPTED PATIENT</a>
            <a href="d3.php">PROFILE</a>
            <a href="php/logout.php">LOGOUT</a>
        </nav>
    </header>    

    <section class="main" id="main">
        <?php 
            $a = pg_query($con , "select * from apointment where d_id=$sql[0]  ");
            $i=1;
            while($row = pg_fetch_row($a)){
                $sqlp = pg_fetch_row(pg_query($con , "select * from patient where p_id=$row[2]"));
                $op = <<<EOD
                        <div class="med1">
                        <h2>SR . NO : $i </h2>
                        <h2>PARTIENT NAME : $sqlp[1]</h2>
                        <h2>STATUS : $row[4]</h2>
                        
                        <div class="apprej">
                        <button class="rj" onclick="f1(1,$sql[0],$row[0])">APPROVE</button>
                        <button class="ap" onclick="f1(2,$sql[0],$row[0])">REJECT</button>
                        </div>
                        </div>
                EOD;
                $i++;
                echo $op;
            }
        ?>
        <input type="hidden" name="did" value="<?php echo $sql[0];  ?>">

        <div class="med1">
        <h2>SR . NO : 2 </h2>
            <h2>PARTIENT NAME : Rohan</h2>
            <h2>Status: Approved</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
        <h2>SR . NO : 3 </h2>
            <h2>PARTIENT NAME : Amit</h2>
            <h2>Status: Pending</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
        <h2>SR . NO : 4 </h2>
            <h2>PARTIENT NAME : Rohit</h2>
            <h2>Status: Pending</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div><!--
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        <div class="med1">
            <h2>PARTIENT NAME : ------------</h2>
            <h2>PARTIENT DESCRIPTION : ------------</h2>
            <div class="apprej">
                <button class="rj" onclick="alert('approve')">APPROVE</button>
                <button class="ap" onclick="alert('reject')">REJECT</button>
            </div>
        </div>
        -->

    </section>
    
    <script>
        function f1(no,did,id)
        {
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.open("GET","php/updateAppointment.php?no="+no+"&id="+id+"&did="+did,true)
            xmlhttp.onreadystatechange = function(){
            if(xmlhttp.readyState==4){
                document.getElementById("main").innerHTML = this.responseText;
            }
            }
            xmlhttp.send();
        }
    </script>



</body>
</html>