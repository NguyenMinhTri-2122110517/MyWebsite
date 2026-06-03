document.addEventListener("DOMContentLoaded", function () {
    const groups = document.querySelectorAll(".img-group");

    groups.forEach((group) => {
        const input = group.querySelector(".img-input");
        const preview = group.querySelector(".img-preview");

        if (!input || !preview) return;

        input.addEventListener("change", function () {
            preview.innerHTML = "";

            const files = Array.from(this.files || []);
            files.forEach((file) => {
                if (!file.type.startsWith("image/")) return;

                const img = document.createElement("img");
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                img.style.maxWidth = "150px";
                img.style.margin = "5px";
                img.style.border = "1px solid #ddd";
                img.style.padding = "4px";
                img.style.borderRadius = "6px";

                preview.appendChild(img);
            });
        });
    });
});