// src/js/flatpickr.js
import flatpickr from "flatpickr";

document.addEventListener("DOMContentLoaded", () => {
  // Replace '.your-date-field' with the actual class or ID of your checkout input
  const dateInputs = document.querySelectorAll(".your-date-field");

  if (dateInputs.length > 0) {
    flatpickr(dateInputs, {
      // Optional configuration
      dateFormat: "Y-m-d",
      minDate: "today",
      // You can add more flatpickr options here
    });
  }
});
