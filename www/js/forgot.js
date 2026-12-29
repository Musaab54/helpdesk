const form = document.getElementById("forgotForm");
const msg = document.getElementById("msg");

form.addEventListener("submit", async function (e) {
  e.preventDefault();

  const res = await fetch ("api/forgot.php?username=" + encodeURIComponent(form.username.value));
  const data = await res.json();

  if (data.ok){
    const link = "reset.html?token=" + data.token;
    msg.innerHTML = 'Reset link: <a href="' + link + '">' + link + '</a>';
  } else {
    msg.textContent = data.error;
    
  }
}); 