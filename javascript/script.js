document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("reservationForm");
  const dateInput = document.getElementById("date");
  if (dateInput) {
    const today = new Date();
    const localDate = new Date(
      today.getTime() - today.getTimezoneOffset() * 60000,
    )
      .toISOString()
      .split("T")[0];
    dateInput.min = localDate;
  }
  if (form) {
    form.addEventListener("submit", (event) => {
      const phone = document.getElementById("phone");
      const guests = document.getElementById("guests");
      if (!form.checkValidity()) {
        event.preventDefault();
        form.reportValidity();
        return;
      }
      if (phone.value.replace(/\D/g, "").length < 7) {
        event.preventDefault();
        phone.setCustomValidity("Please enter a valid telephone number.");
        phone.reportValidity();
        phone.setCustomValidity("");
        return;
      }
      if (Number(guests.value) < 1 || Number(guests.value) > 30) {
        event.preventDefault();
        guests.setCustomValidity("Guests must be between 1 and 30.");
        guests.reportValidity();
        guests.setCustomValidity("");
      }
    });
  }
});
