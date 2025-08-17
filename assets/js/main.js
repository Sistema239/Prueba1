// Mobile Navigation
const hamburger = document.querySelector(".hamburger")
const navMenu = document.querySelector(".nav-menu")

hamburger.addEventListener("click", () => {
  hamburger.classList.toggle("active")
  navMenu.classList.toggle("active")
})

// Close mobile menu when clicking on a link
document.querySelectorAll(".nav-menu a").forEach((n) =>
  n.addEventListener("click", () => {
    hamburger.classList.remove("active")
    navMenu.classList.remove("active")
  }),
)

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault()
    const target = document.querySelector(this.getAttribute("href"))
    if (target) {
      target.scrollIntoView({
        behavior: "smooth",
        block: "start",
      })
    }
  })
})

// Accordion functionality
document.querySelectorAll(".accordion-header").forEach((header) => {
  header.addEventListener("click", () => {
    const content = header.nextElementSibling
    const icon = header.querySelector("i")

    // Close all other accordions
    document.querySelectorAll(".accordion-content").forEach((otherContent) => {
      if (otherContent !== content) {
        otherContent.classList.remove("active")
        otherContent.previousElementSibling.querySelector("i").style.transform = "rotate(0deg)"
      }
    })

    // Toggle current accordion
    content.classList.toggle("active")
    icon.style.transform = content.classList.contains("active") ? "rotate(180deg)" : "rotate(0deg)"
  })
})

// News Carousel
let currentSlide = 0
const slides = document.querySelectorAll(".news-item")
const totalSlides = slides.length

function showSlide(index) {
  slides.forEach((slide) => slide.classList.remove("active"))
  slides[index].classList.add("active")
}

function nextSlide() {
  currentSlide = (currentSlide + 1) % totalSlides
  showSlide(currentSlide)
}

function prevSlide() {
  currentSlide = (currentSlide - 1 + totalSlides) % totalSlides
  showSlide(currentSlide)
}

// Carousel controls
document.querySelector(".carousel-btn.next")?.addEventListener("click", nextSlide)
document.querySelector(".carousel-btn.prev")?.addEventListener("click", prevSlide)

// Auto-advance carousel
setInterval(nextSlide, 5000)

// Dynamic date and efemérides
function updateEfemerides() {
  const today = new Date()
  const day = today.getDate()
  const month = today.getMonth() + 1

  const efemerides = {
    "1-1": "Año Nuevo - Inicio de un nuevo ciclo escolar",
    "14-2": "Día de San Valentín - Celebración del amor y la amistad",
    "8-3": "Día Internacional de la Mujer",
    "22-4": "Día de la Tierra - Cuidemos nuestro planeta",
    "1-5": "Día del Trabajador",
    "7-6": "Día de la Bandera del Perú",
    "28-7": "Día de la Independencia del Perú",
    "30-8": "Día de Santa Rosa de Lima",
    "23-9": "Día de la Juventud y la Primavera",
    "8-10": "Día de la Educación Física y el Deporte",
    "1-11": "Día de Todos los Santos",
    "25-12": "Navidad - Celebración del nacimiento de Jesús",
  }

  const key = `${day}-${month}`
  const efemeridesText = efemerides[key] || `Hoy es ${day} de ${getMonthName(month)} - ¡Un gran día para aprender!`

  const efemeridesElement = document.getElementById("efemerides")
  if (efemeridesElement) {
    efemeridesElement.textContent = efemeridesText
  }
}

function getMonthName(month) {
  const months = [
    "enero",
    "febrero",
    "marzo",
    "abril",
    "mayo",
    "junio",
    "julio",
    "agosto",
    "septiembre",
    "octubre",
    "noviembre",
    "diciembre",
  ]
  return months[month - 1]
}

// Initialize efemérides
updateEfemerides()

// Scroll animations
const observerOptions = {
  threshold: 0.1,
  rootMargin: "0px 0px -50px 0px",
}

const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = "1"
      entry.target.style.transform = "translateY(0)"
    }
  })
}, observerOptions)

// Observe elements for animation
document.querySelectorAll(".about-card, .service-card, .daily-card").forEach((el) => {
  el.style.opacity = "0"
  el.style.transform = "translateY(30px)"
  el.style.transition = "opacity 0.6s ease, transform 0.6s ease"
  observer.observe(el)
})

// Header scroll effect
window.addEventListener("scroll", () => {
  const header = document.querySelector(".header")
  if (window.scrollY > 100) {
    header.style.background = "rgba(220, 38, 38, 0.95)"
    header.style.backdropFilter = "blur(10px)"
  } else {
    header.style.background = "linear-gradient(135deg, var(--primary-color), var(--accent-color))"
    header.style.backdropFilter = "none"
  }
})
