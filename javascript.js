const header = document.querySelector(header);
let lastScroll = Math.max(window.scrollY, 0);

window.addEventListener(
  "scroll",
  () => {
    const currentScroll = Math.max(window.scrollY, 0);

    header.classlist.toggle("scrolled", currentScroll > 0);

    if (currentScroll > lastScroll && currentScroll > header.offsetHeight) {
      header.classlist.add("hidden");
    } else {
      header.classlist.remove("hidden");
    }
    lastScroll = currentScroll;
  },
  { passive: true },
);
