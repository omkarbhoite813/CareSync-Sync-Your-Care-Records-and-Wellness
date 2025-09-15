<?php
    session_start();
    include "config.php";
    $sql22 = pg_fetch_row(pg_query($con , "select * from patient where unique_id= ".$_SESSION['unique_id']));
  
    $type = pg_escape_string($con,$_POST['type']);
     $desc = pg_escape_string($con,$_POST['desc']);
     $rid = pg_escape_string($con,$_POST['rid']) ;
     $img_name=$_FILES['file']['name'];

    if(!empty($type) && !empty($desc) ){
    if(isset($_FILES['file'])){//file is uploaded is in write format |||  $_FILE[] returns array with file name, type,error,file size ,tmp_name
        $img_name=$_FILES['file']['name'];//getting user uploded image name 
        $img_type=$_FILES['file']['type'];//getting user uploded image type
        $tmp_name = $_FILES['file']['tmp_name'];//this is temporary name is used to save/move file in our folder

        //lets explode image and get the last extension like jpg png
        $img_explode = explode('.',$img_name);
        $img_ext = end($img_explode); // here we get the extension of an user uploaded img file 

        $extensions = ['png','jpeg','jpg','pdf','docs'];
        if(in_array($img_ext,$extensions) === true){
            $time = time(); // this will return us current time
                            // we need this time because when you uploading user img to in our folder we rename user file with current time
                            // so all the img file will have a unique name

            // lets move the user uploaded img to our perticular folder 
            $new_img_name = $time.$img_name;
            if(move_uploaded_file($tmp_name , "file_docs/".$new_img_name)){ // if user upload img move to our folder successfully
                $day = date('m/d/Y');
                $sql = pg_query($con , "insert into file(newname,fname,type,descr,rid,adddate) values('{$new_img_name}','{$img_name}','{$type}','{$desc}' ,'{$rid}' ,'{$day}')");
                if($sql){
                    $op="";
                    $res = pg_query($con,"select * from file where rid=".$rid);
                    while($row = pg_fetch_row($res)){
                    $op .= ' 
                    <div class="med1">
                    <h2>'.$row[1].'</h2>
                    </div>
                        ';    
                    }
                    echo $op;
                }
            
            }
        }else{
            echo "MUST BE OF FOLLOWING EXTENSION:'png','jpeg','jpg','pdf','docs'";
        }

    }else{
        echo "IMAGE FILE NOT FOUND ";
    }}


?>