
for (let i = 1; i <= 4; i++) {
    const input = document.getElementById(`input_image${i}`);
    const span = document.getElementById(`file_name${i}`);

    input.addEventListener("change", function () {
        if (this.files && this.files[0]) {
            span.textContent = this.files[0].name;
        } else {
            span.textContent = "لم يتم اختيار ملف";
        }
    });
}
