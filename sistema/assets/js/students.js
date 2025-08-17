// Búsqueda en tiempo real
document.getElementById("searchInput")?.addEventListener("input", function () {
  const searchTerm = this.value.toLowerCase()
  const table = document.getElementById("studentsTable")
  const rows = table.getElementsByTagName("tbody")[0].getElementsByTagName("tr")

  for (let i = 0; i < rows.length; i++) {
    const row = rows[i]
    const cells = row.getElementsByTagName("td")
    let found = false

    for (let j = 0; j < cells.length - 1; j++) {
      // -1 para excluir la columna de acciones
      if (cells[j].textContent.toLowerCase().includes(searchTerm)) {
        found = true
        break
      }
    }

    row.style.display = found ? "" : "none"
  }
})

// Validación del formulario
document.querySelector("form")?.addEventListener("submit", (e) => {
  const dni = document.getElementById("dni").value
  const firstName = document.getElementById("first_name").value.trim()
  const lastName = document.getElementById("last_name").value.trim()
  const grade = document.getElementById("grade").value
  const section = document.getElementById("section").value

  if (dni.length !== 8 || !/^\d+$/.test(dni)) {
    e.preventDefault()
    alert("El DNI debe tener exactamente 8 dígitos numéricos.")
    return
  }

  if (!firstName || !lastName) {
    e.preventDefault()
    alert("Los nombres y apellidos son obligatorios.")
    return
  }

  if (!grade || !section) {
    e.preventDefault()
    alert("Debe seleccionar el grado y la sección.")
    return
  }
})

// Auto-hide alerts
document.addEventListener("DOMContentLoaded", () => {
  const alerts = document.querySelectorAll(".alert")
  alerts.forEach((alert) => {
    setTimeout(() => {
      alert.style.opacity = "0"
      alert.style.transform = "translateY(-20px)"
      setTimeout(() => {
        alert.remove()
      }, 300)
    }, 5000)
  })
})
