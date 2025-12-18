/* --- assets/script.js --- */
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi Jam Real-time
    const clockElement = document.getElementById('clock');
    if (clockElement) {
        function updateTime() {
            const now = new Date();
            // Format: 10:30:45 | 30/11/2025
            const timeString = now.toLocaleTimeString('id-ID');
            const dateString = now.toLocaleDateString('id-ID');
            clockElement.innerText = `${timeString} | ${dateString}`;
        }
        setInterval(updateTime, 1000);
        updateTime();
    }

    // Fungsi Toggle Password Global
    function togglePasswordVisibility(inputId, iconElement) {
        const input = document.getElementById(inputId);
        if (input) {
            if (input.type === "password") {
                input.type = "text";
                iconElement.innerText = "Sembunyikan"; // Bisa diganti icon mata dicoret jika pakai FontAwesome
            } else {
                input.type = "password";
                iconElement.innerText = "Tampilkan";
            }
        }
    }
});