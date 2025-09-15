<?php
 include "config.php";
session_start();
$sql22 = pg_fetch_row(pg_query($con , "select * from patient where unique_id= ".$_SESSION['unique_id']));

$name = $_GET['name'];

    $s1 = pg_query($con , "insert into folder(name,p_id,status) values('{$name}',$sql22[0],'NOT')");
    if($s1){


$op = "";
$sql1 = pg_query($con , "select * from folder where p_id=".$sql22[0]);
while($row = pg_fetch_row($sql1)){
    
    $op .= <<<EOD
    <div class="med1">
    <div class="flx">
    <h2>$row[1]</h2>
        <button onclick="location.href='p3.php?rid=$row[0]'" >></button>
    </div>
    <div class="access">
    <h5>Access to Doctor:</h5>
     
    EOD;
    if($row[3]=='NOT'){
        $op .="<button class='al' onclick='f1(1,$row[0])'>ALLOW</button></div></div> ";
    }else{
        $op .="<button class='bl' onclick='f1(2,$row[0])'>BLOCK</button></div></div> "; 
    }
    
}
$op .= '               
        <div class="med1">
        <input type="text" id="fname" placeholder="ENTER NEW FILE NAME">
        <button class="b1" onclick="fileadd()">+</button>
    </div>
    ';

echo $op;
}

?>