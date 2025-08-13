// js/script.js

// ==============================
// Auction Countdown Timer
// ==============================
<script>
document.addEventListener("DOMContentLoaded", () => {
    const timer = document.querySelector(".countdown-timer");

    if (timer) {
        function updateTimer() {
            const endTime = new Date(timer.getAttribute("data-endtime")).getTime();
            const now = new Date().getTime();
            const diff = endTime - now;

            if (diff <= 0) {
                timer.textContent = "Auction ended";
                return;
            }

            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            timer.textContent = `${days}d ${hours}h ${minutes}m ${seconds}s left`;
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    }
});
</script>

document.addEventListener('DOMContentLoaded', function () {
    const timers = document.querySelectorAll('.auction-countdown');

    timers.forEach(timer => {
        const endTime = new Date(timer.dataset.end).getTime();

        const interval = setInterval(() => {
            const now = new Date().getTime();
            const diff = endTime - now;

            if (diff <= 0) {
                timer.textContent = "⏰ Auction ended";
                timer.classList.add('text-danger');
                clearInterval(interval);
            } else {
                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                timer.textContent = `${days}d ${hours}h ${minutes}m ${seconds}s`;
            }
        }, 1000);
    });
});


// ==============================
// Real-Time Auction Status Checker
// ==============================
function checkAuctionEnd(auctionId, userId) {
    setInterval(() => {
        fetch(`/check_auction_status.php?auction_id=${auctionId}&user_id=${userId}`)
            .then(res => res.json())
            .then(data => {
                if (data.ended) {
                    if (data.winner == data.user) {
                        alert("🎉 Congratulations! You won this auction.");
                    } else {
                        alert("⏰ Auction ended. You did not win this time.");
                    }
                    location.reload();
                }
            });
    }, 10000); // every 10 seconds
}
