const form = document.getElementById("importForm");

form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const xml = document.getElementById("xmlInput").value;

    const res = await fetch("api/import_ticket.php",{
        method: "POST",
        headers: {"Content-Type": "text/xml"},
        body: xml
    });

    const data = await res.json();
    const result = document.getElementById("result");
    
    if (data.ok) {
        result.textContent = "Subject: " + data.subject + "\nMessage: " + data.message;   
    } else {
        result.textContent = "Error: " + data.error;
        
    }    
});

const exportForm = document.getElementById("exportForm");

    exportForm.addEventListener("submit", async (e) => {
        (e).preventDefault();

        const id = document.getElementById("exportId").value;
        
        const res = await fetch("api/export.php",{
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "id=" + encodeURIComponent(id)
        });

        const data = await res.json();
        const result = document.getElementById("exportResult");
        
        if (data.ok) {
        result.textContent = data.output;
        } else {
        result.textContent = "Error: " + data.error;
        }
    });
