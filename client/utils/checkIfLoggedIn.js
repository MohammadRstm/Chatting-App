export function checkIfLoggedIn(){
    const token = JSON.parse(localStorage.getItem("token"));
    if(!token){
        window.location.href="http://localhost/Chat-App/client/pages/login.html";
    }else{
        return token;
    }
}