document.addEventListener("DOMContentLoaded", () => {
  const getById = (id) => document.getElementById(id);
  const query = (selector) => document.querySelector(selector);

  let pageBannerTimeout = null;

  const getOrCreatePageBanner = () => {
    let banner = getById("pageBanner");
    if (!banner) {
      banner = document.createElement("div");
      banner.id = "pageBanner";
      banner.style.cssText =
        "padding:12px 16px;background:#fff3cd;color:#856404;border:1px solid #ffeeba;font-size:0.95rem;display:none;";
      document.body.insertBefore(banner, document.body.firstChild);
    }
    return banner;
  };

  const showPageBanner = (message, duration = 5000) => {
    const banner = getOrCreatePageBanner();
    if (pageBannerTimeout) {
      clearTimeout(pageBannerTimeout);
      pageBannerTimeout = null;
    }
    banner.textContent = message;
    banner.style.display = "block";
    if (duration > 0) {
      pageBannerTimeout = setTimeout(() => {
        hidePageBanner();
      }, duration);
    }
  };

  const hidePageBanner = () => {
    const banner = getById("pageBanner");
    if (!banner) return;
    banner.style.display = "none";
    banner.textContent = "";
    if (pageBannerTimeout) {
      clearTimeout(pageBannerTimeout);
      pageBannerTimeout = null;
    }
  };

  const hideMessage = (element) => {
    if (!element) return;
    element.textContent = "";
    element.style.display = "none";
  };

  const parseJson = (text) => {
    try {
      return text ? JSON.parse(text) : {};
    } catch (error) {
      console.warn("Failed to parse JSON response:", error, text);
      return {};
    }
  };

  const showMessage = (element, message) => {
    if (!element) return;
    element.textContent = message;
    element.style.display = "block";
  };

  const renderSharedHeader = () => {
    const headerRoot = getById("siteHeader");
    if (!headerRoot) return;

    const currentPage =
      window.location.pathname.toLowerCase().split("/").pop() || "index.html";
    const navLinks = [
      { href: "/index.html", label: "Home" },
      { href: "/services.html", label: "Services" },
      { href: "/fleet.html", label: "Fleet" },
      { href: "/about.html", label: "About Us" },
      { href: "/login.html", label: "Login" },
    ];

    const navItems = navLinks
      .map((link) => {
        const linkPage = link.href.split("/").pop().toLowerCase();
        const isActive = currentPage === linkPage ? " active" : "";
        return `<li><a class="${isActive.trim()}" href="${link.href}">${link.label}</a></li>`;
      })
      .join("");

    headerRoot.innerHTML = `
      <header class="site-header">
        <a class="logo-link" href="/index.html">Yazmate Ventures Limited</a>
        <nav>
          <ul>${navItems}</ul>
        </nav>
        <a href="/booking.html" class="btn btn-red nav-cta">BOOK NOW</a>
      </header>
    `;
  };

  renderSharedHeader();

  if (!getById("siteHeader")) {
    console.warn("Site header element not found. Header rendering skipped.");
    showPageBanner(
      "Header is unavailable on this page. Navigation has been skipped.",
    );
  }

  const loginForm = getById("loginForm");
  if (loginForm) {
    const showPasswordToggle = getById("showPasswordToggle");
    const loginPassword = getById("loginPassword");
    if (showPasswordToggle && loginPassword) {
      showPasswordToggle.addEventListener("change", () => {
        loginPassword.type = showPasswordToggle.checked ? "text" : "password";
      });
    }

    loginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const errorDiv = getById("loginError");
      const emailInput = getById("loginEmail");
      const email = emailInput ? emailInput.value.trim() : "";
      const password = loginPassword ? loginPassword.value.trim() : "";

      if (!password || (!email && !getById("loginUsername")?.value.trim())) {
        showMessage(errorDiv, "Please enter valid login credentials.");
        return;
      }

      const loginUsernameInput = getById("loginUsername");
      const loginUsername = loginUsernameInput
        ? loginUsernameInput.value.trim()
        : "";
      const bodyData = loginUsername
        ? `username=${encodeURIComponent(loginUsername)}&password=${encodeURIComponent(password)}`
        : `email=${encodeURIComponent(email)}&password=${encodeURIComponent(password)}`;

      try {
        const response = await fetch("/api/login.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: bodyData,
        });

        const text = await response.text();
        const data = parseJson(text);

        if (!response.ok) {
          showMessage(errorDiv, data.message || "Login failed.");
          return;
        }

        if (data.success) {
          window.location.href =
            data.role === "admin" ? "/admin/dashboard.php" : "/dashboard.html";
        } else {
          showMessage(errorDiv, data.message || "Login failed.");
        }
      } catch (error) {
        showMessage(errorDiv, "An error occurred. Please try again.");
        console.error("Login error:", error);
      }
    });
  }

  const registerForm = getById("registerForm");
  if (registerForm) {
    registerForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const errorDiv = getById("registerError");
      const successDiv = getById("registerSuccess");
      const passwordInput = query("input[name='password']");
      const passwordConfirmInput = query("input[name='password_confirm']");

      if (!passwordInput || !passwordConfirmInput) {
        showMessage(errorDiv, "Registration form is incomplete.");
        return;
      }

      const password = passwordInput.value;
      const passwordConfirm = passwordConfirmInput.value;
      if (password !== passwordConfirm) {
        showMessage(errorDiv, "Passwords do not match.");
        return;
      }

      try {
        const response = await fetch("/api/register.php", {
          method: "POST",
          body: new FormData(registerForm),
        });

        const text = await response.text();
        const data = parseJson(text);

        if (response.ok && data.success) {
          if (successDiv) {
            successDiv.textContent =
              "Registration successful! Redirecting to login...";
            successDiv.style.display = "block";
          }
          setTimeout(() => (window.location.href = "/login.html"), 2000);
        } else {
          showMessage(errorDiv, data.message || "Registration failed.");
        }
      } catch (error) {
        showMessage(errorDiv, "An error occurred. Please try again.");
        console.error("Registration error:", error);
      }
    });
  }

  const bookingForm = getById("bookingForm");
  if (bookingForm) {
    bookingForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const bookingStatus = getById("bookingStatus");
      const vehicleIdEl = query("select[name='vehicle_id']");
      const pickupEl = query("input[name='pickup']");
      const destinationEl = query("input[name='destination']");
      const serviceEl = query("select[name='service']");
      const dateEl = query("input[name='date']");
      const timeEl = query("input[name='time']");

      if (
        !vehicleIdEl ||
        !pickupEl ||
        !destinationEl ||
        !serviceEl ||
        !dateEl ||
        !timeEl
      ) {
        alert("Booking form is incomplete. Please reload the page.");
        return;
      }

      const formData = new URLSearchParams({
        vehicle_id: vehicleIdEl.value,
        pickup: pickupEl.value.trim(),
        destination: destinationEl.value.trim(),
        service: serviceEl.value,
        date: dateEl.value,
        time: timeEl.value,
      });

      try {
        const response = await fetch("/api/booking.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: formData,
        });

        const text = await response.text();
        const data = parseJson(text);

        if (!response.ok) {
          if (response.status === 401 || response.status === 403) {
            alert("You must be logged in to book. Redirecting to login.");
            window.location.href = "/login.html";
            return;
          }
          throw new Error(data.message || "Booking failed.");
        }

        if (bookingStatus) {
          bookingStatus.textContent = `Booking submitted successfully. Booking ID: ${data.booking_id || "N/A"}`;
          bookingStatus.style.color = "green";
        }
        bookingForm.reset();
      } catch (error) {
        alert(
          error.message || "An error occurred while submitting your booking.",
        );
        console.error("Booking error:", error);
      }
    });
  }

  const contactForm = getById("contactForm");
  if (contactForm) {
    contactForm.addEventListener("submit", (e) => {
      e.preventDefault();
      alert("Thank you. We shall contact you shortly.");
      contactForm.reset();
    });
  }

  const vehicleSearch = getById("vehicleSearch");
  if (vehicleSearch) {
    vehicleSearch.addEventListener("input", () => {
      const value = vehicleSearch.value.toLowerCase();
      document.querySelectorAll(".fleet-card").forEach((card) => {
        card.style.display = card.innerText.toLowerCase().includes(value)
          ? "block"
          : "none";
      });
    });
  }

  const calendarEl = getById("calendar");
  if (calendarEl && typeof FullCalendar !== "undefined") {
    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: "dayGridMonth",
    });
    calendar.render();
  }
});
