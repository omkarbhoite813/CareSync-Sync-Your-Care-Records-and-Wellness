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
    <link rel="stylesheet" href="css/p4.css?v=<?php echo time(); ?>" >
</head>
<body>
    <header class="header">
        <a href="" class="logo">PATIENT PROFILE </a>

        <nav class="navbar">
            <a href="p1.php">HOME</a>
            <a href="p2.php">REPORT</a>
            <a href="p5.php">APPOINTMENT</a>
            <a href="p4.php">PROFILE</a>
            <a href="php/logout.php">LOGOUT</a>
        </nav>
    </header>    

    <section class="main">
            <div class="sec1">
                <img src="php/user_image/<?php echo $sql[15]?>" alt="">
                <h5>NAME : <?php echo $sql[1]." ".$sql[2]." ".$sql[3];  ?></h5>
                <h5>DOB : <?php echo $sql[6]?></h5>
            </div>
            <div class="sec1">
                <h5>ADDRESS :   <?php echo $sql[8]?></h5>
                <h5>PHONE NO :  <?php echo $sql[4]?></h5>
                <h5>EMAIL :     <?php echo $sql[7]?></h5>
                <h5>USERNAME :  <?php echo $sql[13]?></h5>

                <div class="alert">
                    <h3>ADD REMAINDER</h3>
                    <input type="text" name="msg" id="msg" placeholder="Enter the remainder message">
                    <label for="sdate">START DATE OF ALERT</label>
                    <input type="date" name="sdate" id="sdate">
                    <input type="number" name="freq" id="freq" placeholder="Enter the frequency of days">
                    <button onclick="f1(<?php echo $sql[0]; ?>)">ADD ALERT</button>
                </div>

            </div>
            <div class="sec1">
                <h5>BLOOD GROUP :   <?php echo $sql[9]?></h5>
                <h5>WEIGHT :        <?php echo $sql[16]?></h5>   
                <h5>GENDER  :       <?php echo $sql[5]?></h5>   
                <h5>ALERGY  :       <?php echo $sql[10]?></h5>   

            </div>
    </section>

    <script>
        function f1(id){
            var msg = document.getElementById('msg').value;
            var sdate = document.getElementById('sdate').value;
            var freq = document.getElementById('freq').value;
            document.getElementById('msg').value="";
            document.getElementById('sdate').value="";
            document.getElementById('freq').value="";

            if(msg =="" && sdate=="" && freq==""){
                alert ("field are empty");
            }else{
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.open("GET","php/addAlert.php?id="+id+"&msg="+msg+"&sdate="+sdate+"&freq="+freq,true)
                xmlhttp.onreadystatechange = function(){
                if(xmlhttp.readyState==4){
                    //document.getElementById("doctr").innerHTML = this.responseText;
                    alert(this.responseText);
                }
                }
                xmlhttp.send();
                }
            }   
    </script>

</body>

</html>