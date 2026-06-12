document.addEventListener("DOMContentLoaded", () => {
  const renderSharedHeader = () => {
    const headerRoot = document.getElementById("siteHeader");
    if (!headerRoot) return;

    const currentPage =
      window.location.pathname.split("/").pop() || "index.html";
    const navLinks = [
      { href: "/index.html", label: "Home" },
      { href: "/services.html", label: "Services" },
      { href: "/fleet.html", label: "Fleet" },
      { href: "/about.html", label: "About Us" },
      { href: "/login.html", label: "Login" },
    ];

    const navItems = navLinks
      .map((link) => {
        const isActive = currentPage === link.href ? " active" : "";
        return `<li><a class="${isActive.trim()}" href="${link.href}">${link.label}</a></li>`;
      })
      .join("");

    headerRoot.innerHTML = `
      <header class="site-header">
        <a class="logo-link" href="index.html">Yazmate Ventures Limited</a>
        <nav>
          <ul>${navItems}</ul>
        </nav>
        <a href="booking.html" class="btn btn-red nav-cta">BOOK NOW</a>
      </header>
    `;
  };

  renderSharedHeader();

  // Login Form Handler
  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    const showPasswordToggle = document.getElementById("showPasswordToggle");
    const loginPassword = document.getElementById("loginPassword");
    if (showPasswordToggle && loginPassword) {
      showPasswordToggle.addEventListener("change", () => {
        loginPassword.type = showPasswordToggle.checked ? "text" : "password";
      });
    }

    loginForm.addEventListener("submit", async function (e) {
      e.preventDefault();
      const errorDiv = document.getElementById("loginError");
      const email = document.getElementById("loginEmail").value;
      const password = loginPassword.value;
      try {
        const loginUsernameEl = document.getElementById("loginUsername");
        const loginUsername = loginUsernameEl
          ? loginUsernameEl.value.trim()
          : "";
        const bodyData = loginUsername
          ? `username=${encodeURIComponent(loginUsername)}&password=${encodeURIComponent(password)}`
          : `email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`;

        const response = await fetch("/api/login.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: bodyData,
        });

        const data = await response.json();
        if (data.success) {
          if (data.role === "admin") {
            window.location.href = "/admin/dashboard.php";
          } else {
            window.location.href = "/dashboard.html";
          }
        } else {
          errorDiv.textContent = data.message || "Login failed";
          errorDiv.style.display = "block";
        }
      } catch (error) {
        errorDiv.textContent = "An error occurred. Please try again.";
        errorDiv.style.display = "block";
      }
    });
  }

  // Register Form Handler
  const registerForm = document.getElementById("registerForm");
  if (registerForm) {
    registerForm.addEventListener("submit", async function (e) {
      e.preventDefault();
      const errorDiv = document.getElementById("registerError");
      const successDiv = document.getElementById("registerSuccess");
      const password = document.querySelector("input[name='password']").value;
      const passwordConfirm = document.querySelector(
        "input[name='password_confirm']",
      ).value;

      if (password !== passwordConfirm) {
        errorDiv.textContent = "Passwords do not match";
        errorDiv.style.display = "block";
        return;
      }

      const formData = new FormData(registerForm);
      try {
        const response = await fetch("/api/register.php", {
          method: "POST",
          body: formData,
        });

        const data = await response.json();
        if (data.success) {
          successDiv.textContent =
            "Registration successful! Redirecting to login...";
          successDiv.style.display = "block";
          setTimeout(() => (window.location.href = "login.html"), 2000);
        } else {
          errorDiv.textContent = data.message || "Registration failed";
          errorDiv.style.display = "block";
        }
      } catch (error) {
        errorDiv.textContent = "An error occurred. Please try again.";
        errorDiv.style.display = "block";
      }
    });
  }

  // Booking Form Handler
  const bookingForm = document.getElementById("bookingForm");
  if (bookingForm) {
    bookingForm.addEventListener("submit", async function (e) {
      e.preventDefault();

      const formData = {
        vehicle_id: document.querySelector("select[name='vehicle_id']").value,
        pickup: document.querySelector("input[name='pickup']").value.trim(),
        destination: document
          .querySelector("input[name='destination']")
          .value.trim(),
        service: document.querySelector("select[name='service']").value,
        date: document.querySelector("input[name='date']").value,
        time: document.querySelector("input[name='time']").value,
      };

      try {
        const response = await fetch("/api/booking.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: new URLSearchParams(formData),
        });

        const data = await response.json();
        if (!response.ok) {
          if (response.status === 401 || response.status === 403) {
            alert("You must be logged in to book. Redirecting to login.");
            window.location.href = "login.html";
            return;
          }
          throw new Error(data.message || "Booking failed");
        }

        document.getElementById("bookingStatus").innerHTML =
          "Booking submitted successfully. Booking ID: " + data.booking_id;
        bookingForm.reset();
      } catch (error) {
        alert(
          error.message || "An error occurred while submitting your booking",
        );
      }
    });
  }

  // Contact Form Handler
  const contactForm = document.getElementById("contactForm");
  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      e.preventDefault();
      alert("Thank you. We shall contact you shortly.");
      contactForm.reset();
    });
  }

  // Vehicle Search
  const vehicleSearch = document.getElementById("vehicleSearch");
  if (vehicleSearch) {
    vehicleSearch.addEventListener("keyup", () => {
      const value = vehicleSearch.value.toLowerCase();
      document.querySelectorAll(".fleet-card").forEach((card) => {
        card.style.display = card.innerText.toLowerCase().includes(value)
          ? "block"
          : "none";
      });
    });
  }

  // Calendar
  const calendarEl = document.getElementById("calendar");
  if (calendarEl && typeof FullCalendar !== "undefined") {
    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: "dayGridMonth",
    });
    calendar.render();
  }
});
