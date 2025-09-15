<?php

    session_start();
    if(!isset($_SESSION['unque_id'])){
        include_once "config.php";
        $logout_id = pg_escape_string($con , $_GET['logout_id']);
        $sid = $_SESSION['unique_id'];
        if(isset($logout_id)){
            $status ="offline Now";
            
            $sql = pg_query($con,"update patient set status='{$status}' where p_id=$sid");
                if($sql){
                    session_unset();
                    session_destroy();
                    header("location:../index.html");
                }
            
                $sql = pg_query($con,"update doc set status='{$status}' where d_id=$sid");
                if($sql){
                    session_unset();
                    session_destroy();
                    header("location:../index.html");
                }
            
            
        }else{
            header("location:../index.html");
        }
    }else{
        header("location:../index.html");
    }

?>