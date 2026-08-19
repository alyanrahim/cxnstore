// =========================================================
// ALYAN & ROHAIL - JAVASCRIPT
// =========================================================

document.addEventListener("DOMContentLoaded", function () {

    // -----------------------------------------------------
    // Confirm Delete
    // -----------------------------------------------------

    const deleteLinks =
        document.querySelectorAll(".delete-product");

    deleteLinks.forEach(function (link) {

        link.addEventListener("click", function (event) {

            const confirmed = confirm(
                "Are you sure you want to delete this product?"
            );

            if (!confirmed) {
                event.preventDefault();
            }

        });

    });


    // -----------------------------------------------------
    // Auto hide messages
    // -----------------------------------------------------

    const messages =
        document.querySelectorAll(".success-message, .error-message");

    messages.forEach(function (message) {

        setTimeout(function () {

            message.style.opacity = "0";

            setTimeout(function () {
                message.remove();
            }, 500);

        }, 5000);

    });


    // -----------------------------------------------------
    // Mobile navigation
    // -----------------------------------------------------

    const menuButton =
        document.querySelector(".mobile-menu");

    const navigation =
        document.querySelector(".navbar nav");

    if (menuButton && navigation) {

        menuButton.addEventListener("click", function () {

            navigation.classList.toggle("show");

        });

    }


    // -----------------------------------------------------
    // Prevent double order submission
    // -----------------------------------------------------

    const checkoutForm =
        document.querySelector(
            'form[action="place_order.php"]'
        );

    if (checkoutForm) {

        checkoutForm.addEventListener(
            "submit",
            function () {

                const button =
                    checkoutForm.querySelector(
                        'button[type="submit"]'
                    );

                if (button) {

                    button.disabled = true;

                    button.innerText =
                        "Processing Order...";

                }

            }
        );

    }


    // -----------------------------------------------------
    // Smooth scroll
    // -----------------------------------------------------

    document.querySelectorAll(
        'a[href^="#"]'
    ).forEach(function (link) {

        link.addEventListener(
            "click",
            function (event) {

                const targetId =
                    this.getAttribute("href");

                if (
                    targetId &&
                    targetId !== "#"
                ) {

                    const target =
                        document.querySelector(
                            targetId
                        );

                    if (target) {

                        event.preventDefault();

                        target.scrollIntoView({
                            behavior: "smooth"
                        });

                    }

                }

            }
        );

    });

});
