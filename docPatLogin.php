<?php
    include_once "php/config.php";
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN AND REGISTRATION PAGE</title>    
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <link rel="stylesheet" href="css/c1.css?v=<?php echo time(); ?>">
</head>
<body>
    
    <div class="wrapper "> 
        <div class="form-box login">
            <form action="#" enctype="multipart/form-data">
                <h1>Login</h1>
                <div class="input-box">
                    <select id="job_role1" name="job_role1" rquired>
                        <option class="opt" value="">Select Role</option>
                        <option class="opt" value="1">DOCTOR</option>
                        <option class="opt" value="2">PATIENT</option>
                    </select>  
                </div>
                <div class="input-box">
                        <input type="text" name="uname" placeholder="UserName" equired>
                        <ion-icon name="person-outline"></ion-icon> 
                    </div>
                    <div class="input-box">
                        <input type="text" name="pass" placeholder="password" equired>
                        <ion-icon name="lock-closed-outline"></ion-icon> 
                    </div>
                <div class="button1">
                <button type="submit" class="btn">LOGIN</button> 
                </  div>
            </form>
        </div>

        
    </div>
    <script >
        console.log("hellllo");

        const form1 = document.querySelector(".login form");
        const continueBtn1  = form1.querySelector(".button1 button");

        form1.onsubmit = (e) =>{
            e.preventDefault(); // use 1 : prevent form from submitting
        }

        continueBtn1.addEventListener('click',()=>{
            // start of AJAX
            let xhr = new XMLHttpRequest();
            xhr.open("POST","php/login.php",true);
            xhr.onload =()=>{
                if(xhr.readyState === XMLHttpRequest.DONE){
                    if(xhr.status === 200){
                        let data = xhr.response;
                        //console.log(data); // print data from other file 
                        if(data == "success1"){
                            location.href="d1.php";
                        }
                        else if(data == "success2"){
                            location.href="p1.php";
                            //alert(data+"33");
                        }
                        else if(data == "forbid"){
                            alert("LET ADMIN ACCEPT YOU");
                            location.href="docPatLogin.php" ;
                        }
                        else{
                            alert(data);                   
                        } 
                    }
                }
            }

            // we have to send the form data through ajax to php
            let formData = new FormData(form1); // creating new formdata object
            xhr.send(formData); // sending the form data to php
        });


    </script>
</body>
</html>