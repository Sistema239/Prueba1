// Toggle password visibility
document.querySelector(".toggle-password")?.addEventListener("click", function () {
  const passwordInput = document.getElementById("password")
  const icon = this.querySelector("i")

  if (passwordInput.type === "password") {
    passwordInput.type = "text"
    icon.classList.remove("fa-eye")
    icon.classList.add("fa-eye-slash")
  } else {
    passwordInput.type = "password"
    icon.classList.remove("fa-eye-slash")
    icon.classList.add("fa-eye")
  }
})

// Form validation
document.querySelector(".login-form")?.addEventListener("submit", (e) => {
  const username = document.getElementById("username").value.trim()
  const password = document.getElementById("password").value.trim()
  const userType = document.getElementById("user_type").value

  if (!username || !password || !userType) {
    e.preventDefault()
    alert("Por favor, complete todos los campos.")
    return
  }

  if (password.length < 4) {
    e.preventDefault()
    alert("La contraseña debe tener al menos 4 caracteres.")
    return
  }
})

// Add loading state to login button
document.querySelector(".login-form")?.addEventListener("submit", function () {
  const button = this.querySelector(".btn-login")
  const originalText = button.innerHTML

  button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Iniciando sesión...'
  button.disabled = true

  // Reset button after 5 seconds if form doesn't submit
  setTimeout(() => {
    button.innerHTML = originalText
    button.disabled = false
  }, 5000)
})

// Auto-focus first input
document.addEventListener("DOMContentLoaded", () => {
  const firstInput = document.querySelector('input[type="text"]')
  if (firstInput) {
    firstInput.focus()
  }
})
