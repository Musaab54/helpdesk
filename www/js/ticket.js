const msg = document.getElementById("msg");
const id = new URLSearchParams(location.search).get("id");
const repliesBox = document.getElementById("replies");
const replyForm = document.getElementById("replyForm");
const filesList = document.getElementById("files");
const uploadForm = document.getElementById("uploadForm");

async function loadTicket() {
    const res = await fetch("api/ticket.php?id=" + encodeURIComponent(id));
    const data = await res.json();


    if (!data.ok) {
        if (data.error === "Not logged in") {
            location.href = "login.html";
        } else {
            msg.textContent = data.error;
        }
        return;
    }

    const t = data.ticket;
    document.getElementById("subject").textContent = "#" + t.id + " " + t.subject;
    document.getElementById("info").textContent = "Owner: " + t.username + " | Status: " + t.status + " | " + t.created_at;
    document.getElementById("body").textContent = t.body;
    loadReplies();
    loadFiles();
}

async function loadReplies() {
  const res = await fetch("api/replies.php?ticket_id=" + encodeURIComponent(id));
  const data = await res.json();

  repliesBox.innerHTML = "";

  for (const r of data.replies) {
    const div = document.createElement("div");
    div.innerHTML = "<b>" + r.username + "</b> (" + r.role + "): " + r.message;
    repliesBox.appendChild(div);
  }
}

replyForm.addEventListener("submit", async function (e) {
  e.preventDefault();

  const fd = new FormData(replyForm);
  fd.append("ticket_id", id);

  const res = await fetch("api/add_reply.php", { method: "POST", body: fd });
  const data = await res.json();
  
  if (data.ok) {
    replyForm.reset();
    msg.textContent = "";
    loadReplies();
  } else {
    msg.textContent = data.error;
  }
});

async function loadFiles() {
  const res = await fetch("api/attachments.php?ticket_id=" + encodeURIComponent(id));
  const data = await res.json();

  filesList.innerHTML = "";

  for (const f of data.files) {
    const li = document.createElement("li");
    const a = document.createElement("a");
    a.href = "uploads/" + f.filename;
    a.textContent = f.original_name;
    li.appendChild(a);
    filesList.appendChild(li);
  }
}

uploadForm.addEventListener("submit", async function (e) {
  e.preventDefault();

  const fd = new FormData(uploadForm);
  fd.append("ticket_id", id);

  const res = await fetch("api/upload.php", { method: "POST", body: fd });
  const data = await res.json();

  if (data.ok) {
    uploadForm.reset();
    msg.textContent = "";
    loadFiles();
  } else {
    msg.textContent = data.error;
  }

});
loadTicket();