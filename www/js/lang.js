async function setLang(lang) {
    const res = await fetch("api/lang.php?lang=" + encodeURIComponent(lang));
    const data = await res.json();
    document.getElementById("welcome").textContent = data.strings.welcome;
    document.getElementById("tagline").textContent = data.strings.tagline;
}

setLang("en");