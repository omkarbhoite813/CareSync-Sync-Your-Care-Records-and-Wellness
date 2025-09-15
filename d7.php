<?php

    session_start();
    include_once "php/config.php";
    $sql = pg_fetch_row(pg_query($con , "select * from doc where unique_id= ".$_SESSION['unique_id']));
    $rid = $_GET['rid'];
    $rep = pg_fetch_row(pg_query($con , "select * from folder where f_id=$rid"));
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PATIENT HOME</title>
    <link rel="stylesheet" href="css/p3.css?v=<?php echo time(); ?>" >
</head>
<body>
    <header class="header">
        <a href="" class="logo"><?php echo $rep[1]; ?> REPORTS </a>

        <nav class="navbar">
            <a href="d1.php">HOME</a>
            <a href="d2.php">APPOINTMENT</a>
            <a href="d4.php">ACCEPTED PATIENT</a>
            <a href="d3.php">PROFILE</a>
            <a href="php/logout.php">LOGOUT</a>
        </nav>
    </header>

    <div class="mainbody">
        <div class="main1" id="main1" >
            <?php
            $op="";
            $res = pg_query($con,"select * from file where rid=".$rid);
            while($row = pg_fetch_row($res)){
                $loc = "location.href='doc_prev.php?fid=$row[0]'";
            $op .= ' 
            <div class="med1" onclick="'.$loc.'" onmouseover="f1('.$row[0].')">
            <h2>'.$row[1].'</h2>
            </div>
                ';    
            }
            echo $op;
            ?>
        </div>
        <div class="info" id="info">
            
        </div>
    </div>
    

    <script>
        function f1(rid){ 
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.open("GET","php/updateFile.php?rid="+rid,true)
                xmlhttp.onreadystatechange = function(){
                    if(xmlhttp.readyState==4){
                        document.getElementById("info").innerHTML = this.responseText;
                    }
                }
                    xmlhttp.send();
        }

        function f2(){

                const form2 = document.querySelector(".info form");
                //const continueBtn2  = form2.querySelector(".attach1 button");

                form2.onsubmit = (e) =>{
                    e.preventDefault(); 
                }
                
                let xhr = new XMLHttpRequest();
                xhr.open("POST","php/addFile.php",true);
                xhr.onload =()=>{
                    if(xhr.readyState === XMLHttpRequest.DONE){
                        if(xhr.status === 200){
                            let data = xhr.response;
                            if(data == "MUST BE OF FOLLOWING EXTENSION:'png','jpeg','jpg'"){
                                document.getElementById("link2").innerHTML = document.getElementById("link2").innerHTML ;
                                alert(data +"1");
                                document.getElementById("file").value = "";  
                            }else if(data == "IMAGE FILE NOT FOUND "){
                                alert(data+"2");
                                document.getElementById("file").value = "";  
                            }
                            else{
                                //alert(data+"3");
                                document.getElementById("main1").innerHTML = data;
                                document.getElementById("file").value = ""; 
                            }
                        }
                    }
                }

                // we have to send the form data through ajax to php
                let formData = new FormData(form2); // creating new formdata object
                xhr.send(formData); // sending the form data to php
            }

    </script>

</body>



</html>