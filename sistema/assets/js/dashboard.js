// Dashboard functionality
document.addEventListener("DOMContentLoaded", () => {
  // Animate cards on load
  const cards = document.querySelectorAll(".dashboard-card")
  cards.forEach((card, index) => {
    card.style.opacity = "0"
    card.style.transform = "translateY(20px)"

    setTimeout(() => {
      card.style.transition = "opacity 0.5s ease, transform 0.5s ease"
      card.style.opacity = "1"
      card.style.transform = "translateY(0)"
    }, index * 100)
  })

  // Update time every second
  updateTime()
  setInterval(updateTime, 1000)
})

function updateTime() {
  const now = new Date()
  const timeString = now.toLocaleTimeString("es-PE", {
    hour: "2-digit",
    minute: "2-digit",
    second: "2-digit",
  })

  const timeElement = document.getElementById("currentTime")
  if (timeElement) {
    timeElement.textContent = timeString
  }
}

// Refresh data every 30 seconds
setInterval(() => {
  location.reload()
}, 30000)
