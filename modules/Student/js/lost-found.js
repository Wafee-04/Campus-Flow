const reportForm = document.getElementById('lostFoundForm');
const itemList = document.getElementById('itemList');
const itemSearch = document.getElementById('itemSearch');
const typeFilter = document.getElementById('typeFilter');
const emptyMessage = document.getElementById('emptyMessage');
const formMessage = document.getElementById('formMessage');

// AJAX search: ask the server for matching reports while the user types.
let searchRequest = null;

function filterItems() {
  if (searchRequest) searchRequest.abort();   // ignore the older search

  const url = "index.php?page=lost-found"
    + "&search=" + encodeURIComponent(itemSearch.value.trim())
    + "&type=" + encodeURIComponent(typeFilter.value);

  const xhr = new XMLHttpRequest();
  searchRequest = xhr;
  xhr.open("GET", url, true);
  xhr.onload = function () {
    if (xhr.status !== 200) {
      showSearchMessage("Search failed. Please try again.");
      return;
    }
    let items;
    try {
      items = JSON.parse(xhr.responseText);
    } catch (error) {
      location.reload();                      // session expired
      return;
    }
    showItems(items);
  };
  xhr.onerror = function () {
    showSearchMessage("Network error. Please try again.");
  };
  xhr.send();
}

function showSearchMessage(text) {
  emptyMessage.textContent = text;
  emptyMessage.hidden = false;
}

// Make one element with a class and plain text (safe from script injection).
function makeElement(tag, className, text) {
  const element = document.createElement(tag);
  element.className = className;
  element.textContent = text;
  return element;
}

function showItems(items) {
  itemList.innerHTML = "";

  items.forEach(function (item) {
    const card = makeElement("article", "item-card", "");
    card.dataset.type = item.reportType;

    const top = makeElement("div", "item-card-top", "");
    const tagClass = item.reportType === "Lost" ? "lost-tag" : "found-tag";
    top.appendChild(makeElement("span", "item-tag " + tagClass, item.reportType));
    top.appendChild(makeElement("span", "item-date", item.dateLabel));

    card.appendChild(top);
    card.appendChild(makeElement("h4", "", item.itemName));
    card.appendChild(makeElement("p", "", item.itemDescription || "No additional description provided."));
    card.appendChild(makeElement("span", "item-location", "Location: " + item.location));
    card.appendChild(makeElement("small", "item-status", "Status: " + item.itemStatus));
    itemList.appendChild(card);
  });

  if (items.length === 0) {
    showSearchMessage("No reports match your search.");
  } else {
    emptyMessage.hidden = true;
  }
}

itemSearch.addEventListener('input', filterItems);
typeFilter.addEventListener('change', filterItems);

reportForm.addEventListener('submit', function(event) {
  formMessage.textContent = '';
  formMessage.classList.remove('error');

  const type = document.getElementById('reportType').value;
  const name = document.getElementById('itemName').value.trim();
  const location = document.getElementById('itemLocation').value.trim();
  const dateValue = document.getElementById('itemDate').value;
  const description = document.getElementById('itemDescription').value.trim();

  if (!type || !name || !location || !dateValue || !description) {
    event.preventDefault();
    showError('Please complete all required fields.');
    return;
  }

  if (name.length < 2 || description.length < 5) {
    event.preventDefault();
    showError('Please enter a valid item name and description.');
    return;
  }

  const selectedDate = new Date(dateValue + 'T00:00:00');
  const today = new Date();
  today.setHours(0, 0, 0, 0);

  if (selectedDate > today) {
    event.preventDefault();
    showError('Please select today or an earlier date.');
  }
});

function showError(message) {
  formMessage.textContent = message;
  formMessage.classList.add('error');
}
