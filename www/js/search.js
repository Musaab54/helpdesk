const form = document.getElementById("searchForm");
const tbody = document.getElementById("rows");
const msg = document.getElementById("msg");

form.addEventListener("submit", async function (e) {
    e.preventDefault();

    const q = form.q.value;
    const res = await fetch("api/search.php?q=" + encodeURIComponent(q));
    const data = await res.json();
    tbody.innerHTML = "";
    msg.textContext = "";

    if (!data.ok) {
    location.href = "login.html";
    return;
    }

    if (data.tickets.length === 0) {
    msg.textContent = "No results.";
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
        tbody.appendChild(tr);
    }

});