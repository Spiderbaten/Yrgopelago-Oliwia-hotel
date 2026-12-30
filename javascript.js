const header = document.querySelector("header");
let lastScroll = Math.max(window.scrollY, 0);

window.addEventListener(
  "scroll",
  () => {
    const currentScroll = Math.max(window.scrollY, 0);

    header.classList.toggle("scrolled", currentScroll > 0);

    if (currentScroll > lastScroll && currentScroll > header.offsetHeight) {
      header.classList.add("hidden");
    } else {
      header.classList.remove("hidden");
    }
    lastScroll = currentScroll;
  },
  { passive: true },
);

function openCalender() {
  document.getElementById("calendar").style.display = "block";
}
document.getElementById("cancel").onclick = () =>
  (document.getElementById("calendar").style.display = "none");
document.getElementById("save").onclick = () =>
  (document.getElementById("calendar").style.display = "none");
