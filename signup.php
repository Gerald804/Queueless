<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content ="IE=edge">
        <title>Signup/Signin</title>
        <link rel = "stylesheet" href="style.css">
        <link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
        <script src="https://kit.fontawesome.com/2a0494ff6e.js" crossorigin="anonymous"></script>
    </head>
    <body>
        <section id ="header">
            <a href="#"></a>
            <div>
            <ul id="navbar">
                <li><a href ="Home.php">Home</a></li>
                <li><a class="active" href ="user.php">Signup</a></li>
            </ul>
   
            </div>
          </section>
        <div class="credentials-SignUp">
           <div class="form-cred" id = "cust0.SignUp" style = "display:none;">
            <h1 id="Title"> Sign Up</h1>
                <form method="post" action="registercustomer.php">
                    
                <div class="Input-cred">

                    <div class = "Input-credentials" id="NameField">
                        <i class="fa-solid fa-user"></i>
                        <input  id="name" name="Name_C" type="text"  placeholder="Name" required >
                      <div class = "error"></div>
                </div>  

                    <div class = "Input-credentials">
                        <i class="fa-solid fa-envelope"></i>
                        <input name="Email_C" type="email"  placeholder="Email" required >
                        <div class = "error"></div>
                      </div> 
                    <div class = "Input-credentials">
                    <i class="fa-solid fa-house"></i>
                     <input  name="AreaOfResidence_C" type="text"  placeholder="Area of residence"required>
                     <div class = "error"></div>
                   </div>
                   <div class = "Input-credentials">
                   <i class="fa-solid fa-phone"></i>
                     <input  name="Telephone_C" type="varchar"  placeholder="Telephone No"required>
                     <div class = "error"></div>
                   </div>  
                      <div class = "Input-credentials">
                        <i class="fa-solid fa-lock"></i>
                        <input name="Password_C" type="password"  placeholder="Password"required>
                        <div class = "error"></div>
                      </div> 

                 </div>
                 <br>
                 <br>
                 <br>
                 <input type="submit" class="btn" value="Sign Up" name="signUpCust">
    
                </form>
                <div class="links">
                <p>Already Have An Account</p>
                <div class = "bt-n">
                    <button id="signinButton"> Sign In</button>
                </div>
                </div>
             </div>
       </div>

       <div class="credentials-SignIn" >
        <div class="form-cred" id = "cust0.SignIn">
         <h1 id="Title"> Sign In</h1>
             <form  method="post" action="registercustomer.php">
                
            <div class="Input-cred"> 

                 <div class = "Input-credentials">
                     <i class="fa-solid fa-envelope"></i>
                     <input  id="email" name="Email_C" type="email"  placeholder="Email" required >
                     <div class = "error"></div>
                   </div>
                 <div class = "Input-credentials">
                     <i class="fa-solid fa-lock"></i>
                     <input  id="password" name="Password_C" type="password"  placeholder="Password"required>
                     <div class = "error"></div>
                   </div>  

              </div>
        
              <input type="submit" class="btn" value="Sign In" name="signInCust">
        
             </form>
             <div class="links">
             <p>Dont Have An Account</p>
             <div class = "bt-n">
             <button id="signupButton">Sign Up</button>
             </div>
             </div>
          </div>
    </div>
  


<script src="script.js"></script>
    </body>
</html>