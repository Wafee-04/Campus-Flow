const reportForm = document.getElementById("lostFoundForm");
const itemList = document.getElementById("itemList");
const itemSearch = document.getElementById("itemSearch");
const typeFilter = document.getElementById("typeFilter");
const emptyMessage = document.getElementById("emptyMessage");
const formMessage = document.getElementById("formMessage");

function filterItems() {
  const searchText = itemSearch.value.trim().toLowerCase();
  const selectedType = typeFilter.value;
  const cards = itemList.querySelectorAll(".item-card");
  let visibleCount = 0;

  cards.forEach(function(card) {
    const matchesText = card.textContent.toLowerCase().includes(searchText);
    const matchesType = selectedType === "all" || card.dataset.type === selectedType;
    card.hidden = !(matchesText && matchesType);
    if (!card.hidden) visibleCount++;
  });

  emptyMessage.hidden = visibleCount !== 0;
}

itemSearch.addEventListener("input", filterItems);
typeFilter.addEventListener("change", filterItems);

reportForm.addEventListener("submit", function(event) {
  event.preventDefault();
  formMessage.textContent = "";
  formMessage.classList.remove("error");

  const type = document.getElementById("reportType").value;
  const name = document.getElementById("itemName").value.trim();
  const location = document.getElementById("itemLocation").value.trim();
  const dateValue = document.getElementById("itemDate").value;
  const description = document.getElementById("itemDescription").value.trim();

  if (!type || !name || !location || !dateValue || !description) {
    showError("Please complete all required fields.");
    return;
  }

  if (name.length < 2 || description.length < 5) {
    showError("Please enter a valid item name and description.");
    return;
  }

  const selectedDate = new Date(dateValue + "T00:00:00");
  const today = new Date();
  today.setHours(0, 0, 0, 0);

  if (selectedDate > today) {
    showError("Please select today or an earlier date.");
    return;
  }

  addItem(type, name, location, dateValue, description);
  reportForm.reset();
  formMessage.textContent = "Report added to this demo page.";
  filterItems();
});

function addItem(type, name, location, dateValue, description) {
  const card = document.createElement("article");
  card.className = "item-card";
  card.dataset.type = type;

  const date = new Date(dateValue + "T00:00:00");
  const formattedDate = date.toLocaleDateString("en-GB", {
    day: "2-digit", month: "short", year: "numeric"
  });

  const top = document.createElement("div");
  top.className = "item-card-top";

  const tag = document.createElement("span");
  tag.className = "item-tag " + (type === "Lost" ? "lost-tag" : "found-tag");
  tag.textContent = type;

  const dateText = document.createElement("span");
  dateText.className = "item-date";
  dateText.textContent = formattedDate;
  top.append(tag, dateText);

  const heading = document.createElement("h4");
  heading.textContent = name;

  const details = document.createElement("p");
  details.textContent = description;

  const place = document.createElement("span");
  place.className = "item-location";
  place.textContent = "Location: " + location;

  card.append(top, heading, details, place);
  itemList.prepend(card);
}

function showError(message) {
  formMessage.textContent = message;
  formMessage.classList.add("error");
}

filterItems();
