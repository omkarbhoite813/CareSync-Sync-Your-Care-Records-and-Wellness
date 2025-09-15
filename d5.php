<?php

    session_start();
    include_once "php/config.php";
    $pid = $_GET['pid'];
    $aid = $_GET['aid'];
    $sql = pg_fetch_row(pg_query($con , "select * from doc where unique_id= ".$_SESSION['unique_id']));
    $pat = pg_fetch_row(pg_query($con , "select * from patient where p_id=$pid")); 
    $med = pg_fetch_row(pg_query($con , "select * from apointment where a_id=$aid"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PATIENT VIEW</title>
    <link rel="stylesheet" href="css/d5.css?v=<?php echo time(); ?>" >
</head>
<body>
    <header class="header">
        <a href="" class="logo">PATIENT REPORT</a>

        <nav class="navbar">
            <a href="d1.php">HOME</a>
            <a href="d2.php" >APPOINTMENT</a>
            <a href="d4.php" class="d1o"    >ACCEPTED PATIENT</a>
            <a href="d3.php">PROFILE</a>
            <a href="php/logout.php">LOGOUT</a>
        </nav>
    </header>

    <section class="main">
        <section class="s1">
            <div class="split1">
                <div class="sp11">
                    <div>
                        <img src="php/user_image/<?php echo $pat[15] ;?>" alt="">
                        <h4>NAME : <?php echo $pat[1]." ".$pat[2]." ".$pat[3]  ;?></h4>
                        <button onclick="location.href='d6.php?pid=<?php echo $pid?> ' ">VIEW REPORTS</button>
                    </div>
                    <div>
                        <h4>BLOOD GROUP : <?php echo $pat[9];?></h4>
                        <h4>ALERGY: <?php echo $pat[10] ;?></h4>
                    </div>
                </div>
                <div class="sp12">
                    <h5>PREVIOUS RESCRIPTION</h5>
                    <div class="sp122">
                        <?php
                            $ap = pg_query($con , "select * from apointment where d_id= $sql[0]");
                            while($row=pg_fetch_row($ap)){
                                echo <<<EOD
                                    <div class="report" onclick="f3($row[0])">
                                    <h6>APP No : $row[0]</h6>
                                    
                                    <h6>DATE : $row[1]</h6>
                                </div>
                                EOD;
                            }
                        ?>
                        <!--
                        <div class="report">
                            <h6>NAME</h6>
                            <h6>REASON</h6>
                            <h6>DATE</h6>
                        </div>
                        <div class="report">
                            <h6>NAME</h6>
                            <h6>REASON</h6>
                            <h6>DATE</h6>
                        </div>
                        <div class="report">
                            <h6>NAME</h6>
                            <h6>REASON</h6>
                            <h6>DATE</h6>
                        </div>
                        <div class="report">
                            <h6>NAME</h6>
                            <h6>REASON</h6>
                            <h6>DATE</h6>
                        </div>
                        <div class="report">
                            <h6>NAME</h6>
                            <h6>REASON</h6>
                            <h6>DATE</h6>
                        </div>
                        -->     
                    </div>
                </div>
            </div>
            <div class="split2" id="split2">
                <div class="add">
                <h4>ADD PRESCRIPTION</h4>
                <?php if($med[6]==0){ ?>
                <button onclick="f2(<?php echo $aid?>)">ADD</button>
                <?php }     ?>
                </div>
                <div class="flx">
                    <h6>NAME : <span>  <?php echo $pat[1]." ".$pat[2]." ".$pat[3]  ;?> </span></h6>
                    <h6>DATE : <span> 19/12/2024 </span></h6>
                    <h6>TIME : <span> 18:22:11 </span></h6>
                    <h6>ASSIGNED BY  :<span> <?php echo $sql[1]." ".$sql[2]." ".$sql[3]  ;?> </span></h6>
                </div>
                <div class="flx">
                    <h6>BLOOD GROUP : <span> <?php echo $pat[9];?> </span></h6>
                    <h6>DOB : <span> <?php echo $pat[6];?> </span></h6>
                    <?php if($med[6]==0){ ?>
                    <input type="number" name="weight" id="weight" placeholder="ENTER WEIGHT">
                    <input type="number" name="height" id="height" placeholder="ENTER HEIGHT">
                        <?php }else{     $pres = pg_fetch_row(pg_query($con , "select * from precription where a_id=$aid"));    ?>
                            <h6>weight : <span> <?php echo $pres[3] ;?> </span></h6>
                            <h6>height : <span> <?php echo $pres[4];?> </span></h6>
                        <?php }     ?>
                </div>
                <div class="pres">
                    <h5>MEDICINES</h5>
                    <div class="pres1">
                        <table>
                            <thead>
                            <tr>
                                <th class="sr">SR . NO</th>
                                <th>NAME</th>
                                <th class="sm">QUANTITY</th>
                                <th class="sm">TIMINGS</th>
                            </tr>
                            </thead>
                            <tbody id="tbdy">
                                <?php
                                $i=0;
                                    $sqla = pg_query($con , "select * from med where a_id=$aid");
                                    while($r  = pg_fetch_row($sqla)){
                                        $i++;
                                        echo <<<EOD
                                                <tr>
                                                <td>$i</td>
                                                <td>$r[1]</td>
                                                <td>$r[2]</td>
                                                <td>$r[3]-$r[4]-$r[5]</td>
                                                </tr>
                                        EOD;
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <?php
                    if($med[6]==0){
                ?>
                <div class="addpre">
                <input list="brow" id="brown" placeholder="ENTER MEDICINE NAME ">
                    <datalist id="brow">
                    <option value="Pan 40">
                    <option value="Pan d">
                    <option value="combiflam">
                    <option value="dolo 650">
                    <option value="vicks">
                    </datalist> 

                    <input type="number" name="qty" id="qty" placeholder="ENTER QUANTITY" >
                    <div class="d">
                    M<input type="checkbox" name="m" id="m" placeholder="d">
                    </div>
                    <div class="d">
                    D<input type="checkbox" name="d" id="d" placeholder="d">
                    </div>
                    <div class="d">
                    N<input type="checkbox" name="n" id="n" placeholder="d">
                    </div>
                    <button onclick="f1(<?php echo $aid?>)">+</button>
                </div>
                <?php  } ?>
            </div>
        </section>
    </section>
    
    <script>
        function f1(aid){
            var med = document.getElementById('brown').value;
            document.getElementById('brown').value = "";
            var qty = document.getElementById('qty').value;
            document.getElementById('qty').value="";
            var m = document.getElementById('m');
            if(m.checked == true){
                m=1;
            }else{
                m=0;
            }
            var d = document.getElementById('d');
            if(d.checked == true){
                d=1;
            }else{
                d=0;
            }
            var n = document.getElementById('n')    ;
            if(n.checked == true){
                n=1;
            }else{
                n=0;
            }
            var xmlhttp = new XMLHttpRequest();
                xmlhttp.open("GET","php/addmed.php?id="+aid+"&med="+med+"&qty="+qty+"&m="+m+"&d="+d+"&n="+n,true)
                xmlhttp.onreadystatechange = function(){
                if(xmlhttp.readyState==4){
                    if(this.responseText =="error"){
                        alert("FIELDS ARE EMPTY");
                    }else{
                    document.getElementById("tbdy").innerHTML = this.responseText;
                    //alert(this.responseText);
                    }
                }
                }
                xmlhttp.send();
                
            
        }

        function f2(id){
            var wt = document.getElementById('weight').value;
            var ht = document.getElementById('height').value;
            document.getElementById('weight').value="";
            document.getElementById('height').value="";

            if(wt =="" && ht==""){
                alert ("field are empty");
            }else{
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.open("GET","php/addpres.php?id="+id+"&wt="+wt+"&ht="+ht,true)
                xmlhttp.onreadystatechange = function(){
                if(xmlhttp.readyState==4){
                    document.getElementById("split2").innerHTML = this.responseText;
                    alert(this.responseText);
                }
                }
                xmlhttp.send();
                }
            }
            
            
            function f3(id){
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.open("GET","php/viewpres.php?id="+id,true)
                xmlhttp.onreadystatechange = function(){
                if(xmlhttp.readyState==4){
                    document.getElementById("split2").innerHTML = this.responseText;
                    //alert(this.responseText);
                }
                }
                xmlhttp.send();
                }
             

    </script>


</body>
</html>