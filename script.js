const SignUpbtn = document.getElementById('signupButton')
const SignInbtn = document.getElementById('signinButton')
const signinForm = document.getElementById('signinForm');
const signupForm = document.getElementById('signupForm');
const showSignup = document.getElementById('showSignup');
const showSignin = document.getElementById('showSignin');


showSignup.addEventListener('click', () => {
            signinForm.classList.remove('active');
            signupForm.classList.add('active');
        });

        // Show signin form
        showSignin.addEventListener('click', () => {
            signupForm.classList.remove('active');
            signinForm.classList.add('active');
        });
        
SignUpbtn.addEventListener('click', function(){
    signInform.style.display = "none";  
    signUpform.style.display = "block";
      
})
SignInbtn.addEventListener('click', function(){
    signInform.style.display = "block";
    signUpform.style.display = "none";
    
    
})

SignUpbtn.addEventListener('click', function(){
    SignUpform.style.display = "block";
    SignInform.style.display = "none";
})
SignInbtn.addEventListener('click', function(){
    SignInform.style.display = "block";
    SignUpform.style.display = "none";
}
)

var isValidEmail = email => {
    const re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(String(email).toLowerCase());
}




