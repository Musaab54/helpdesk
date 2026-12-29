const tbody = document.getElementById("rows");
const msg = document.getElementById("msg");

async function loadTickets() {
    const res = await fetch("api/tickets.php");
    const data = await res.json();

    if (!data.ok){
        location.href = login.html;
        return;
    }

    if (data.tickets.length === 0) {
        msg.textContent = "No tickets yet.";
        return;
    }

    for (const t of data.tickets) {
        const tr = document.createElement("tr");
        const cells = [t.id, t.subject, t.status, t.username, t.created_at];    
        
        for (const value of cells) {
            const td = document.createElement("td");
            td.textContent = value;
            tr.appendChild(td);
        }
        const link = document.createElement("a");
        link.href = "ticket.html?id=" + t.id;
        link.textContent = t.subject;
        tr.children[1].textContent = "";
        tr.children[1].appendChild(link);

        tbody.appendChild(tr);
    }
}
loadTickets();