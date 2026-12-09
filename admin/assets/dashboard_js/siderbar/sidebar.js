// 1. Récupérer les éléments HTML
const sidebar = document.getElementById("sidebar");
const openButton = document.getElementById("openSidebar");
const closeButton = document.getElementById("closeSidebar");
const overlay = document.getElementById("sidebarOverlay");
// 2. Ouvrir la sidebar
function openSidebar() {
    sidebar.classList.add("is-open");
    overlay.classList.add("is-visible");
    openButton.setAttribute("aria-expanded", "true");
}
// 3. Fermer la sidebar
function closeSidebar() {
    sidebar.classList.remove("is-open");
    overlay.classList.remove("is-visible");
    openButton.setAttribute("aria-expanded", "false");
}
// 4. Écouter les clics
openButton.addEventListener("click", openSidebar);
closeButton.addEventListener("click", closeSidebar);
overlay.addEventListener("click", closeSidebar);
// 5. Fermer avec la touche Échap
document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
        closeSidebar();
    }
});