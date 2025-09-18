const SignUpbtn = document.getElementById('signupButton')
const SignInbtn = document.getElementById('signinButton')
const signUpform = document.getElementById('cust0.SignUp')
const signInform = document.getElementById('cust0.SignIn')
const SignUpform = document.getElementById('service.SignUp')
const SignInform = document.getElementById('service.SignIn')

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




