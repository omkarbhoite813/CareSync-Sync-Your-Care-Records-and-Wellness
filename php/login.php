<?php
    session_start();
    include_once "config.php";
    $post = pg_escape_string($con,$_POST['job_role1']);
    $username = pg_escape_string($con,$_POST['uname']);
    $password = pg_escape_string($con,$_POST['pass']);
    
    //echo "Hello from login.php file $post $username ";

    if(!empty($post) && !empty($username) && !empty($password))
    {
        // check users entered email & password matches to database any row email & password
            if($post ==1 ){
                $sql = pg_query($con, "select * from doc where username='{$username}' and password='{$password}' ");
                if(pg_num_rows($sql)>0){ // if credentials matches
                    $sql = pg_query($con, "select * from doc where username='{$username}' and password='{$password}' and status='ADMIT'");
                    if(pg_num_rows($sql)>0){
                        $row = pg_fetch_assoc($sql);
                        $status = "Active Now";
                        $_SESSION['unique_id'] = $row['unique_id']; // using this session we used user unique if in other php file
                        $s = pg_query($con,"update doc set status='{$status}'  where d_id=".$row['unique_id']."");
                        echo "success1";
                    }   
                    else{
                        echo "forbid";
                    }
                }
                else{
                    echo "Username , password not valid";
                } 
            } 
            if($post == 2){              
                
                $sql = pg_query($con, "select * from patient where username='{$username}' and password='{$password}' ");
                if(pg_num_rows($sql)>0){ // if credentials matches
                    $sql1 = pg_query($con, "select * from patient where username='{$username}' and password='{$password}' and status='ADMIT' ");
                    if(pg_num_rows($sql1)>0){
                    $row = pg_fetch_assoc($sql);
                    $status = "Active Now";
                    $_SESSION['unique_id'] = $row['unique_id']; // using this session we used user unique if in other php file
                    $s = pg_query($con,"update patient set status='{$status}' where p_id=".$row['unique_id']."  ");
                    echo "success2";
                    }
                    else{
                        echo "forbid ";
                    }
                }
                else{
                    echo " Username , password not valid";
                } 
            }
    }else{
        echo "all inputs fields are required ";
    }
?>