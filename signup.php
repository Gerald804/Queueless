<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Signin / Signup</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://kit.fontawesome.com/2a0494ff6e.js" crossorigin="anonymous"></script>
    <style>
        .form-cred { display: none; }   /* hide all forms by default */
        .form-cred.active { display: block; } /* show only active */
    </style>
</head>
<body>
    <section id="header">
        <ul id="navbar">
            <li><a href="Home.php">Home</a></li>
            <li><a class="active" href="signup.php">Login</a></li>
        </ul>
    </section>

    <!-- SIGN IN FORM (default visible) -->
    <div class="credentials-SignIn">
        <div class="form-cred active" id="signinForm">
            <h1>Sign In</h1>
            <form method="post" action="register.php">
                <div class="Input-cred">
                    <div class="Input-credentials">
                        <i class="fa-solid fa-envelope"></i>
                        <input name="email" type="email" placeholder="Email" required>
                    </div>
                    <div class="Input-credentials">
                        <i class="fa-solid fa-lock"></i>
                        <input name="password" type="password" placeholder="Password" required>
                    </div>
                </div>
                <input type="submit" class="btn" value="Sign In" name="signIn">
            </form>
            <br>
            <br>

            <div class="links">
                <p>Don’t Have An Account?</p>
                <button id="showSignup">Sign Up</button>
            </div>
        </div>
    </div>

    <!-- SIGN UP FORM (hidden initially) -->
    <div class="credentials-SignUp">
        <div class="form-cred" id="signupForm">
            <h1>Sign Up</h1>
            <form method="post" action="register.php">
                <div class="Input-cred">
                    <div class="Input-credentials">
                        <i class="fa-solid fa-user"></i>
                        <input name="name" type="text" placeholder="Name" required>
                    </div>
                    <div class="Input-credentials">
                        <i class="fa-solid fa-envelope"></i>
                        <input name="email" type="email" placeholder="Email" required>
                    </div>
                    <div class="Input-credentials">
                        <i class="fa-solid fa-house"></i>
                        <input name="areaofresidence" type="text" placeholder="County of choice" required>
                    </div>
                    <div class="Input-credentials">
                        <i class="fa-solid fa-phone"></i>
                        <input name="phone" type="text" placeholder="Telephone No" required>
                    </div>
                    <div class="Input-credentials">
                        <i class="fa-solid fa-lock"></i>
                        <input name="password" type="password" placeholder="Password" required>
                    </div>
                </div>
                <br>
                <br>
                <br>
                <br>
                <input type="submit" class="btn" value="Sign Up" name="signUp">
            </form>
            <br>
            <br>

            <div class="links">
                <p>Already Have An Account?</p>
                <input type="submit" class="btn" value="Sign In" name ="signIn" >
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
