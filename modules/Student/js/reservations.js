// Reservation request form, status filter, counters and request details

const statusFilter = document.getElementById("statusFilter");
const tableBody = document.getElementById("reservationTableBody");
const reservationRows = Array.from(tableBody.querySelectorAll("tr"));
const emptyReservations = document.getElementById("emptyReservations");

const totalRequests = document.getElementById("totalRequests");
const pendingRequests = document.getElementById("pendingRequests");
const approvedRequests = document.getElementById("approvedRequests");
const rejectedRequests = document.getElementById("rejectedRequests");

const reservationModal = document.getElementById("reservationModal");
const detailsModal = document.getElementById("detailsModal");
const reservationForm = document.getElementById("reservationForm");
const formMessage = document.getElementById("formMessage");

// Keep sample and newly submitted request information for the details popup.
const reservationDetails = {
  "r-1001": {
    room: "Discussion Room",
    building: "Building B",
    date: "28 Nov 2026",
    time: "10:00 AM – 12:00 PM",
    purpose: "Group study",
    status: "Pending"
  },
  "r-1002": {
    room: "Seminar Room",
    building: "Building C",
    date: "02 Dec 2026",
    time: "01:00 PM – 03:00 PM",
    purpose: "Project presentation",
    status: "Approved"
  },
  "r-1003": {
    room: "Auditorium",
    building: "Building C",
    date: "20 Nov 2026",
    time: "02:00 PM – 04:00 PM",
    purpose: "Club meeting",
    status: "Rejected"
  }
};

function formatCount(number) {
  return String(number).padStart(2, "0");
}

function updateReservationCounts() {
  const pending = reservationRows.filter(row => row.dataset.status === "pending").length;
  const approved = reservationRows.filter(row => row.dataset.status === "approved").length;
  const rejected = reservationRows.filter(row => row.dataset.status === "rejected").length;

  totalRequests.textContent = formatCount(reservationRows.length);
  pendingRequests.textContent = formatCount(pending);
  approvedRequests.textContent = formatCount(approved);
  rejectedRequests.textContent = formatCount(rejected);
}

function filterReservations() {
  const selectedStatus = statusFilter.value;
  let visibleCount = 0;

  reservationRows.forEach(function(row) {
    const matchesStatus =
      selectedStatus === "all" || row.dataset.status === selectedStatus;

    row.hidden = !matchesStatus;

    if (matchesStatus) {
      visibleCount++;
    }
  });

  emptyReservations.hidden = visibleCount !== 0;
}

statusFilter.addEventListener("change", filterReservations);

function openReservationModal() {
  formMessage.textContent = "";
  reservationModal.hidden = false;
}

document.getElementById("newRequestButton").addEventListener("click", openReservationModal);

function closeReservationModal() {
  reservationModal.hidden = true;
}

document.querySelectorAll("[data-close]").forEach(function(button) {
  button.addEventListener("click", closeReservationModal);
});

function formatDate(dateValue) {
  const parts = dateValue.split("-");
  return parts[2] + " " + parts[1] + " " + parts[0];
}

function addReservationRow(requestId, room, date, time, purpose) {
  const row = document.createElement("tr");
  row.dataset.status = "pending";

  const cells = [
    { main: room, sub: "New request" },
    { main: "To be assigned" },
    { main: formatDate(date) },
    { main: time },
    { main: purpose },
    { status: "Pending" },
    { action: requestId }
  ];

  cells.forEach(function(item) {
    const cell = document.createElement("td");

    if (item.main) {
      const strong = document.createElement("strong");
      strong.textContent = item.main;
      cell.appendChild(strong);

      if (item.sub) {
        const small = document.createElement("small");
        small.textContent = item.sub;
        cell.appendChild(small);
      }
    } else if (item.status) {
      const badge = document.createElement("span");
      badge.className = "status-badge pending";
      badge.textContent = item.status;
      cell.appendChild(badge);
    } else if (item.action) {
      const button = document.createElement("button");
      button.type = "button";
      button.className = "view-button";
      button.dataset.view = item.action;
      button.textContent = "View";
      cell.appendChild(button);
    }

    row.appendChild(cell);
  });

  tableBody.appendChild(row);
  reservationRows.push(row);

  reservationDetails[requestId] = {
    room: room,
    building: "To be assigned",
    date: formatDate(date),
    time: time,
    purpose: purpose,
    status: "Pending"
  };

  updateReservationCounts();
  filterReservations();
}

reservationForm.addEventListener("submit", function(event) {
  event.preventDefault();

  const room = document.getElementById("roomSelect").value;
  const date = document.getElementById("reservationDate").value;
  const time = document.getElementById("reservationTime").value;
  const purpose = document.getElementById("reservationPurpose").value.trim();

  if (!room || !date || !time || !purpose) {
    formMessage.textContent = "Please complete all fields.";
    return;
  }

  const today = new Date();
  today.setHours(0, 0, 0, 0);
  const selectedDate = new Date(date + "T00:00:00");

  if (selectedDate < today) {
    formMessage.textContent = "Please select today or a future date.";
    return;
  }

  const requestId = "r-" + Date.now();

  addReservationRow(requestId, room, date, time, purpose);
  reservationForm.reset();
  closeReservationModal();
});

// Show request details when a View button is clicked.
const detailFields = {
  id: document.getElementById("detailId"),
  room: document.getElementById("detailRoom"),
  building: document.getElementById("detailBuilding"),
  date: document.getElementById("detailDate"),
  time: document.getElementById("detailTime"),
  purpose: document.getElementById("detailPurpose"),
  status: document.getElementById("detailStatus")
};

tableBody.addEventListener("click", function(event) {
  const viewButton = event.target.closest("[data-view]");

  if (!viewButton) {
    return;
  }

  const requestId = viewButton.dataset.view;
  const item = reservationDetails[requestId];

  if (!item) {
    return;
  }

  detailFields.id.textContent = requestId;
  detailFields.room.textContent = item.room;
  detailFields.building.textContent = item.building;
  detailFields.date.textContent = item.date;
  detailFields.time.textContent = item.time;
  detailFields.purpose.textContent = item.purpose;
  detailFields.status.textContent = item.status;

  detailsModal.hidden = false;
});

document.querySelectorAll("[data-close-details]").forEach(function(button) {
  button.addEventListener("click", function() {
    detailsModal.hidden = true;
  });
});

// Close either popup by clicking its dark background or pressing Escape.
[reservationModal, detailsModal].forEach(function(modal) {
  modal.addEventListener("click", function(event) {
    if (event.target === modal) {
      modal.hidden = true;
    }
  });
});

document.addEventListener("keydown", function(event) {
  if (event.key === "Escape") {
    reservationModal.hidden = true;
    detailsModal.hidden = true;
  }
});

updateReservationCounts();
filterReservations();
