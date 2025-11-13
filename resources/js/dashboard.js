const nav = document.querySelector("nav"),
              menuBtns = document.querySelectorAll(".menu-icon"),
              overlay = document.querySelector(".overlay");

        menuBtns.forEach((menuBtn) => {
            menuBtn.addEventListener("click", () => {
                nav.classList.toggle("open");
            });
        });

        overlay.addEventListener("click", () => {
            nav.classList.remove("open");
        });