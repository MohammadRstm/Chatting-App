import { BASE_URL } from "../config.js";
import { handleError } from "../utils/handleError.js";
import { checkIfLoggedIn } from "../utils/checkIfLoggedIn.js";
import { DEAFULT_PIC_PATH } from "../config.js";
import { onLogout } from "../utils/onLogout.js";

//Dom
const popup = document.getElementById("error-popup"); 
const textInput = document.getElementById("textInput");
const logoutLinkElem = document.getElementById("logoutLink");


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
    chatContainer.innerHTML = ""; // Clear chat before rendering

    if (!messagesArray || messagesArray.length === 0) {
        chatContainer.innerHTML = "No messages yet";
        return;
    }

    messagesArray.forEach((msg, index) => {
        const isSentByUser = msg.sender_user_id === token.id;
        const side = isSentByUser ? "right" : "left";

        // Main message wrapper
        const messageDiv = document.createElement("div");
        messageDiv.classList.add("message", side);

        // Avatar
        const avatarWrapper = document.createElement("div");
        avatarWrapper.classList.add("avatar-wrapper");

        const avatar = document.createElement("img");
        avatar.classList.add("avatar");
        avatar.src = isSentByUser ? (token.profile_pic ?? DEAFULT_PIC_PATH) : DEAFULT_PIC_PATH;

        avatarWrapper.appendChild(avatar);

        // Add green dot if receiver is active and this is the left message (receiver)
        if (!isSentByUser && receiverStatus) {
            console.log("h")
            const greenDot = document.createElement("span");
            greenDot.classList.add("active-dot"); // style this as green circle with CSS
            avatarWrapper.appendChild(greenDot);
        }

        // Text bubble
        const bubble = document.createElement("div");
        bubble.classList.add("bubble");
        bubble.textContent = msg.text;

        // Timestamp
        const timestamp = document.createElement("div");
        timestamp.classList.add("timestamp");
        timestamp.textContent = formatTimestamp(msg.created_at);

        // Status (Read/Delivered) for last message sent by user
        const status = document.createElement("div");
        status.classList.add("message-status");

        if (isSentByUser && index === messages.length - 1) {
            status.textContent = receiverStatus ? "Read" : "Delivered";
            status.style.color = receiverStatus ? "grey" : "black";
        }

        // Bubble + timestamp + status wrapper
        const bubbleWrapper = document.createElement("div");
        bubbleWrapper.classList.add("bubble-wrapper");
        bubbleWrapper.appendChild(bubble);
        bubbleWrapper.appendChild(timestamp);
        if (isSentByUser && index === messages.length - 1) {
            bubbleWrapper.appendChild(status);
        }

        // Append in order depending on side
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

    // Auto-scroll to bottom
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

const onInit = async () => {
    await fetchMessages();
    mountSendBtn();
    onLogout(logoutLinkElem , token.id, axios);
    await checkForNewMessages();
}

onInit();