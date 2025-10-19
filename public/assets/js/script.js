let errorMsg = document.getElementById("errorMsg");
let successMsg = document.getElementById("successMsg");

setTimeout(() => {
    if (errorMsg) {
        errorMsg.style.display = "none";
    }
    if (successMsg) {
        successMsg.style.display = "none";
    }
}, 3000);
