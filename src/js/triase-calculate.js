function ambilDataStatistik() {
    fetch('src/controllers/triase-controller.php')
    .then(response => response.json()) 
    .then(data => {
        document.getElementById('statRed').innerText = data.Red;
        document.getElementById('statYellow').innerText = data.Yellow;
        document.getElementById('statGreen').innerText = data.Green;
        document.getElementById('statBlack').innerText = data.Black;
        document.getElementById('statTotal').innerText = data.Red + data.Yellow + data.Green + data.Black
    })
    .catch(error => console.error('Error ambil data:', error));
}

ambilDataStatistik();
setInterval(ambilDataStatistik, 5000);