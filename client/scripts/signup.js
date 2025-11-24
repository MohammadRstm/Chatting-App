import { BASE_URL } from "../config.js";
import { handleError } from "../utils/handleError.js";

// Dom
const signupBtn = document.getElementById("signupBtn");
const fullNameInput = document.getElementById("fullName");
const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");
const confirmPasswordInput = document.getElementById("confirmPassword");
const popup = document.getElementById("error-popup"); 


const onSignUp = () =>{
    signupBtn.addEventListener("click", async () => {
        const fullName = fullNameInput.value.trim();
        const email = emailInput.value.trim();
        const password = passwordInput.value.trim();
        const confirmPassword = confirmPasswordInput.value.trim();

        try{
            validateData(fullName , email , password , confirmPassword);
            const signupInfo = {
                fullName,
                email,
                password
            };

            const resutls = await axios.post(`${BASE_URL}/user/signup` , {signupInfo});
            if(resutls){
                window.location.href = "./login.html";
            }else{
                console.log("INVALID RESULTS " . resutls);
            }
        }catch(err){
            handleError(err , popup);
        }
    });

}

const validateData = (fullName ,email ,  password , confirmPassword) =>{

    if (!email || email === "") {
        emailInput.style.borderColor = "red";
        throw new Error("Eamil can't be empty");
    }

    if (!password || password === "") {
        passwordInput.style.borderColor = "red";
        throw new Error("password can't be empty");
    }

    if (!fullName || fullName === "") {
        throw new Error("Full name can't be empty");
    }

    if (password !== confirmPassword) {
        throw new Error("Confirm password is not equal to your password");
    }
}

onSignUp();

