import { BASE_URL } from "../config.js";
import { handleError } from "../utils/handleError.js";
import { checkIfLoggedIn } from "../utils/checkIfLoggedIn.js";
import { DEAFULT_PIC_PATH } from "../config.js";
import { onLogout } from "../utils/onLogout.js";
import { typeText } from "../utils/typeText.js";

//Dom
const popup = document.getElementById("error-popup"); 
const textInput = document.getElementById("textInput");
const logoutLinkElem = document.getElementById("logoutLink");
const aiModalBtnElem = document.getElementById("messageAiBtn");
const aiModalElem = document.getElementById("aiModal");
const aiSummaryBtn = document.getElementById("aiSummaryBtn");

// get token
const token = checkIfLoggedIn();


const SELECTED_USER_ID = (token.id === 1) ? 2 : 1;// for the purpose of this project we assume this is the only user we can message
const POLL_INTERVAL = 2000; // 2 seconds
// states
let messages = [];
let lastMessageTime = null;
let receiverStatus = false;

const fetchMessages = async () =>{
    try{
        const results = await axios.get(`${BASE_URL}/message/getMessages/${token.id}/${SELECTED_USER_ID}`);
        if(results){
            messages = results.data.allMessages;
            // render
            renderMessages(messages);
            setLastMessageTime();
            setRecieverStatus(results.data.receiverStatus);
            console.log(results.data)
        }else{
            console.error("FAILED TO GET MESSAGES | ". results);
        }
    }catch(err){
        handleError(err , popup);
    }
}

const saveMessage = async() =>{
    try{
        const text = textInput.value.trim();
        if (text === ""){
            throw new Error("Message can't be empty");
        }
        
        const results = await axios.post(`${BASE_URL}/message/saveMessage/${token.id}` , {
            message :{
                receiverId : SELECTED_USER_ID,
                text
            }
        }); 
        if(results){
            // render new message
            textInput.value ="";
            await fetchMessages();
        }else{
            console.error("FAILED TO SAVE MESSAGE");
        }
    }catch(err){
        handleError(err , popup);
    }
}

// long polling - 2s
const checkForNewMessages = async () =>{
    try{
        const results = await axios.post(`${BASE_URL}/message/getNewMessages/${token.id}/${SELECTED_USER_ID}` , {
            lastMessageTime
        });
        if(results && results.data.newMessages.length >= 0){
            console.log(results.data)
            messages = [...messages , ...results.data.newMessages];
            setRecieverStatus(results.data.receiverActive);
            renderMessages(messages);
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

const renderMessages = (messagesArray) => {
    const chatContainer = document.querySelector(".chat-container");
    chatContainer.innerHTML = ""; 

    if (!messagesArray || messagesArray.length === 0) {
        chatContainer.innerHTML = "No messages yet";
        return;
    }

    messagesArray.forEach((msg, index) => {
        const isSentByUser = msg.sender_user_id === token.id;
        const side = isSentByUser ? "right" : "left";

        const messageDiv = document.createElement("div");
        messageDiv.classList.add("message", side);

        const avatarWrapper = document.createElement("div");
        avatarWrapper.classList.add("avatar-wrapper");

        const avatar = document.createElement("img");
        avatar.classList.add("avatar");
        avatar.src = isSentByUser ? (token.profile_pic ?? DEAFULT_PIC_PATH) : DEAFULT_PIC_PATH;

        avatarWrapper.appendChild(avatar);

        if (!isSentByUser && receiverStatus) {
            console.log("h")
            const greenDot = document.createElement("span");
            greenDot.classList.add("active-dot"); 
            avatarWrapper.appendChild(greenDot);
        }

        const bubble = document.createElement("div");
        bubble.classList.add("bubble");
        bubble.textContent = msg.text;

        const timestamp = document.createElement("div");
        timestamp.classList.add("timestamp");
        timestamp.textContent = formatTimestamp(msg.created_at);

        const status = document.createElement("div");
        status.classList.add("message-status");

        if (isSentByUser && index === messages.length - 1) {
            status.textContent = receiverStatus ? "Read" : "Delivered";
            status.style.color = receiverStatus ? "grey" : "black";
        }

        const bubbleWrapper = document.createElement("div");
        bubbleWrapper.classList.add("bubble-wrapper");
        bubbleWrapper.appendChild(bubble);
        bubbleWrapper.appendChild(timestamp);
        if (isSentByUser && index === messages.length - 1) {
            bubbleWrapper.appendChild(status);
        }

        if (side === "left") {
            messageDiv.appendChild(avatarWrapper);
            messageDiv.appendChild(bubbleWrapper);
        } else {
            messageDiv.appendChild(bubbleWrapper);
            messageDiv.appendChild(avatarWrapper);
        }

        chatContainer.appendChild(messageDiv);
    });

    setLastMessageTime();
    toggleAiBtn();

    chatContainer.scrollTop = chatContainer.scrollHeight;
};

const  formatTimestamp = (datetime)=>{
    const date = new Date(datetime);
    return date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
}

const  setLastMessageTime = () =>{
    if (messages && messages.length > 0) {
        const lastMsg = messages[messages.length - 1];
        lastMessageTime = lastMsg.created_at;
    }
}

const setRecieverStatus = (userStatus) =>{
    if(userStatus !== null){
        receiverStatus = userStatus;
    }
}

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
        const count = Number(document.getElementById("aiMessageCount").value);

        if(count < 3){
            return handleError(new Error("Minimum is 3 messages"), popup);
        }
        if(count > messages.length){
            return handleError(new Error("Cannot exceed total messages"), popup);
        }
        // loading
        const output = document.getElementById("aiSummaryOutput");
        output.classList.remove("hidden");
        output.innerHTML = "<i>Generating summary...</i>";

        try{
            const results = await axios.get(`${BASE_URL}/message/getMessagesSummary/${token.id}/${SELECTED_USER_ID}/${count}`);
            console.log(results);
            if(results){
                output.innerHTML = "";
                typeText(output, results.data , 10);
            }else{
                console.error("FAILED TO GET AI SUMMARY");
            }
        }catch(err){
            handleError(err , popup);
        }
    });
}

const toggleAiBtn = () =>{
    if(!messages || messages.length < 3){
        aiModalBtnElem.disabled = true;
    }else{
        aiModalBtnElem.disabled = false;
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