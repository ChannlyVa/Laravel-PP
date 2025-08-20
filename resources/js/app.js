import Swal from "sweetalert2";
// import "./bootstrap";

window.toggleSidebar = function () {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");
    const isOpen = !sidebar.classList.contains("-translate-x-full");

    if (isOpen) {
        sidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");
    } else {
        sidebar.classList.remove("-translate-x-full");
        overlay.classList.remove("hidden");
    }
};

document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
        const sidebar = document.getElementById("sidebar");
        const overlay = document.getElementById("overlay");
        if (!sidebar.classList.contains("-translate-x-full")) {
            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");
        }
    }
});

window.Swal;

document.addEventListener("DOMContentLoaded", () => {
    // SweetAlert2 for error and success messages
    const successMessage = document.getElementById("success-message");
    const errorMessage = document.getElementById("error-message");
    if (successMessage && successMessage.textContent.trim() !== "") {
        Swal.fire({
            icon: "success",
            title: "Success",
            text: successMessage.textContent.trim(),
            confirmButtonText: "OK",
            timer: 2000,
        });
    }
    if (errorMessage && errorMessage.textContent.trim() !== "") {
        Swal.fire({
            icon: "error",
            title: "error",
            text: errorMessage.textContent.trim(),
            confirmButtonText: "OK",
            timer: 2000,
        });
    }

    // SweetAlert2 for delete confirmation
    document.querySelectorAll(".delete-form").forEach((form) => {
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            Swal.fire({
                title: "Are you sure?",
                text: "This action cannot be undone!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    document.querySelectorAll(".permission-group-header").forEach((header) => {
        const toggleIcon = header.querySelector(".toggle-icon");
        const content = header.nextElementSibling;
        const groupCheckbox = header.querySelector(".group-checkbox");

        // Start all groups expanded
        content.classList.add("max-h-screen");
        toggleIcon.classList.add("rotate-180");

        toggleIcon.addEventListener("click", (e) => {
            e.stopPropagation();
            if (content.classList.contains("max-h-0")) {
                content.classList.remove("max-h-0");
                content.classList.add("max-h-screen");
                toggleIcon.classList.add("rotate-180");
            } else {
                content.classList.remove("max-h-screen");
                content.classList.add("max-h-0");
                toggleIcon.classList.remove("rotate-180");
            }
        });

        header.addEventListener("click", (e) => {
            if (e.target === groupCheckbox || e.target.tagName === "LABEL")
                return;
            toggleIcon.click();
        });

        groupCheckbox.addEventListener("change", () => {
            content.querySelectorAll('input[type="checkbox"]').forEach((cb) => {
                cb.checked = groupCheckbox.checked;
            });
        });

        content.querySelectorAll('input[type="checkbox"]').forEach((cb) => {
            cb.addEventListener("change", () => {
                const allChecked = Array.from(
                    content.querySelectorAll('input[type="checkbox"]')
                ).every((c) => c.checked);
                groupCheckbox.checked = allChecked;
            });
        });

        // Handle the "Check All Permissions" checkbox
        const checkAllPermissionsCheckbox = document.getElementById(
            "check-all-permissions"
        );
        if (checkAllPermissionsCheckbox) {
            checkAllPermissionsCheckbox.addEventListener("change", () => {
                document
                    .querySelectorAll('input[name="permissions[]"]')
                    .forEach((cb) => {
                        cb.checked = checkAllPermissionsCheckbox.checked;
                    });
                document.querySelectorAll(".group-checkbox").forEach((cb) => {
                    cb.checked = checkAllPermissionsCheckbox.checked;
                });
            });
        }

        // Update "Check All Permissions" based on individual checkboxes
        document
            .querySelectorAll('input[name="permissions[]"]')
            .forEach((cb) => {
                cb.addEventListener("change", () => {
                    if (checkAllPermissionsCheckbox) {
                        const allPermissionsChecked = Array.from(
                            document.querySelectorAll(
                                'input[name="permissions[]"]'
                            )
                        ).every((c) => c.checked);
                        checkAllPermissionsCheckbox.checked =
                            allPermissionsChecked;
                    }
                });
            });
    });

    // Initialize group checkboxes on page load
    document.querySelectorAll(".permission-group-header").forEach((header) => {
        const groupCheckbox = header.querySelector(".group-checkbox");
        const content = header.nextElementSibling;
        const allPermissionsInGroup = Array.from(
            content.querySelectorAll('input[type="checkbox"]')
        );
        const allCheckedInGroup = allPermissionsInGroup.every(
            (cb) => cb.checked
        );
        groupCheckbox.checked = allCheckedInGroup;
    });

    // Initialize "Check All Permissions" checkbox on page load
    const checkAllPermissionsCheckbox = document.getElementById(
        "check-all-permissions"
    );
    if (checkAllPermissionsCheckbox) {
        const allPermissions = Array.from(
            document.querySelectorAll('input[name="permissions[]"]')
        );
        const allChecked = allPermissions.every((cb) => cb.checked);
        checkAllPermissionsCheckbox.checked = allChecked;
    }

    const profileButton = document.querySelector("#btn_show_profile");
    const profileDropdown = document.getElementById("profile-dropdown");

    if (profileButton && profileDropdown) {
        profileButton.addEventListener("click", () => {
            profileDropdown.classList.toggle("hidden");
            dropdownIcon.classList.toggle("rotate-180");
        });

        document.addEventListener("click", (event) => {
            if (
                !profileButton.contains(event.target) &&
                !profileDropdown.contains(event.target)
            ) {
                profileDropdown.classList.add("hidden");
            }
        });
    }
});
