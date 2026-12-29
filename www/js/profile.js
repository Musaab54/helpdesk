const form = document.getElementById("profileForm");
const msg = document.getElementById("msg");

async function loadProfile() {
  const res = await fetch("api/profile.php");
  const data = await res.json();

  if (!data.ok) {
    location.href = "login.html";
    return;
  }
  document.getElementById("username").textContent = data.user.username;
  document.getElementById("role").textContent = data.user.role;
  form.full_name.value = data.user.full_name;
  form.email.value = data.user.email;
}

form.addEventListener("submit", async function (e) {
  e.preventDefault();

  const res = await fetch("api/profile.php",{
    method: "POST",
    body: new FormData(form)
  });
  const data = await res.json();
  if (data.ok) {
    msg.style.color = "green";
    msg.textContent = "Saved.";
    loadProfile();
  } else {
    msg.style.color = "red";
    msg.textContent = data.error;
  }
  });
  loadProfile();