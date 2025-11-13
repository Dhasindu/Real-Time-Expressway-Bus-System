import './bootstrap';

document.getElementById('Passwordicon').addEventListener('click', function () {
    
var passwordElement = document.getElementById('pasword');/* get password input field */
if(passwordElement.getAttribute('type')==='password'){/* check whether password filed type match with password */
    passwordElement.setAttribute('type', 'text');/* if correct it change password field type to [text] as it can be shown */
}
else{
    passwordElement.setAttribute('type', 'password');
}
this.classList.toggle('fa-eye');
this.classList.toggle('fa-eye-slash');
});


function showdiv(){
    document.getElementById('regsucess').style.display="block";
  } 
  setTimeout("showdiv()",-1);

  function hidediv(){
    document.getElementById('regsucess').style.display="none";
  }
  setTimeout("hidediv()",10000);