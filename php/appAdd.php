<?php
    session_start();
    include_once "config.php";
    $date = $_GET['date'];
    $did = $_GET['did'];
    $pid = $_GET['pid'];
    $cdate = date("m/d/Y");

    $sql =pg_query($con , "insert into apointment(a_date , p_id,d_id,a_status,assign_date,pres) values('{$date}',{$pid},{$did},'PENDING','{$cdate}',0)");
    if($sql){
        echo "SUCCESS";
    }else{
        echo "ERROR";
    }

?>