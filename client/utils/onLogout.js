import { setUserAsOffline } from "./setUserAsOffline.js";

export const onLogout = (logoutLinkElem , userId , axios)=>{
    logoutLinkElem.addEventListener("click" , async () =>{
        localStorage.clear();
        await setUserAsOffline(userId , axios);
    })
}