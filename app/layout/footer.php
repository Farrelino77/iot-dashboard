</div> <script>
    // Letakkan semua JavaScript yang dibutuhkan oleh halaman Anda di sini.
    // Contoh: logika untuk fetch data, dll.
    
    async function fetchData() {
        try {
            const response = await fetch('../read.php'); // Pastikan path ini benar
            if (!response.ok) throw new Error('Gagal fetch data');
            const data = await response.json();
            
            if (document.getElementById('temperature')) { document.getElementById('temperature').textContent = data.temperature ? `${data.temperature} °C` : '-- °C'; }
            if (document.getElementById('timestamp')) { document.getElementById('timestamp').textContent = data.timestamp || '--'; }
            if (document.getElementById('sisaPakan')) { document.getElementById('sisaPakan').textContent = data.sisaPakan ? `${data.sisaPakan} %` : '-- %'; }
        } catch (error) {
            console.error("Fetch Data Error:", error);
        }
    }

    setInterval(fetchData, 2000);
    window.onload = fetchData;
</script>
</body>
</html>