<?php
session_start();
    include "config.php";
    $sql22 = pg_fetch_row(pg_query($con , "select * from patient where unique_id= ".$_SESSION['unique_id']));

    $act = $_GET['act'];
    $fid = $_GET['fid'];

    if($act==1){
        $sql = pg_query($con ,"update folder set status='YES' where f_id=$fid");
        if($sql){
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
                    $op .="<button class='al' onclick='f1(1,$row[0])'>ALLOW</button>";
                }else{
                    $op .="<button class='bl' onclick='f1(2,$row[0])'>BLOCK</button>"; 
                }
                $op .= '</div></div>                
                    <div class="med1">
                    <input type="text" id="fname" placeholder="ENTER NEW FILE NAME">
                    <button class="b1" onclick="fileadd()">+</button>
                </div>
                ';
                echo $op;
            }
        }
    }

    if($act==2){
        $sql = pg_query($con ,"update folder set status='NOT' where f_id=$fid");
        if($sql){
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
                    $op .="<button class='al' onclick='f1(1,$row[0])'>ALLOW</button>";
                }else{
                    $op .="<button class='bl' onclick='f1(2,$row[0])'>BLOCK</button>"; 
                }
                $op .= '</div></div>                
                <div class="med1">
                <input type="text" id="fname" placeholder="ENTER NEW FILE NAME">
                <button class="b1" onclick="fileadd()">+</button>
            </div>
            ';
                echo $op;
            }
        }
    }

?>