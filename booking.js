const dialog = document.querySelector("#stay-dialog");
const form = document.querySelector("#stay-form");
const days = document.querySelector("#calendar-days");
const error = document.querySelector("#stay-error");
let stay = { arrival: "2027-01-10", departure: "2027-01-16" };
let draft = { ...stay };
let mode = "arrival";

function formatDate(value) {
  return new Intl.DateTimeFormat("en-US", {
    weekday: "short", month: "short", day: "numeric", year: "numeric", timeZone: "UTC"
  }).format(new Date(value + "T00:00:00Z"));
}

function renderCalendar() {
  document.querySelector("#draft-arrival").textContent = formatDate(draft.arrival);
  document.querySelector("#draft-departure").textContent = formatDate(draft.departure);
  document.querySelectorAll("[data-calendar-mode]").forEach(button => {
    button.classList.toggle("active", button.dataset.calendarMode === mode);
  });
  days.replaceChildren();
  for (let i = 0; i < 5; i++) {
    days.append(document.createElement("span"));
  }
  for (let day = 1; day <= 31; day++) {
    const date = "2027-01-" + String(day).padStart(2, "0");
    const button = document.createElement("button");
    button.type = "button";
    button.textContent = day;
    button.setAttribute("aria-label", formatDate(date));
    button.classList.toggle("selected", date === draft.arrival || date === draft.departure);
    button.classList.toggle("in-stay", date > draft.arrival && date < draft.departure);
    button.disabled = mode === "arrival" ? day === 31 : date <= draft.arrival;
    button.addEventListener("click", () => {
      if (mode === "arrival") {
        draft.arrival = date;
        if (draft.departure <= date) {
          draft.departure = "2027-01-" + String(day + 1).padStart(2, "0");
        }
        mode = "departure";
      } else {
        draft.departure = date;
      }
      error.textContent = "";
      renderCalendar();
    });
    days.append(button);
  }
}

document.querySelectorAll("[data-edit]").forEach(button => {
  button.addEventListener("click", () => {
    draft = { ...stay };
    mode = button.dataset.edit;
    error.textContent = "";
    renderCalendar();
    dialog.showModal();
  });
});
document.querySelectorAll("[data-calendar-mode]").forEach(button => {
  button.addEventListener("click", () => {
    mode = button.dataset.calendarMode;
    renderCalendar();
  });
});
document.querySelector("#cancel-stay").addEventListener("click", () => dialog.close());
form.addEventListener("submit", event => {
  event.preventDefault();
  if (draft.departure <= draft.arrival) {
    error.textContent = "Check-out must be after check-in.";
    return;
  }
  stay = { ...draft };
  document.querySelector("#arrival-label").textContent = formatDate(stay.arrival);
  document.querySelector("#departure-label").textContent = formatDate(stay.departure);
  dialog.close();
});

document.querySelectorAll(".room-gallery").forEach(gallery => {
  const images = gallery.dataset.images.split(",");
  let index = 0;
  function move(direction) {
    index = (index + direction + images.length) % images.length;
    gallery.querySelector("img").src = images[index];
    gallery.querySelector(".gallery-count").textContent = (index + 1) + " / " + images.length;
  }
  gallery.querySelector(".gallery-prev").addEventListener("click", () => move(-1));
  gallery.querySelector(".gallery-next").addEventListener("click", () => move(1));
});

