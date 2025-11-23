export function handleError(err){
    if(err.response && err.response.data && err.response.data.error){
        alert("Server error, please try again , " + err.response.data.error);
        console.error(err.response.data.error);
    }else{
        alert("Network error, please try again later");
        console.error(err);
    }
}