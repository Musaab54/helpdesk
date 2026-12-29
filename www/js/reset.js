const form = document.getElementById("resetForm");
const msg = document.getElementById("msg");
const token = new URLSearchParams(location.search).get("token");

form.addEventListener("submit", async function (e) {
   e.preventDefault();
   
   const fd = new FormData(form);
   fd.append("token", token);

   const res = await fetch("api/reset.php", {
    method: "POST",
    body: fd });
    const data = await res.json();

    if (data.ok) {
    msg.style.color = "green";
    msg.textContent = "Password changed. You can log in now.";
    setTimeout(() => {
        location.href = "login.html";
    }, 200);
    } else {
    msg.style.color = "red";
    msg.textContent = data.error;
    }
});
