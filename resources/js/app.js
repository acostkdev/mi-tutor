// Código existente en app.js (si hay otros scripts o importaciones)
import "./bootstrap";

// Lógica para el menú desplegable del usuario
document.addEventListener("DOMContentLoaded", function () {
    const userMenuButton = document.getElementById("userMenuButton");
    const userMenuDropdown = document.getElementById("userMenuDropdown");

    if (userMenuButton && userMenuDropdown) {
        userMenuButton.addEventListener("click", () => {
            userMenuDropdown.classList.toggle("hidden");
        });

        // Cerrar el menú si se hace clic fuera de él
        document.addEventListener("click", (e) => {
            if (
                !userMenuButton.contains(e.target) &&
                !userMenuDropdown.contains(e.target)
            ) {
                userMenuDropdown.classList.add("hidden");
            }
        });
    }
});
