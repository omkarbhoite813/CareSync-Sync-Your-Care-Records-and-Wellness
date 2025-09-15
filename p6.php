<?php

    session_start();
    include_once "php/config.php";
    $sql = pg_fetch_row(pg_query($con , "select * from patient where unique_id= ".$_SESSION['unique_id']));
    $did = $_GET['did'];
    $res = pg_fetch_row(pg_query($con , "select * from doc where d_id= ".$did));
    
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
        <a href="" class="logo">DOCTOR PROFILE </a>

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
                <img src="php/user_image/<?php echo $res[17] ?>" alt="">
                <h5>NAME :<?php echo $res[1]." ".$res[3] ?></h5>
                <h5>DOB :<?php echo $res[8]?></h5>
            </div>
            <div class="sec1">
                <h5>QUALIFICATION :<?php echo $res[6]?></h5>
                <h5>DOCTOR TYPE :<?php echo $res[10] ?></h5>
                <h5>DOCTOR SPECILIZATION :<?php echo $res[5] ?></h5>
                <h5>ADDRESS :<?php echo $res[18]; ?></h5>
                <h5>PHONE NO :<?php echo $res[4]; ?> </h5>
                <h5>EMAIL :<?php echo $res[9] ?> </h5>
            </div>
            <div class="sec1">
                <label for="date">ENTER APPOINTMENT DATE</label>
                <input type="date" id='dt' name="dt">
                <button onclick="f2()">SCHEDULE APPOINTMENT</button>  
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.4505704989338!2d72.81669337596497!3d19.043917452977293!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c945f2fb1149%3A0xa2ba742a39963b31!2sTaj%20Lands%20End%2C%20Mumbai!5e0!3m2!1sen!2sin!4v1709923152203!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <input type="hidden" name="did" id="did" value="<?php echo $did?>">
                    <input type="hidden" name="did" id="pid" value="<?php echo $sql[0]?>">
            </div>
    </section>
    
</body>
    <script>
        function f2(){  
            var pid = document.getElementById('pid').value;
            var did = document.getElementById('did').value;
            var d = document.getElementById('dt').value; 
            document.getElementById('dt').value = "";         
            if(d==""){
                alert("DATE IS EMPTY");
            }else{
                var xmlhttp = new XMLHttpRequest();
                    xmlhttp.open("GET","php/appAdd.php?date="+d+"&pid="+pid+"&did="+did,true)
                    xmlhttp.onreadystatechange = function(){
                        if(xmlhttp.readyState==4){
                            if(this.responseText == "SUCCESS"){
                                alert("APPOINTMENT SCHEDULE : "+this.responseText);
                            }else{
                                alert("ERROR WHILE SCHEDULE APPOINTMENT : " + this.responseText);
                            }
                            Document.getElementById('date').value="";
                        }
                    }
                    xmlhttp.send();
            }
        }
    </script>

</html>