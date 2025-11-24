export const typeText = (element, text, speed) => {
    let i = 0;
    element.innerHTML = '';
    
    const timer = setInterval(() => {
        if (i <= text.length) {
            element.innerHTML = text.slice(0, i); // write the whole substring (write <br> immediatly)
            i++;
        } else {
            clearInterval(timer);
        }
    }, speed);
}

