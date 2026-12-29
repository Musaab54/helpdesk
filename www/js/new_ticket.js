const form = document.getElementById("ticketForm");
const msg = document.getElementById("msg");

form.addEventListener("submit", async function (e) {
    e.preventDefault();

    const res = await fetch("api/new_ticket.php", {
        method: "POST",
        body: new FormData(form)
    });
    const data = await res.json();

    if (data.ok) {
        location.href = "tickets.html";
    } else {
        msg.textContent = data.error;
    }
});