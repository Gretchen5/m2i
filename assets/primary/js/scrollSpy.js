function updateActiveElement(scrollspy) {
  if (!scrollspy) return; // Safeguard against null reference

  var windowHeight = window.innerHeight / 2,
    currentSection = null,
    sections = scrollspy.querySelectorAll(".wp-block-ws-scrollspy-section"),
    images = scrollspy.querySelectorAll(".scrollspy-images img"),
    navLinks = scrollspy.querySelectorAll(".scrollspy-nav a");

    
  sections.forEach(function (section) {
    var rect = section.getBoundingClientRect();
    var top = rect.top + window.pageYOffset;
    var bottom = top + rect.height;
    if (
      windowHeight > top - window.pageYOffset &&
      windowHeight < bottom - window.pageYOffset
    ) {
      currentSection = section;
    }
  });

  if (currentSection) {
    images.forEach(function (img) {
      img.classList.remove("current");
    });
    navLinks.forEach(function (link) {
      link.classList.remove("current");
    });

    var currentId = currentSection.getAttribute("id");
    var currentNavLink = scrollspy.querySelector("[href='#" + currentId + "']");
    var currentImage = scrollspy.querySelector(
      "[data-section='" + currentId + "']"
    );

    if (currentNavLink) currentNavLink.classList.add("current");
    if (currentImage) currentImage.classList.add("current");
  }
}

// Event Listener for window load
window.addEventListener("load", function () {
  var scrollspy = document.querySelector(".wp-block-ws-scrollspy");
  if (scrollspy) {
    updateActiveElement(scrollspy);
    var firstImage = scrollspy.querySelector(
      ".scrollspy-images img:first-child"
    );
    var firstNavLink = scrollspy.querySelector(".scrollspy-nav a:first-child");
    if (firstImage) firstImage.classList.add("current");
    if (firstNavLink) firstNavLink.classList.add("current");
  }
});

// Event Listener for scroll
window.addEventListener("scroll", function () {
  var scrollspy = document.querySelector(".wp-block-ws-scrollspy");
  if (scrollspy) {
    updateActiveElement(scrollspy);
  }
});