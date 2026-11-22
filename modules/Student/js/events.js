
const eventSearch = document.getElementById("eventSearch");
const eventCategory = document.getElementById("eventCategory");
const registrationFilter = document.getElementById("registrationFilter");
const eventCards = Array.from(document.querySelectorAll(".event-card"));
const eventsEmpty = document.getElementById("eventsEmpty");
const resultsText = document.getElementById("resultsText");
const registeredCount = document.getElementById("registeredCount");

const eventDetails = {
  "tech-fest": {
    title: "Tech Fest 2026",
    description: "A campus technology festival featuring student projects, innovation showcases and technology activities.",
    date: "12 December 2026",
    time: "10:00 AM – 04:00 PM",
    location: "Main Campus",
    category: "Technology"
  },
  "programming-contest": {
    title: "Programming Contest",
    description: "Test problem-solving and programming skills through a student coding competition.",
    date: "18 December 2026",
    time: "09:00 AM – 01:00 PM",
    location: "Computer Lab",
    category: "Technology"
  },
  "cultural-night": {
    title: "Cultural Night",
    description: "Enjoy student performances and creative activities celebrating campus culture.",
    date: "22 December 2026",
    time: "05:00 PM – 08:00 PM",
    location: "University Auditorium",
    category: "Cultural"
  },
  "career-seminar": {
    title: "Career Development Seminar",
    description: "Learn about career preparation, professional skills and opportunities after graduation.",
    date: "8 January 2027",
    time: "11:00 AM – 02:00 PM",
    location: "Seminar Room",
    category: "Career"
  },
  "research-workshop": {
    title: "Research Workshop",
    description: "Explore research fundamentals, academic writing and presenting project ideas.",
    date: "15 January 2027",
    time: "10:00 AM – 01:00 PM",
    location: "Room 301",
    category: "Academic"
  },
  "annual-cultural": {
    title: "Annual Cultural Program",
    description: "A university cultural program bringing students together for performances and activities.",
    date: "25 January 2027",
    time: "04:00 PM – 08:00 PM",
    location: "Main Auditorium",
    category: "Cultural"
  }
};

function updateRegisteredCount() {
  const count = eventCards.filter(function(card) {
    return card.dataset.registered === "true";
  }).length;

  registeredCount.textContent = String(count).padStart(2, "0");
}

function filterEvents() {
  const searchTerm = eventSearch.value.trim().toLowerCase();
  const selectedCategory = eventCategory.value;
  const selectedRegistration = registrationFilter.value;
  let visibleCount = 0;

  eventCards.forEach(function(card) {
    const searchableText = card.dataset.search.toLowerCase();
    const matchesSearch = searchableText.includes(searchTerm);
    const matchesCategory =
      selectedCategory === "all" ||
      card.dataset.category === selectedCategory;

    const isRegistered = card.dataset.registered === "true";
    const matchesRegistration =
      selectedRegistration === "all" ||
      (selectedRegistration === "registered" && isRegistered) ||
      (selectedRegistration === "not-registered" && !isRegistered);

    const shouldShow = matchesSearch && matchesCategory && matchesRegistration;
    card.hidden = !shouldShow;

    if (shouldShow) {
      visibleCount++;
    }
  });

  eventsEmpty.hidden = visibleCount !== 0;
  resultsText.textContent = "Showing " + visibleCount + " of " + eventCards.length + " events";
}

eventSearch.addEventListener("input", filterEvents);
eventCategory.addEventListener("change", filterEvents);
registrationFilter.addEventListener("change", filterEvents);

document.querySelectorAll("[data-register]").forEach(function(button) {
  button.addEventListener("click", function() {
    const eventId = button.dataset.register;
    const card = document.querySelector('[data-event-id="' + eventId + '"]');
    const isRegistered = card.dataset.registered === "true";

    card.dataset.registered = String(!isRegistered);
    button.textContent = isRegistered ? "Register" : "Registered";
    button.classList.toggle("registered", !isRegistered);

    updateRegisteredCount();
    filterEvents();

    if (eventModal.dataset.eventId === eventId) {
      modalStatus.textContent = isRegistered ? "Not registered" : "Registered";
      modalRegisterButton.textContent = isRegistered ? "Register" : "Cancel Registration";
    }
  });
});

const eventModal = document.getElementById("eventModal");
const modalTitle = document.getElementById("modalTitle");
const modalDescription = document.getElementById("modalDescription");
const modalDate = document.getElementById("modalDate");
const modalTime = document.getElementById("modalTime");
const modalLocation = document.getElementById("modalLocation");
const modalCategory = document.getElementById("modalCategory");
const modalStatus = document.getElementById("modalStatus");
const modalRegisterButton = document.getElementById("modalRegisterButton");

document.querySelectorAll("[data-detail]").forEach(function(button) {
  button.addEventListener("click", function() {
    const eventId = button.dataset.detail;
    const item = eventDetails[eventId];
    const card = document.querySelector('[data-event-id="' + eventId + '"]');
    const isRegistered = card.dataset.registered === "true";

    modalTitle.textContent = item.title;
    modalDescription.textContent = item.description;
    modalDate.textContent = item.date;
    modalTime.textContent = item.time;
    modalLocation.textContent = item.location;
    modalCategory.textContent = item.category;
    modalStatus.textContent = isRegistered ? "Registered" : "Not registered";
    modalRegisterButton.textContent = isRegistered ? "Cancel Registration" : "Register";
    eventModal.dataset.eventId = eventId;
    eventModal.hidden = false;
  });
});

modalRegisterButton.addEventListener("click", function() {
  const eventId = eventModal.dataset.eventId;
  const cardButton = document.querySelector('[data-register="' + eventId + '"]');
  cardButton.click();
});

function closeEventModal() {
  eventModal.hidden = true;
}

document.querySelectorAll("[data-close-modal]").forEach(function(button) {
  button.addEventListener("click", closeEventModal);
});

eventModal.addEventListener("click", function(event) {
  if (event.target === eventModal) {
    closeEventModal();
  }
});

document.addEventListener("keydown", function(event) {
  if (event.key === "Escape" && !eventModal.hidden) {
    closeEventModal();
  }
});

updateRegisteredCount();
filterEvents();
