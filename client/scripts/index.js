import { BASE_URL } from "../config.js";
import { handleError } from "../utils/handleError.js";
import { checkIfLoggedIn } from "../utils/checkIfLoggedIn.js";
import { DEAFULT_PIC_PATH } from "../config.js";

//Dom
const popup = document.getElementById("error-popup"); 
const textInput = document.getElementById("textInput");


// get token
const token = checkIfLoggedIn();


const SELECTED_USER_ID = (token.id === 1) ? 2 : 1;// for the purpose of this project we assume this is the only user we can message
const POLL_INTERVAL = 2000; // 2 seconds
// states
let messages = [];
let lastMessageTime = null;

const fetchMessages = async () =>{
    try{
        const results = await axios.get(`${BASE_URL}/message/getMessages/${token.id}/${SELECTED_USER_ID}`);
        if(results){
            messages = results.data;
            // render
            renderMessages(token.id , messages);
            setLastMessageTime();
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
        if(results && results.data.length){
            messages = [...messages , ...results.data];
            // re-render
            renderMessages(token.id , messages);
        }else if(results === null){
            console.log(results)
            console.error("FAILED TO GET NEW MESSAGE(S)");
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


function renderMessages(currentUserId , messagesArray) {
    const chatContainer = document.querySelector(".chat-container");
    chatContainer.innerHTML = ""; // Clear chat before rendering

    messagesArray.forEach(msg => {
        const isSentByUser = msg.sender_user_id === currentUserId;
        const side = isSentByUser ? "right" : "left";

        // Main message wrapper
        const messageDiv = document.createElement("div");
        messageDiv.classList.add("message", side);

        // Avatar
        const avatar = document.createElement("img");
        avatar.classList.add("avatar");
        avatar.src = isSentByUser ? (token.profile_pic ?? DEAFULT_PIC_PATH) : DEAFULT_PIC_PATH; // replace with your dynamic avatar

        // Text bubble
        const bubble = document.createElement("div");
        bubble.classList.add("bubble");
        bubble.textContent = msg.text;

        // Timestamp
        const timestamp = document.createElement("div");
        timestamp.classList.add("timestamp");
        timestamp.textContent = formatTimestamp(msg.created_at);

        // Bubble + timestamp wrapper
        const bubbleWrapper = document.createElement("div");
        bubbleWrapper.classList.add("bubble-wrapper");
        bubbleWrapper.appendChild(bubble);
        bubbleWrapper.appendChild(timestamp);

        // Append: different order depending on side
        if (side === "left") {
            messageDiv.appendChild(avatar);
            messageDiv.appendChild(bubbleWrapper);
        } else {
            messageDiv.appendChild(bubbleWrapper);
            messageDiv.appendChild(avatar);
        }

        chatContainer.appendChild(messageDiv);
    });

    setLastMessageTime();

    // Auto-scroll to bottom
    chatContainer.scrollTop = chatContainer.scrollHeight;
}


function formatTimestamp(datetime){
    const date = new Date(datetime);
    return date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
}

function setLastMessageTime(){
    if (messages && messages.length > 0) {
        const lastMsg = messages[messages.length - 1];
        lastMessageTime = lastMsg.created_at;
    }
}



const onInit = async () => {
    await fetchMessages();
    mountSendBtn();
    await checkForNewMessages();
}

onInit();