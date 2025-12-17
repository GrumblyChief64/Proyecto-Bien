document.addEventListener("DOMContentLoaded", function () {
  const links = document.querySelectorAll(".nav-btn");
  // Obtiene el nombre del archivo actual, por ejemplo 'mapa.php'
  const currentFile = (location.pathname.split("/").pop() || "").toLowerCase();

  if (!links.length) return;

  links.forEach(function (a) {
    const href = (a.getAttribute("href") || "").split("/").pop().toLowerCase();
    if (!href) return;
    if (href === currentFile) {
      a.classList.add("active");
    } else {
      a.classList.remove("active");
    }
  });
});
