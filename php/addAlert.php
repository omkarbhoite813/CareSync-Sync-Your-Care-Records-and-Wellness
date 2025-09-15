<?php
    include "config.php";

    $msg = $_GET['msg'];
    $sdate = $_GET['sdate'];
    $freq = $_GET['freq'];
    $id = $_GET['id'];
    $ndate = date("m/d/Y", strtotime($sdate . " + $freq day"));
    $sql = pg_query($con , "insert into alert(start,frequency,nextrem,msg,p_id,curr_date) values('{$sdate}',{$freq},'{$ndate}','{$msg}',{$id}, '{$sdate}' ) ");
    if($sql){
        echo "Alert Added Successfully";
    }
    
    
?>