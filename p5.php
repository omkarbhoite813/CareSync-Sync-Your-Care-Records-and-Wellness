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
    <link rel="stylesheet" href="css/p5.css?v=<?php echo time(); ?>" >
</head>
<body>
    <header class="header">
        <a href="" class="logo">DOCTORS AND LABS</a>

        <nav class="navbar">
            <a href="p1.php">HOME</a>
            <a href="p2.php">REPORT</a>
            <a href="p5.php">APPOINTMENT</a>
            <a href="p4.php">PROFILE</a>
            <a href="php/logout.php">LOGOUT</a>
        </nav>
    </header>    

    <section class="main">
        <div class="searchBar">
            <input type="text" id="name" placeholder="SEARCH BY NAME" onkeyup="f2()">
            <select name="" id="city"  onchange="f2()">
                <option value="">SELECT CITY</option>
                <option value="PUNE">PUNE</option>
                <option value="MUMBAI">MUMBAI</option>
            </select>
            <select name="" id="type"  onchange="f2()">
                <option value="">SELECT DOCTOR TYPE</option>
                    <option value="LAB">LAB</option>
                    <option value="Surgeon">Surgeon</option>
                    <option value=" Paramedic"> Paramedic</option>
                    <option value="Dentist">Dentist</option>
                    <option value="Allergists">Allergists</option>
            </select>
            <select name="" id="qual"  onchange="f2()">
                <option value="">SELECT QUALIFICATION</option>
                    <option value=" MBBS"> MBBS</option>
                    <option value="Bachelor of Dental Surgery">Bachelor of Dental Surgery</option>
                    <option value="Bachelor of Ayurvedic Medicine and Surgery">Bachelor of Ayurvedic Medicine and Surgery</option>
                    
            </select>
        </div>

        
        <div class="doctr" id="doctr">

        <?php
            $sqld = pg_query($con , "select * from doc");
            while($res = pg_fetch_row($sqld)){
             $op = <<<EOD
             <div class="docs1" onclick="location.href='p6.php?did=$res[0]'">
                <img src="php/user_image/$res[17]" alt="">
                <div class="s1">
                    <h4>NAME : $res[1]</h4>
                    <h5>LOCATION : $res[18]</h5>
                    <h5>SPECILIZATION : $res[5]</h5>
                    <h5>QUALIFICATION : $res[6]</h5>
                </div>
            </div>
            EOD;   
            echo $op;
            }
        ?>
         <!--   <div class="docs1" onclick="location.href='p6.html'">
                <img src="css/img/img9.jpg" alt="">
                <div class="s1">
                    <h4>DR . NAME --------</h4>
                    <h5>LOCATION : ------------------</h5>
                    <h5>DESCRIPTION : --------------------</h5>
                </div>
            </div>
            <div class="docs1" onclick="location.href='p6.html'">
                <img src="css/img/img10.jpg" alt="">
                <div class="s1">
                    <h4>DR . NAME --------</h4>
                    <h5>LOCATION : ------------------</h5>
                    <h5>DESCRIPTION : --------------------</h5>
                </div>
            </div>
            <div class="docs1" onclick="location.href='p6.html'">
                <img src="css/img/img19.png" alt="">
                <div class="s1">
                    <h4>DR . NAME --------</h4>
                    <h5>LOCATION : ------------------</h5>
                    <h5>DESCRIPTION : --------------------</h5>
                </div>
            </div>
            <div class="docs1" onclick="location.href='p6.html'">
                <img src="css/img/img12.png" alt="">
                <div class="s1">
                    <h4>DR . NAME --------</h4>
                    <h5>LOCATION : ------------------</h5>
                    <h5>DESCRIPTION : --------------------</h5>
                </div>
            </div>
            <div class="docs1">
                <img src="css/img/img13.png" alt="">
                <div class="s1">
                    <h4>DR . NAME --------</h4>
                    <h5>LOCATION : ------------------</h5>
                    <h5>DESCRIPTION : --------------------</h5>
                </div>
            </div>
            <div class="docs1">
                <img src="css/img/img14.png" alt="">
                <div class="s1">
                    <h4>DR . NAME --------</h4>
                    <h5>LOCATION : ------------------</h5>
                    <h5>DESCRIPTION : --------------------</h5>
                </div>
            </div>
            <div class="docs1">
                <img src="css/img/img15.png" alt="">
                <div class="s1">
                    <h4>DR . NAME --------</h4>
                    <h5>LOCATION : ------------------</h5>
                    <h5>DESCRIPTION : --------------------</h5>
                </div>
            </div>
            <div class="docs1">
                <img src="css/img/img16.png" alt="">
                <div class="s1">
                    <h4>DR . NAME --------</h4>
                    <h5>LOCATION : ------------------</h5>
                    <h5>DESCRIPTION : --------------------</h5>
                </div>
            </div>
            <div class="docs1">
                <img src="css/img/img17.png" alt="">
                <div class="s1">
                    <h4>DR . NAME --------</h4>
                    <h5>LOCATION : ------------------</h5>
                    <h5>DESCRIPTION : --------------------</h5>
                </div>
            </div>
            <div class="docs1">
                <img src="css/img/img21.png" alt="">
                <div class="s1">
                    <h4>DR . NAME --------</h4>
                    <h5>LOCATION : ------------------</h5>
                    <h5>DESCRIPTION : --------------------</h5>
                </div>
            </div>
        -->
        </div>
    </section>
    
</body>

<script>
    function f2(){
        var name = document.getElementById("name").value;
        var qual = document.getElementById("qual").value;
        var type = document.getElementById("type").value;
        var city = document.getElementById("city").value;
        //console.log(name+qual+type+city);
        
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.open("GET","php/dispDoctor.php?name="+name+"&qual="+qual+"&type="+type+"&city="+city,true)
        xmlhttp.onreadystatechange = function(){
        if(xmlhttp.readyState==4){
            document.getElementById("doctr").innerHTML = this.responseText;
        }
        }
        xmlhttp.send();
    }
</script>

</html>