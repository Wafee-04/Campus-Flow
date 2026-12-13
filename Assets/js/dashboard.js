const data = getComplaints();

function countStatus(status) {
    return data.filter(c => c.status === status).length;
}

document.getElementById("stats").innerHTML = `
    <div class="stat">
        <div class="stat-label">Total Complaints</div>
        <div class="stat-value">${data.length}</div>
        <div class="stat-note">All submitted complaints</div>
    </div>

    <div class="stat">
        <div class="stat-label">Pending Complaints</div>
        <div class="stat-value">${countStatus("Pending")}</div>
        <div class="stat-note">Awaiting review</div>
    </div>

    <div class="stat">
        <div class="stat-label">In Progress</div>
        <div class="stat-value">${countStatus("In Progress")}</div>
        <div class="stat-note">Maintenance work ongoing</div>
    </div>

    <div class="stat">
        <div class="stat-label">Resolved Complaints</div>
        <div class="stat-value">
            ${countStatus("Resolved") + countStatus("Closed")}
        </div>
        <div class="stat-note">Completed complaints</div>
    </div>
`;

document.getElementById("recent").innerHTML =
    data.slice(0, 4).map(c => `
        <div class="activity">
            <div>
                <strong>${esc(c.title)}</strong>
                <small>${esc(c.location)}</small>
            </div>
            ${badge(c.status)}
        </div>
    `).join("");

document.getElementById("status-overview").innerHTML =
    ["Pending", "In Progress", "Resolved", "Closed"]
    .map(status => `
        <div class="activity">
            <strong>${status} Complaints</strong>
            <strong>${countStatus(status)}</strong>
        </div>
    `).join("");