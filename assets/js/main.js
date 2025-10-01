async function fetchData() {
    try {
        const response = await fetch('../api/read.php');
        const data = await response.json();

        document.getElementById('temperature').textContent = data.temperature;
        document.getElementById('humidity').textContent = data.humidity;
        document.getElementById('timestamp').textContent = data.timestamp;
    } catch (error) {
        console.error('Error fetching data:', error);
    }
}

setInterval(fetchData, 1000);
fetchData();
