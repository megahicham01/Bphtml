
document.getElementById("video").addEventListener("change", function(event) {
    const file = event.target.files[0];

    if (file) {
        const video = document.createElement("video");
        video.preload = "metadata";

        video.onloadedmetadata = function() {
            window.URL.revokeObjectURL(video.src);
            if (video.duration > 30) {
                alert("⚠ La vidéo ne doit pas dépasser 30 secondes !");
                event.target.value = ""; // Efface le fichier sélectionné
            }
        };

        video.src = URL.createObjectURL(file);
    }
});