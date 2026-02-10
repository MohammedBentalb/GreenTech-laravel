let isLoggedIn = false;

document.addEventListener("DOMContentLoaded", () => {
    // Mobile menu toggle
    const mobileMenuButton = document.querySelector("button.md\\:hidden");
    const mobileMenu = document.getElementById("mobileMenu");
    const mobileMenuIcon = document.getElementById("mobileMenuIcon");

    mobileMenuButton.addEventListener("click", () => {
        mobileMenu.classList.toggle("hidden");
        mobileMenuIcon.classList.toggle("fa-bars");
        mobileMenuIcon.classList.toggle("fa-times");
    });

    // Desktop dropdown toggle
    const desktopDropdownButton = document.querySelector(
        "#authDropdown > button",
    );
    const desktopDropdownMenu = document.getElementById("desktopDropdownMenu");

    if (desktopDropdownButton) {
        desktopDropdownButton.addEventListener("click", (e) => {
            e.stopPropagation(); // Prevent closing immediately from window click
            desktopDropdownMenu.classList.toggle("hidden");
        });
    }

    // Mobile dropdown toggle
    const mobileDropdownButton = document.querySelector(
        "#mobileAuthActions > button",
    );
    const mobileDropdownMenu = document.getElementById("mobileDropdown");

    if (mobileDropdownButton) {
        mobileDropdownButton.addEventListener("click", () => {
            mobileDropdownMenu.classList.toggle("hidden");
        });
    }

    // Close desktop dropdown on click outside
    window.addEventListener("click", (event) => {
        if (!event.target.closest("#authDropdown")) {
            if (
                desktopDropdownMenu &&
                !desktopDropdownMenu.classList.contains("hidden")
            ) {
                desktopDropdownMenu.classList.add("hidden");
            }
        }
    });
});
