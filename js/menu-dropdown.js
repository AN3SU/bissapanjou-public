document.addEventListener("DOMContentLoaded", function () {
    const acc = document.getElementsByClassName("dropdown-button");

    for (let i = 0; i < acc.length; i++) {
        acc[i].addEventListener("click", function () {

            for (let j = 0; j < acc.length; j++) {
                if (acc[j] !== this) {
                    acc[j].classList.remove("active");
                    acc[j].nextElementSibling.style.maxHeight = null;
                }
            }

            const panel = this.nextElementSibling;

            this.classList.toggle("active");
            if (panel.style.maxHeight) {
                panel.style.maxHeight = null;
            } else {
                panel.style.maxHeight = panel.scrollHeight + "px";
            }
        });
    }
});