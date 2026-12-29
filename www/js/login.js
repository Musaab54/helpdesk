const form = document.getElementById("form");
const msg = document.getElementById("msg");

if (new URLSearchParams(location.search).has("registered")) {
  msg.style.color = "green";
  msg.textContent = "Account created. Please log in.";
}

form.addEventListener("submit", async (e) => {
  e.preventDefault();
  msg.style.color = "red";
  msg.textContent = "";

  const res = await fetch("api/login.php", {
    method: "POST",
    body: new FormData(form)
  });
  const data = await res.json();

  if (data.ok) {
    location.href = "index.html";
  } else {
    msg.textContent = data.error;
  }
});