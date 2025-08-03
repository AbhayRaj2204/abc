// Admin Panel JavaScript
document.addEventListener("DOMContentLoaded", () => {
  // Sidebar toggle for mobile
  const sidebarToggle = document.querySelector(".sidebar-toggle")
  const sidebar = document.querySelector(".sidebar")

  if (sidebarToggle) {
    sidebarToggle.addEventListener("click", () => {
      sidebar.classList.toggle("show")
    })
  }

  // Auto-hide alerts
  const alerts = document.querySelectorAll(".alert")
  alerts.forEach((alert) => {
    setTimeout(() => {
      alert.style.opacity = "0"
      setTimeout(() => {
        alert.remove()
      }, 300)
    }, 5000)
  })

  // Confirm delete actions
  const deleteButtons = document.querySelectorAll(".btn-delete")
  deleteButtons.forEach((button) => {
    button.addEventListener("click", (e) => {
      if (!confirm("Are you sure you want to delete this item?")) {
        e.preventDefault()
      }
    })
  })

  // Image upload preview
  const imageInputs = document.querySelectorAll('input[type="file"][accept*="image"]')
  imageInputs.forEach((input) => {
    input.addEventListener("change", (e) => {
      const file = e.target.files[0]
      if (file) {
        const reader = new FileReader()
        reader.onload = (e) => {
          let preview = input.parentNode.querySelector(".image-preview")
          if (!preview) {
            preview = document.createElement("img")
            preview.className = "image-preview"
            input.parentNode.appendChild(preview)
          }
          preview.src = e.target.result
        }
        reader.readAsDataURL(file)
      }
    })
  })

  // Form validation
  const forms = document.querySelectorAll("form[data-validate]")
  forms.forEach((form) => {
    form.addEventListener("submit", (e) => {
      const requiredFields = form.querySelectorAll("[required]")
      let isValid = true

      requiredFields.forEach((field) => {
        if (!field.value.trim()) {
          field.classList.add("is-invalid")
          isValid = false
        } else {
          field.classList.remove("is-invalid")
        }
      })

      if (!isValid) {
        e.preventDefault()
        showAlert("Please fill in all required fields", "danger")
      }
    })
  })

  // Search functionality
  const searchInputs = document.querySelectorAll(".search-input")
  searchInputs.forEach((input) => {
    input.addEventListener("input", function () {
      const searchTerm = this.value.toLowerCase()
      const table = this.closest(".card").querySelector("table tbody")
      const rows = table.querySelectorAll("tr")

      rows.forEach((row) => {
        const text = row.textContent.toLowerCase()
        if (text.includes(searchTerm)) {
          row.style.display = ""
        } else {
          row.style.display = "none"
        }
      })
    })
  })

  // Auto-generate slug from name
  const nameInputs = document.querySelectorAll('input[name="name"]')
  nameInputs.forEach((nameInput) => {
    const slugInput = nameInput.form.querySelector('input[name="slug"]')
    if (slugInput) {
      nameInput.addEventListener("input", function () {
        const slug = this.value
          .toLowerCase()
          .trim()
          .replace(/[^a-z0-9-]/g, "-")
          .replace(/-+/g, "-")
          .replace(/^-|-$/g, "")
        slugInput.value = slug
      })
    }
  })

  // AJAX form submission
  const ajaxForms = document.querySelectorAll("form[data-ajax]")
  ajaxForms.forEach((form) => {
    form.addEventListener("submit", (e) => {
      e.preventDefault()

      const formData = new FormData(form)
      const submitBtn = form.querySelector('button[type="submit"]')
      const originalText = submitBtn.innerHTML

      submitBtn.innerHTML = '<span class="loading"></span> Processing...'
      submitBtn.disabled = true

      fetch(form.action, {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            showAlert(data.message, "success")
            if (data.redirect) {
              setTimeout(() => {
                window.location.href = data.redirect
              }, 1500)
            } else {
              form.reset()
              const modal = form.closest(".modal")
              if (modal) {
                const bootstrap = window.bootstrap // Declare bootstrap variable
                bootstrap.Modal.getInstance(modal).hide()
              }
              setTimeout(() => {
                location.reload()
              }, 1500)
            }
          } else {
            showAlert(data.message, "danger")
          }
        })
        .catch((error) => {
          console.error("Error:", error)
          showAlert("An error occurred. Please try again.", "danger")
        })
        .finally(() => {
          submitBtn.innerHTML = originalText
          submitBtn.disabled = false
        })
    })
  })
})

// Utility functions
function showAlert(message, type = "info") {
  const alertContainer = document.querySelector(".alert-container") || document.body
  const alert = document.createElement("div")
  alert.className = `alert alert-${type} alert-dismissible fade show`
  alert.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `

  alertContainer.insertBefore(alert, alertContainer.firstChild)

  setTimeout(() => {
    alert.remove()
  }, 5000)
}

function formatPrice(price) {
  return new Intl.NumberFormat("en-IN", {
    style: "currency",
    currency: "INR",
  }).format(price)
}

function formatDate(dateString) {
  return new Date(dateString).toLocaleDateString("en-IN", {
    year: "numeric",
    month: "short",
    day: "numeric",
  })
}

// DataTable initialization
const $ = window.jQuery // Declare $ variable
if (typeof $ !== "undefined" && $.fn.DataTable) {
  $(".data-table").DataTable({
    responsive: true,
    pageLength: 25,
    order: [[0, "desc"]],
    language: {
      search: "Search:",
      lengthMenu: "Show _MENU_ entries",
      info: "Showing _START_ to _END_ of _TOTAL_ entries",
      paginate: {
        first: "First",
        last: "Last",
        next: "Next",
        previous: "Previous",
      },
    },
  })
}
