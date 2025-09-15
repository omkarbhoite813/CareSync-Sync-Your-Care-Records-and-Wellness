<?php
    session_start();
    include_once "config.php";

    $fname = pg_escape_string($con,$_POST['fname']); // details form form 'name = fname '
    $mname = pg_escape_string($con,$_POST['mname']);
    $lname = pg_escape_string($con,$_POST['lname']);
    $phone_no = pg_escape_string($con,$_POST['p_no']);
    $email = pg_escape_string($con,$_POST['email']); 
    $address = pg_escape_string($con,$_POST['addr']);
    $dob = pg_escape_string($con,$_POST['dob']);
    $post = pg_escape_string($con,$_POST['post']);
    $username = pg_escape_string($con,$_POST['uname']);
    $password = pg_escape_string($con,$_POST['pass']);
    $cpassword = pg_escape_string($con,$_POST['cpass']);
    $bg = pg_escape_string($con,$_POST['bg']);
    $gender = pg_escape_string($con , $_POST['gender']);
    
    

    //echo "From inside php $fname   $lname   $job_role2   $phone_no  $email   $address   $dob   $post   $username  $password  $cpassword"; 

    if(!empty($fname) && !empty($lname) &&  !empty($mname) && !empty($phone_no) && !empty($email) && !empty($address) && !empty($dob) && !empty($post) && !empty($username) && !empty($password) && !empty($cpassword))
    {
        if( $password == $cpassword )
        {
            //check the email is valid or not 
            if(filter_var($email, FILTER_VALIDATE_EMAIL)){
                //let check that email already exist in the database 
                $e1 = pg_query($con,"select * from patient where p_email='{$email}'");                 
                $h1 = pg_query($con,"select * from doc where d_email='{$email}'");
                if((pg_num_rows($e1) >0) || (pg_num_rows($h1) >0 ) ){ //if email already exists
                    echo "$email - This Email Already Exists ";
                }else{
                    $e2 = pg_query($con ,"select * from patient where username ='{$username}' " ); // CHECK USERNAME ALREADY EXIXTS FOR OTHER USERS    
                    $h2 = pg_query($con ,"select * from doc where username ='{$username}' " ); // CHECK USERNAME ALREADY EXIXTS FOR OTHER USERS    
                    if((pg_num_rows($e1) > 0) || (pg_num_rows($h1) >0 ) ){
                        echo "$username - This username Already Exists try different ";
                    }else{                        
                        //lets check uploaded image 
                        if(isset($_FILES['image'])){//file is uploaded is in write format |||  $_FILE[] returns array with file name, type,error,file size ,tmp_name
                            $img_name=$_FILES['image']['name'];//getting user uploded image name 
                            $img_type=$_FILES['image']['type'];//getting user uploded image type
                            $tmp_name = $_FILES['image']['tmp_name'];//this is temporary name is used to save/move file in our folder
                            
                            //lets explode image and get the last extension like jpg png
                            $img_explode = explode('.',$img_name);
                            $img_ext = end($img_explode); // here we get the extension of an user uploaded img file 

                            $extensions = ['png','jpeg','jpg'];
                            if(in_array($img_ext,$extensions) === true){
                                $time = time(); // this will return us current time
                                                // we need this time because when you uploading user img to in our folder we rename user file with current time
                                                // so all the img file will have a unique name

                                // lets move the user uploaded img to our perticular folder 
                                $new_img_name = $time.$img_name;
                                if(move_uploaded_file($tmp_name , "user_image/".$new_img_name)){ // if user upload img move to our folder successfully
                                    $log_status = "offline"; // once user signed up then his status will be activenow
                                    $status = "requested";
                                    $random_id = rand(time(),10000000);//create random id for user 


                                    //insert data into table
                                    if($post == 2)  // for employee 
                                    { 
                                        
                                        $alergy = pg_escape_string($con,$_POST['alergy']);
                                        $sql2 = pg_query($con , "insert into patient (unique_id,p_fname,p_mname,p_lname,p_pno,p_gender,p_dob,p_email,p_address,p_bloodgroup,p_allergy,status,username,password,image) values({$random_id},'{$fname}','{$mname}','{$lname}',{$phone_no},'{$gender}','{$dob}','{$email}','{$address}','{$bg}','{$alergy}','{$status}','{$username}','{$password}','{$new_img_name}')");

                                        if($sql2){//if data inserted 
                                            $sql3 = pg_query($con,"select * from patient where p_email='{$email}'");
                                            if(pg_num_rows($sql3)>0)
                                            {
                                                $row = pg_fetch_assoc($sql3); // fetch all data in associative array
                                                $_SESSION['unique_id'] = $row['unique_id']; //using this session we use unique_id in other php files
                                                echo "success2";                                                
                                            }
                                        }
                                        else{
                                            echo "Something went Wrong";
                                        }
                                    }
                                    if($post == 1) // for project head 
                                    {
                                        $spec = pg_escape_string($con,$_POST['spec']);
                                        $qual = pg_escape_string($con,$_POST['qual']);
                                        $avl = pg_escape_string($con,$_POST['avl']);
                                        $type = pg_escape_string($con,$_POST['type']);
                                        $sql2 = pg_query($con , "insert into doc (unique_id,d_fname,d_mname,d_lname,d_pno,d_specification , d_qualification ,d_gender,d_dob,d_email,d_type ,d_bloodgroup,avl_date,status,username,password,image,addr) values({$random_id},'{$fname}','{$mname}','{$lname}',{$phone_no},'{$spec}','{$qual}','{$gender}','{$dob}','{$email}','{$type}','{$bg}',{$avl},'{$status}','{$username}','{$password}','{$new_img_name}','{$address}')");

                                        if($sql2){//if data inserted 
                                            $sql3 = pg_query($con,"select * from doc where d_email='{$email}'");
                                            if(pg_num_rows($sql3)>0)
                                            {
                                                $row = pg_fetch_assoc($sql3); // fetch all data in associative array
                                                $_SESSION['unique_id'] = $row['unique_id']; //using this session we use unique_id in other php files
                                                echo "success2";                                                
                                            }
                                        }
                                        else{
                                            echo "Something went Wrong";
                                        }
                                    }
                                }



                            }else{
                                echo "Please select an image file - jpeg , jpg, png";
                            }


                        }else{
                            echo "please select image";
                        }
                    }

                }

            }else{
                echo "$email - not valid Email";
            }                
        }else{
            echo "Password And Confirm password Should be same";
        }

    }else{
        echo "all fields are required";
    }

?>