import { BASE_URL } from "../../config.js";

export const MessageAPI = {
    getAll: (uid, to) =>
        axios.get(`${BASE_URL}/message/getMessages/${uid}/${to}`),

    getNew: (uid, to, lastMessageTime) =>
        axios.post(`${BASE_URL}/message/getNewMessages/${uid}/${to}`,  {lastMessageTime}),

    send: (uid, payload) =>
        axios.post(`${BASE_URL}/message/saveMessage/${uid}`, {message : payload }),

    getMessagesAiSummary : (uid , to ,count) =>
        axios.get(`${BASE_URL}/message/getMessagesSummary/${uid}/${to}/${count}`)

};
