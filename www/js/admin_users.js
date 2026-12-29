const tbody = document.querySelector("#usersTable tbody");

async function loadUsers() {
    const res = await fetch ("api/list_users.php");
    const data = await res.json();

    if (data.ok) {
        tbody.innerHTML = "";
        data.users.forEach(user => {
            const row = document.createElement("tr");
            row.innerHTML = "<td>" + user.id + "</td><td>" + user.username + 
            "</td><td>" + user.email + "</td><td>" + user.role + "</td>";
            tbody.appendChild(row);
        });
    }
}

loadUsers();

const roleForm = document.getElementById("roleForm");

roleForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const userId = document.getElementById("targetUserId").value;
    const role = document.getElementById("newRole").value;

    const res = await fetch ("api/update_role.php",{
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "user_id=" + encodeURIComponent(userId) + 
        "&role=" + encodeURIComponent(role)
    });

    const data = await res.json();
    const result = document.getElementById("roleResult");

    if (data.ok) {
        result.textContent = "Role updated successfully";
        loadUsers();
    } else {
        result.textContent = "Error:" + data.error;
    }
});