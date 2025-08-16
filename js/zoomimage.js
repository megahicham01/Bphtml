document.querySelector(".image-container img").addEventListener("mousemove", function(event) {
    let x = event.offsetX / this.width * 100;
    let y = event.offsetY / this.height * 100;
    this.style.transformOrigin = `${x}% ${y}%`;
    this.style.transform = "scale(2)";
});

document.querySelector(".image-container img").addEventListener("mouseleave", function() {
    this.style.transform = "scale(1)";
});


