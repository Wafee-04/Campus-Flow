const search = document.getElementById("search");

function renderTasks() {

    let tasks = getComplaints().filter(c => c.assignedTo);

    const keyword = search.value.toLowerCase();

    tasks = tasks.filter(c =>
        [c.id, c.title, c.location, c.assignedTo]
        .join(" ")
        .toLowerCase()
        .includes(keyword)
    );

    document.getElementById("count").textContent =
        tasks.length + " task(s)";

    document.getElementById("rows").innerHTML =
        tasks.length
        ? tasks.map(c => `
            <tr>
                <td>${esc(c.id)}</td>
                <td>${esc(c.title)}</td>
                <td>${esc(c.location)}</td>
                <td>${esc(c.assignedTo)}</td>
                <td>${esc(c.dueDate || "—")}</td>
                <td>${priorityBadge(c.priority)}</td>
                <td>${badge(c.status)}</td>
                <td>
                    <a class="action-link"
                       href="complaint-details.html?id=${encodeURIComponent(c.id)}">
                       View / Update
                    </a>
                </td>
            </tr>
        `).join("")
        : `<tr><td colspan="8" class="empty">No assigned tasks found.</td></tr>`;
}

search.addEventListener("input", renderTasks);

renderTasks();