const form = document.getElementById("form");
const msg = document.getElementById("msg");

form.addEventListener("submit", async (e) => {
  e.preventDefault();
  msg.textContent = "";

  const res = await fetch("api/register.php", {
    method: "POST",
    body: new FormData(form)
  });
  const data = await res.json();

  if (data.ok) {
    location.href = "login.html?registered=1";
  } else {
    msg.textContent = data.error;
  }
});
