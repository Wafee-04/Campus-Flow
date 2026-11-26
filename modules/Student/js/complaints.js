const complaintForm = document.getElementById("complaintForm");
const formMessage = document.getElementById("formMessage");
const attachmentInput = document.getElementById("complaintAttachment");

complaintForm.addEventListener("submit", function(event) {
  event.preventDefault();

  formMessage.textContent = "";
  formMessage.classList.remove("error");

  const title = document.getElementById("complaintTitle").value.trim();
  const category = document.getElementById("complaintCategory").value;
  const location = document.getElementById("complaintLocation").value.trim();
  const description = document.getElementById("complaintDescription").value.trim();

  if (!title || !category || !location || !description) {
    showError("Please complete all required fields.");
    return;
  }

  if (title.length < 3) {
    showError("Complaint title must contain at least 3 characters.");
    return;
  }

  if (description.length < 10) {
    showError("Please describe the issue in at least 10 characters.");
    return;
  }

  const file = attachmentInput.files[0];

  if (file) {
    const allowedTypes = [
      "image/jpeg",
      "image/png",
      "image/webp",
      "application/pdf"
    ];

    if (!allowedTypes.includes(file.type)) {
      showError("Please attach a JPG, PNG, WEBP or PDF file.");
      return;
    }

    const maxFileSize = 5 * 1024 * 1024;

    if (file.size > maxFileSize) {
      showError("Attachment must be 5 MB or smaller.");
      return;
    }
  }

  formMessage.textContent = "Form validated. Complaint submission is a frontend demo only.";
  complaintForm.reset();
});

function showError(message) {
  formMessage.textContent = message;
  formMessage.classList.add("error");
}
