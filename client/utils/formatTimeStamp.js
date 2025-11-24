export const  formatTimestamp = (datetime)=>{
    const date = new Date(datetime);
    return date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
}