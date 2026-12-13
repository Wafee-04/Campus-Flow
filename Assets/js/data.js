const STORAGE_KEY = "campusFlowMaintenanceComplaints";

const DEMO_COMPLAINTS = [
    {
        id: "CF-1001",
        title: "Projector not working",
        category: "Electrical",
        location: "Room 302, Building A",
        submittedBy: "Ayesha Rahman",
        email: "ayesha@aiub.edu",
        submittedAt: "2026-12-10",
        priority: "High",
        status: "Pending",
        description: "The classroom projector does not turn on during lectures.",
        assignedTo: "",
        dueDate: "",
        instruction: "",
        updates: []
    },
    {
        id: "CF-1002",
        title: "Air conditioning issue",
        category: "HVAC",
        location: "Building D, Room 401",
        submittedBy: "Md. Samiul Islam",
        email: "samiul@aiub.edu",
        submittedAt: "2026-12-09",
        priority: "Medium",
        status: "In Progress",
        description: "The air conditioner is not cooling properly.",
        assignedTo: "Rahim Uddin",
        dueDate: "2026-12-14",
        instruction: "Inspect the AC unit.",
        updates: ["Assigned to Rahim Uddin"]
    },
    {
        id: "CF-1003",
        title: "Broken classroom chair",
        category: "Furniture",
        location: "Room 211, Building B",
        submittedBy: "Nusrat Jahan",
        email: "nusrat@aiub.edu",
        submittedAt: "2026-12-08",
        priority: "Low",
        status: "Resolved",
        description: "One classroom chair is damaged.",
        assignedTo: "Karim Hasan",
        dueDate: "2026-12-11",
        instruction: "Repair or replace the chair.",
        updates: ["Repair completed and checked."]
    },
    {
        id: "CF-1004",
        title: "Water leakage near washroom",
        category: "Plumbing",
        location: "Ground Floor, Building C",
        submittedBy: "Faculty Office",
        email: "faculty@aiub.edu",
        submittedAt: "2026-12-11",
        priority: "Urgent",
        status: "Pending",
        description: "Water is leaking near the washroom entrance.",
        assignedTo: "",
        dueDate: "",
        instruction: "",
        updates: []
    },
    {
        id: "CF-1005",
        title: "Corridor light not working",
        category: "Electrical",
        location: "Second Floor, Building A",
        submittedBy: "Campus Security",
        email: "security@aiub.edu",
        submittedAt: "2026-12-07",
        priority: "Medium",
        status: "Closed",
        description: "The corridor light was not functioning.",
        assignedTo: "Rahim Uddin",
        dueDate: "2026-12-09",
        instruction: "Replace the light.",
        updates: ["Light replaced.", "Resolution verified and closed."]
    }
];

function getComplaints() {
    let data = localStorage.getItem(STORAGE_KEY);

    if (!data) {
        localStorage.setItem(
            STORAGE_KEY,
            JSON.stringify(DEMO_COMPLAINTS)
        );
        return [...DEMO_COMPLAINTS];
    }

    try {
        return JSON.parse(data);
    } catch (error) {
        return [...DEMO_COMPLAINTS];
    }
}

function saveComplaints(data) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
}

function updateComplaint(id, changes) {
    const data = getComplaints();
    const index = data.findIndex(c => c.id === id);

    if (index === -1) return false;

    data[index] = {
        ...data[index],
        ...changes
    };

    saveComplaints(data);
    return true;
}

function getComplaint(id) {
    return getComplaints().find(c => c.id === id);
}

function esc(value = "") {
    return String(value).replace(/[&<>"']/g, c => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    }[c]));
}

function statusClass(status) {
    return String(status || "")
        .toLowerCase()
        .replace(/\s+/g, "-");
}

function badge(status) {
    return `<span class="badge ${statusClass(status)}">${esc(status)}</span>`;
}

function priorityBadge(priority) {
    return `<span class="badge ${statusClass(priority)}">${esc(priority)}</span>`;
}

function showToast(message) {
    const toast = document.getElementById("toast");

    if (!toast) return;

    toast.textContent = message;
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 2600);
}

function complaintRows(items) {
    if (!items.length) {
        return `<tr><td colspan="7" class="empty">No complaints found.</td></tr>`;
    }

    return items.map(c => `
        <tr>
            <td><b>${esc(c.id)}</b></td>
            <td>
                <b>${esc(c.title)}</b><br>
                <span class="subtle">${esc(c.category)}</span>
            </td>
            <td>${esc(c.location)}</td>
            <td>${priorityBadge(c.priority)}</td>
            <td>${badge(c.status)}</td>
            <td>${esc(c.submittedAt)}</td>
            <td>
                <a class="action-link"
                   href="complaint-details.html?id=${encodeURIComponent(c.id)}">
                   View Details →
                </a>
            </td>
        </tr>
    `).join("");
}

function qs(name) {
    return new URLSearchParams(location.search).get(name);
}