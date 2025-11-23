export function handleError(err, popUpElem) {
    let message = "Unknown error occurred";

    if (err instanceof Error && !err.response) {// ==> client side validation 
        message = err.message;
    }else if (err.response && err.response.data && err.response.data.error) {// ==> server side
        message = err.response.data.error;
        console.error("SERVER ERROR:", err.response.data.error);
    }else {
        message = "Network error, please try again later";
        console.error(err);
    }

    popUpElem.innerText = message;
    popUpElem.classList.remove("hidden");
    popUpElem.classList.add("show");

    setTimeout(() => {
        popUpElem.classList.remove("show");
        setTimeout(() => popUpElem.classList.add("hidden"), 300);
    }, 3000);
}
