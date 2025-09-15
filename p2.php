<?php

    session_start();
    include_once "php/config.php";
    $sql = pg_fetch_row(pg_query($con , "select * from patient where unique_id= ".$_SESSION['unique_id']));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PATIENT HOME</title>
    <link rel="stylesheet" href="css/p2.css?v=<?php echo time(); ?>" >
</head>
<body>
    <header class="header">
        <a href="" class="logo">PATIENT REPORTS </a>

        <nav class="navbar">
            <a href="p1.php">HOME</a>
            <a href="p2.php">REPORT</a>
            <a href="p5.php">APPOINTMENT</a>
            <a href="p4.php">PROFILE</a>
            <a href="php/logout.php">LOGOUT</a>
        </nav>
    </header>    

    <div class="main" id="folder">
        <?php
            $sql1 = pg_query($con , "select * from folder where p_id=".$sql[0]);
            while($row = pg_fetch_row($sql1)){
                $op = "";
                $op .= <<<EOD
                <div class="med1" >
                <div class="flx">
                <h2>$row[1]</h2>
                    <button onclick="location.href='p3.php?rid=$row[0]'" >></button>
                </div>
                <div class="access">
                <h5>Access to Doctor:</h5>
                 
                EOD;
                if($row[3]=='NOT'){
                    $op .="<button class='al' onclick='f1(1,$row[0])'>ALLOW</button>";
                }else{
                    $op .="<button class='bl' onclick='f1(2,$row[0])'>BLOCK</button>"; 
                }
                $op .= "</div></div>";
                echo $op;
            }
        ?>
        <div class="med1">
            <input type="text" id="fname" placeholder="ENTER NEW FILE NAME">
            <button class="b1" onclick="fileadd()">+</button>
        </div>

        </div>
    
    <script>
        function fileadd(){
            var c = document.getElementById('fname').value;
            if(c !=""){
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.open("GET","php/addReport.php?name="+c,true)
                xmlhttp.onreadystatechange = function(){
                    if(xmlhttp.readyState==4){
                        document.getElementById("folder").innerHTML = this.responseText;
                    }
                }
                xmlhttp.send();
            }else{
                alert("Enter the File name");
            }            
        }

        function f1(act , fid){ 
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.open("GET","php/updateReport.php?fid="+fid+"&act="+act,true)
                xmlhttp.onreadystatechange = function(){
                    if(xmlhttp.readyState==4){
                        document.getElementById("folder").innerHTML = this.responseText;
                    }
                }
                xmlhttp.send();
        }

    </script>

</body>
</html>