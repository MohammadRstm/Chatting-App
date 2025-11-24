// config
import { POLL_INTERVAL} from "../../config.js";

// rendering
import { renderMessages } from "./render.js";

// utils
import { handleError } from "../../utils/handleError.js";
import { checkIfLoggedIn } from "../../utils/checkIfLoggedIn.js";
import { onLogout } from "../../utils/onLogout.js";
import { typeText } from "../../utils/typeText.js";

// apis/messages
import { MessageAPI } from "../apis/message.js";

//Dom
const popup = document.getElementById("error-popup"); 
const textInput = document.getElementById("textInput");
const logoutLinkElem = document.getElementById("logoutLink");
const aiModalBtnElem = document.getElementById("messageAiBtn");
const aiModalElem = document.getElementById("aiModal");
const aiSummaryBtn = document.getElementById("aiSummaryBtn");

// get token
const token = checkIfLoggedIn();

// constants 
const SELECTED_USER_ID = (token.id === 1) ? 2 : 1;// for the purpose of this project we assume this is the only user we can message


// states
let messages = [];
let lastMessageTime = null;
let receiverStatus = false;

// get messages
const fetchMessages = async () =>{
    try{ 
        const results = await MessageAPI.getAll(token.id , SELECTED_USER_ID);
        if(results){
            messages = results.data.allMessages;
            // render
            setRecieverStatus(results.data.receiverStatus , receiverStatus);
            setLastMessageTime(messages);
            renderMessages(
                messages ,
                receiverStatus ,
                setLastMessageTime,
                toggleAiBtn,
                token
            );
        }else{
            console.error("FAILED TO GET MESSAGES | "+ results);
        }
    }catch(err){
        handleError(err , popup);
    }
}

// save messages
const saveMessage = async() =>{
    try{
        const message = prepareMessage();
        const results = await MessageAPI.send(token.id , message);
        if(results){
            // update messages
            textInput.value ="";
            await fetchMessages();
        }else{
            console.error("FAILED TO SAVE MESSAGE "+ results);
        }
    }catch(err){
        handleError(err , popup);
    }
}

const prepareMessage = () =>{
    const text = textInput.value.trim();
    if (text === ""){
        throw new Error("Message can't be empty");
    }

    const message = {
        receiverId : SELECTED_USER_ID,
        text
    };

    return message;
}

// long polling - 2s
const checkForNewMessages = async () =>{
    try{
        const results = await MessageAPI.getNew(token.id , SELECTED_USER_ID , lastMessageTime);
        if(results && results.data.newMessages.length >= 0){
            updateStates(results.data)
            renderMessages(
                messages ,
                receiverStatus ,
                setLastMessageTime,
                toggleAiBtn,
                token
            );
        }else if(results === null){
            console.error("FAILED TO GET NEW MESSAGE(S)" + results);
        }
    }catch(err){
        handleError(err, popup);
    }finally{
        setTimeout(checkForNewMessages , POLL_INTERVAL);
    }
}

const mountSendBtn = () =>{
    document.getElementById("sendBtn").addEventListener("click" , async() =>{
        await saveMessage();
    });
}

const updateStates = (data) =>{
    setMessages(data.newMessages);
    setRecieverStatus(data.receiverActive);
}

// Ai Summary Feature
const onAiSummary = () =>{
    aiModalBtnElem.addEventListener('click' , async () =>{

        const input = document.getElementById("aiMessageCount");
        input.max = messages.length;  
        input.value = 3;

        aiModalElem.classList.remove("hidden");
        aiBtnClick();// mount the button click for summary

        document.getElementById("aiModalClose").addEventListener("click", () => {
            aiModalElem.classList.add("hidden");
        });
    });
}

const aiBtnClick = () =>{
    aiSummaryBtn.addEventListener("click" , async() =>{

        const output = startLoading();
        const count = getCount();
        try{
            const results = await MessageAPI.getMessagesAiSummary(token.id , SELECTED_USER_ID , count);
            if(results){
                renderAiSummary(output);
            }else{
                console.error("FAILED TO GET AI SUMMARY");
            }
        }catch(err){
            handleError(err , popup);
        }
    });
}

const getCount = () =>{
    const count = Number(document.getElementById("aiMessageCount").value);

    if(count < 3){
        return handleError(new Error("Minimum is 3 messages"), popup);
    }
    if(count > messages.length){
        return handleError(new Error("Cannot exceed total messages"), popup);
    }
}

const startLoading = () =>{
    const output = document.getElementById("aiSummaryOutput");
    output.classList.remove("hidden");
    output.innerHTML = "<i>Generating summary...</i>";
}

const renderAiSummary = (output) =>{
    output.innerHTML = "";
    typeText(output, results.data , 10);
} 

const toggleAiBtn = () =>{
    if(!messages || messages.length < 3){
        aiModalBtnElem.disabled = true;
    }else{
        aiModalBtnElem.disabled = false;
    }
}

// setters 
const  setLastMessageTime = (messagesArray) =>{
    if (messagesArray && messagesArray.length > 0) {
        const lastMsg = messagesArray[messagesArray.length - 1];
        lastMessageTime = lastMsg.created_at;
    }
}

const setMessages = (newMessages) =>{
    messages = [...messages , ...newMessages];
}

const setRecieverStatus = (userStatus) =>{
    if(userStatus !== null){
        receiverStatus = userStatus;
    }
}


const onInit = async () => {
    await fetchMessages();
    mountSendBtn();
    onLogout(logoutLinkElem , token.id, axios);
    onAiSummary();
    await checkForNewMessages();
}

onInit();