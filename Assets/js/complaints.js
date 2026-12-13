const search = document.getElementById("search");
const status = document.getElementById("status");
const priority = document.getElementById("priority");

function renderComplaints() {
    let complaints = getComplaints();

    const keyword = search.value.toLowerCase();

    complaints = complaints.filter(c => {

        const matchesSearch =
            [c.id, c.title, c.location, c.submittedBy]
            .join(" ")
            .toLowerCase()
            .includes(keyword);

        const matchesStatus =
            !status.value || c.status === status.value;

        const matchesPriority =
            !priority.value || c.priority === priority.value;

        return matchesSearch && matchesStatus && matchesPriority;
    });

    document.getElementById("rows").innerHTML =
        complaintRows(complaints);
}

search.addEventListener("input", renderComplaints);
status.addEventListener("change", renderComplaints);
priority.addEventListener("change", renderComplaints);

document.getElementById("reset").addEventListener("click", () => {
    search.value = "";
    status.value = "";
    priority.value = "";
    renderComplaints();
});

renderComplaints();