const notificationButton = document.getElementById("notificationButton");
const notificationPopover = document.getElementById("notificationPopover");
const menuToggle = document.getElementById("menuToggle");
const sidebar = document.getElementById("sidebar");

notificationButton.addEventListener("click", function () {
  notificationPopover.hidden = !notificationPopover.hidden;
});

menuToggle.addEventListener("click", function () {
  sidebar.classList.toggle("open");
});

document.addEventListener("click", function (event) {
  if (!notificationButton.contains(event.target) && !notificationPopover.contains(event.target)) {
    notificationPopover.hidden = true;
  }

  if (!menuToggle.contains(event.target) && !sidebar.contains(event.target)) {
    sidebar.classList.remove("open");
  }
});
