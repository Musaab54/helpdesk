const statusText = document.getElementById("statusText");
const guestBox = document.getElementById("guestBox");
const userBox = document.getElementById("userBox");

async function loadMe() {
    const res = await fetch("api/me.php");
    const me = await res.json();
    
    if (me.logged_in){
        statusText.textContent = "Hello, " + me.username + " (" + me.role + ")";
        userBox.hidden = false;
    } else {
        statusText.textContent = "You are not logged in.";
        guestBox.hidden = false;
    }
}

document.getElementById("logoutBtn").addEventListener("click", async () => {
    await fetch("api/logout.php", { method: "POST"});
    location.href = "login.html";
})
loadMe();