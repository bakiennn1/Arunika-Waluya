function updateClock() {
    const now = new Date();
    const options = {
        timeZone: 'Asia/Jakarta',
        hour12: false,
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    };
    const timeString = now.toLocaleTimeString('en-US', options);
    const clockElement = document.getElementById('liveClock');
    
    if (clockElement) {
        clockElement.innerText = timeString + ' WIB';
    }
}

setInterval(updateClock, 1000);
updateClock();
