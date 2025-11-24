import { formatTimestamp } from "../../utils/formatTimeStamp.js";
import { DEAFULT_PIC_PATH } from "../../config.js";

// main renderer
export const renderMessages = (messagesArray , receiverStatus ,setLastMessageTime,  toggleAiBtn , token) => {
    const chatContainer = document.querySelector(".chat-container");
    chatContainer.innerHTML = "";

    if (!messagesArray || messagesArray.length === 0) {
        chatContainer.innerHTML = "No messages yet";
        return;
    }

    messagesArray.forEach((msg, index) => {
        const messageElement = buildMessage(messagesArray , msg, index , receiverStatus , token);
        chatContainer.appendChild(messageElement);
    });

    setLastMessageTime(messagesArray);
    toggleAiBtn();
    scrollChatToBottom(chatContainer);
};

const buildMessage = (messagesArray , msg, index , receiverStatus , token) => {
    const isSentByUser = msg.sender_user_id === token.id;
    const side = isSentByUser ? "right" : "left";

    const wrapper = createMessageWrapper(side);
    const avatar = createAvatar(isSentByUser , receiverStatus , token);
    const bubbleWrapper = createBubbleWrapper(messagesArray , msg, index, isSentByUser , receiverStatus);

    if (side === "left") {
        wrapper.appendChild(avatar);
        wrapper.appendChild(bubbleWrapper);
    } else {
        wrapper.appendChild(bubbleWrapper);
        wrapper.appendChild(avatar);
    }

    return wrapper;
};

const createMessageWrapper = (side) => {
    const messageDiv = document.createElement("div");
    messageDiv.classList.add("message", side);
    return messageDiv;
};

const createAvatar = (isSentByUser , receiverStatus , token) => {
    const avatarWrapper = document.createElement("div");
    avatarWrapper.classList.add("avatar-wrapper");

    const avatar = document.createElement("img");
    avatar.classList.add("avatar");
    avatar.src = isSentByUser 
        ? (token.profile_pic ?? DEAFULT_PIC_PATH)
        : DEAFULT_PIC_PATH;

    avatarWrapper.appendChild(avatar);

    // receiver active dot
    if (!isSentByUser && receiverStatus) {
        const dot = document.createElement("span");
        dot.classList.add("active-dot");
        avatarWrapper.appendChild(dot);
    }

    return avatarWrapper;
};

const createBubbleWrapper = (messagesArray , msg, index, isSentByUser , receiverStatus) => {
    const wrapper = document.createElement("div");
    wrapper.classList.add("bubble-wrapper");

    const bubble = document.createElement("div");
    bubble.classList.add("bubble");
    bubble.textContent = msg.text;

    const timestamp = document.createElement("div");
    timestamp.classList.add("timestamp");
    timestamp.textContent = formatTimestamp(msg.created_at);

    wrapper.appendChild(bubble);
    wrapper.appendChild(timestamp);

    // message status only for last message
    if (isSentByUser && index === messagesArray.length - 1) {
        wrapper.appendChild(createMessageStatus(receiverStatus));
    }

    return wrapper;
};

const createMessageStatus = (receiverStatus) => {
    const status = document.createElement("div");
    status.classList.add("message-status");
    status.textContent = receiverStatus ? "Read" : "Delivered";
    status.style.color = receiverStatus ? "white" : "black";
    return status;
};

const scrollChatToBottom = (container) => {
    container.scrollTop = container.scrollHeight;
};
