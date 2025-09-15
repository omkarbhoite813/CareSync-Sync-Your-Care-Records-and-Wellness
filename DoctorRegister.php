<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PATIENT REGISTER</title>

    <style>
        body{
            background:url('css/img/img1.jpg') no-repeat;
            background-position: center;
            background-size: cover;
            height: 70vh;
        }
        .container h3{
            margin-top: 0;
            text-align: center;
            font-weight: 300;
            font-size: 30px;
        }
        .container{
            background: transparent;
            border: 2px solid rgba(255, 239, 146, 0.4);
            backdrop-filter: blur(30px);
            padding: 5vh 10vh;
            margin: 15vh 10vh;
            width: 50%;
            justify-content: center;
            justify-self: center;
            display: flex;
            border-radius: 30px;
        }
        .container button{
            margin: 10px;
            padding: 20px;
            border-radius: 10px;
            background: rgb(255, 198, 198);
            transition: .5s;
        }
        .container button:hover{
            background: rgb(255, 123, 123);
        }

        input {
            width: 20vh;
            margin: 10px;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid black;
        }
        select{
            width: 24vh;
            margin: 10px;
            padding: 20px;
            border-radius: 10px;
        }

        .fl{
            display: flex;
        }
        .fl div{
            margin: 10px;
            padding: 10px 0 0 0 ;
            background: white;
            border-radius: 13px;
            border: 1px solid black;
        }
        .fl label{
            padding-left: 30px;
        }
        .fl input{
            margin: 10px;
            padding: 10px;
        }
    </style>

</head>
<body>
    <div class="container">
        <form action="#" enctype="multipart/form-data">
            <h3>DOCTOR REGISTRATION</h3>
            <div>
                <input type="text" name="fname" placeholder="First Name">
                <input type="text" name="mname" placeholder="Middle Name">
                <input type="text" name="lname" placeholder="Last Name">
            </div>
            <div>
                <input type="number" name="p_no" placeholder="Phone Number">
                <select name="gender" id="gender">
                    <option value="">SELECT GENDER</option>
                    <option value="MALE">MALE</option>
                    <option value="FEMALE">FEMALE</option>
                    <option value="OTHER">OTHER</option>
                </select>
                <select name="bg" id="bg">
                    <option value="">SELECT BLOOD GROUP</option>
                    <option value="O-">O-</option>
                    <option value="O+">O+</option>
                    <option value="A-">A-</option>
                    <option value="A+">A+</option>
                    <option value="B-">B-</option>
                    <option value="B+">B+</option>
                    <option value="AB-">AB-</option>
                    <option value="AB+">AB+</option>
                </select>
            </div>
            <div>
                <input type="text" name="spec" placeholder="Enter Specilization">
                <select name="qual" id="gender">
                    <option value="q">SELECT QUALIFICATION</option>
                    <option value=" MBBS"> MBBS</option>
                    <option value="Bachelor of Dental Surgery">Bachelor of Dental Surgery</option>
                    <option value="Bachelor of Ayurvedic Medicine and Surgery">Bachelor of Ayurvedic Medicine and Surgery</option>
                    
                </select>
                <select name="type" id="bg">
                    <option value="">SELECT TYPE</option>
                    <option value="LAB">LAB</option>
                    <option value="Surgeon">Surgeon</option>
                    <option value=" Paramedic"> Paramedic</option>
                    <option value="Dentist">Dentist</option>
                    <option value="Allergists">Allergists</option>
                </select>
            </div>
            <div>
                <input type="text" name="avl" placeholder="AVAILABLE format:SMTWTFS">
                <input type="mail" name="email" placeholder="Enter mail">
                <input type="text" name="addr" placeholder="Enter the Address">
            </div>
            <div class="fl">
                <div>
                <label for="dob">Date Of Birth</label><br>
                <input type="date" name="dob" placeholder="Enter alergy If any">
                </div>
                <div><label for="img">User Image</label><br>
                <input type="file" name="image" id="img" placeholder="Enter mail">
                </div>
            </div>
            <div>
                <input type="text" name="uname" placeholder="Enter User name">
                <input type="password" name="pass" placeholder="Enter Password">
                <input type="password" name="cpass" placeholder="Enter Confirm Password">
            </div>
            <input type="hidden" value="1" name="post">
            <button >REGISTER</button>
        </form>
    </div>

    <script>
        
        const form2 = document.querySelector(".container form");
            const continueBtn2  = form2.querySelector(".container button");

            form2.onsubmit = (e) =>{
                e.preventDefault(); // use 1 : prevent form from submitting
            }

            continueBtn2.addEventListener('click',()=>{
                
                // start of AJAX
                let xhr = new XMLHttpRequest();
                xhr.open("POST","php/signup.php",true);
                xhr.onload =()=>{
                    if(xhr.readyState === XMLHttpRequest.DONE){
                        if(xhr.status === 200){
                            let data = xhr.response;
                            console.log(data);
                            if(data == "succes2"){
                                //location.href="ready.html";
                                alert(date);
                            }
                            else if(data == "success"){
                                location.href="ready.html";
                            }
                            else{
                                alert(data);                   
                            }
                        }
                    }
                }

                // we have to send the form data through ajax to php
                let formData = new FormData(form2); // creating new formdata object
                xhr.send(formData); // sending the form data to php
            });


    </script>

</body>
</html>