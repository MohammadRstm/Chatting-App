import { BASE_URL } from "../config.js"
import { handleError } from "./handleError.js";

export const setUserAsOffline = async (userId , axios)=>{
    try{
        await axios.get(`${BASE_URL}/user/setAsOffline/${userId}`);
    }catch(err){
        handleError(err);
    }
}