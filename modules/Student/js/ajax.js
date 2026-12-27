// AJAX for all Student forms (XMLHttpRequest + JSON).

// For each page: the parts to update after a successful request.
const refreshParts = {
  "clubs": ["#membershipCount", ".clubs-grid"],
  "events": ["#registeredCount", "#eventsGrid"],
  "reservations": [".reservation-stats", "#reservationTableBody"],
  "complaints": [".complaint-history"],
  "lost-found": [".report-counts", "#itemList"],
  "profile": ["#profileNameDisplay", ".avatar"]
};

document.addEventListener("submit", function (event) {
  // Stop here if the page's own validation already blocked the form.
  if (event.defaultPrevented) return;
  event.preventDefault();

  const form = event.target;
  const url = form.getAttribute("action");
  const page = new URLSearchParams(url.split("?")[1]).get("page");
  const button = form.querySelector('[type="submit"]');

  const data = new URLSearchParams(new FormData(form));
  data.append("ajax", "1");
  button.disabled = true;

  const xhr = new XMLHttpRequest();
  xhr.open("POST", url, true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

  xhr.onload = function () {
    button.disabled = false;
    let reply;
    try {
      reply = JSON.parse(xhr.responseText);
    } catch (error) {
      // Not JSON, for example the session expired and the login page came back.
      location.reload();
      return;
    }

    showMessage(form, reply.message, reply.success);
    if (!reply.success) return;

    if (page === "profile") {
      stopEditing();                      // from profile.js
    } else {
      form.reset();
    }
    if (page === "reservations") {
      reservationModal.hidden = true;     // from reservations.js
    }
    refreshPage(page);
  };

  xhr.onerror = function () {
    button.disabled = false;
    showMessage(form, "Network error. Please try again.", false);
  };

  xhr.send(data.toString());
});

// Load the page again in the background and replace only the changed parts.
function refreshPage(page) {
  const xhr = new XMLHttpRequest();
  xhr.open("GET", "index.php?page=" + page, true);
  xhr.responseType = "document";

  xhr.onload = function () {
    if (xhr.status !== 200) return;
    refreshParts[page].forEach(function (selector) {
      const oldPart = document.querySelector(selector);
      const newPart = xhr.response.querySelector(selector);
      if (oldPart && newPart) {
        oldPart.innerHTML = newPart.innerHTML;
      }
    });

    // Apply the current search/filter to the new content.
    if (page === "clubs") filterClubs();
    if (page === "events") filterEvents();
    if (page === "reservations") filterReservations();
    if (page === "lost-found") filterItems();
  };
  xhr.send();
}

function showMessage(form, text, success) {
  // Errors in the reservation popup and on the profile form stay next to the form.
  let box = form.id === "reservationForm" && !success
    ? document.getElementById("formMessage")
    : document.getElementById("profileMessage");

  if (!box) {
    box = document.getElementById("ajaxMessage");
    if (!box) {
      box = document.createElement("p");
      box.id = "ajaxMessage";
      box.setAttribute("role", "status");
      document.querySelector(".dashboard-content").prepend(box);
    }
    box.scrollIntoView({ block: "nearest" });
  }

  box.textContent = text;
  box.style.color = success ? "#237647" : "#B42318";
}
