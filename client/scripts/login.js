import { BASE_URL } from "../config.js";
import { handleError } from "../utils/handleError.js";

// Dom 
const emailInput = document.getElementById('email');
const passwordInput = document.getElementById('password');
const loginBtn = document.getElementById("loginBtn");
const popup = document.getElementById("error-popup"); 

const onLogIn = () =>{
    loginBtn.addEventListener("click",async () => {
        const email = emailInput.value.trim();
        const password = passwordInput.value.trim();
        try{
            validateData(email , password); 

            const loginData = {
                email,
                password
            };

            const results = await axios.post(`${BASE_URL}/user/login` , {loginInfo : loginData});
            if(results){
                const token = results.data;
                localStorage.setItem("token" , JSON.stringify(token));
                window.location.href = "../index.html";
            }else{
                console.log("FAILED TO GET RESULTS |". results);
            }
        }catch(err){
            handleError(err , popup);
        }
    });
}

const validateData = (email , password) =>{
    if (!email || email === "") {
        emailInput.style.borderColor = "red";
        throw new Error("Eamil can't be empty");
    }

    if (!password || password === "") {
        passwordInput.style.borderColor = "red";
        throw new Error("password can't be empty");
    }
}

// init
onLogIn();



