function validateLogin(){

let username = document.getElementById("username").value.trim();
let password = document.getElementById("password").value.trim();

if(username === ""){
alert("Please enter username");
return false;
}

if(password === ""){
alert("Please enter password");
return false;
}

return true;

}