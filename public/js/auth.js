(() => {
  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const canHover = window.matchMedia("(hover: hover)").matches;

  // 1. Subtle iOS Liquid Glass specular light tracking on desktop hover
  const aurora = document.querySelector(".auth-aurora");
  const lens = document.querySelector(".liquid-glass-lens");
  if (aurora && lens && canHover && !prefersReducedMotion) {
    aurora.addEventListener("pointermove", (event) => {
      const rect = lens.getBoundingClientRect();
      const x = Math.max(0, Math.min(100, ((event.clientX - rect.left) / rect.width) * 100));
      const y = Math.max(0, Math.min(100, ((event.clientY - rect.top) / rect.height) * 100));
      lens.style.setProperty("--glass-x", `${x.toFixed(1)}%`);
      lens.style.setProperty("--glass-y", `${y.toFixed(1)}%`);
    });

    aurora.addEventListener("pointerleave", () => {
      lens.style.setProperty("--glass-x", "18%");
      lens.style.setProperty("--glass-y", "16%");
    });
  }

  // 2. Password visibility toggles
  document.querySelectorAll("[data-toggle-password]").forEach((button) => {
    const targetId = button.getAttribute("data-toggle-password");
    const input = targetId ? document.getElementById(targetId) : null;
    if (!input) return;

    const iconShow = button.querySelector("[data-icon-show]");
    const iconHide = button.querySelector("[data-icon-hide]");

    button.addEventListener("click", () => {
      const reveal = input.type === "password";
      input.type = reveal ? "text" : "password";
      button.setAttribute("aria-pressed", String(reveal));
      button.setAttribute(
        "aria-label",
        reveal ? "Sembunyikan kata sandi" : "Tampilkan kata sandi"
      );
      if (iconShow) iconShow.toggleAttribute("hidden", reveal);
      if (iconHide) iconHide.toggleAttribute("hidden", !reveal);
      input.focus();
    });
  });

  // 3. Password strength indicator on Register page
  const strengthMeter = document.getElementById("password-strength-meter");
  const registerPassword = document.getElementById("password");
  if (strengthMeter && registerPassword) {
    const bars = strengthMeter.querySelectorAll(".pw-strength-bar");
    const label = document.getElementById("password-strength-label");

    const updateStrength = (value) => {
      let score = 0;
      if (value.length >= 6) score += 1;
      if (value.length >= 10) score += 1;
      if (/[A-Z]/.test(value) && /[0-9]/.test(value)) score += 1;
      if (/[^A-Za-z0-9]/.test(value)) score += 1;

      const classes = ["", "is-weak", "is-fair", "is-good", "is-strong"];
      const labels = [
        "Minimal 6 karakter; gabungkan huruf besar dan angka agar lebih aman.",
        "Kekuatan kata sandi: Lemah",
        "Kekuatan kata sandi: Cukup",
        "Kekuatan kata sandi: Baik",
        "Kekuatan kata sandi: Kuat",
      ];

      bars.forEach((bar, index) => {
        bar.className = "pw-strength-bar";
        if (score > 0 && index < score) {
          bar.classList.add(classes[score]);
        }
      });

      if (label) {
        label.textContent = value.length === 0 ? labels[0] : labels[score];
      }
    };

    registerPassword.addEventListener("input", (event) => {
      updateStrength(event.target.value);
    });
  }

  // 4. Client-side guard + submit loading feedback
  const form = document.querySelector("[data-auth-form]");
  const submitBtn = document.querySelector("[data-auth-submit]");
  const submitLabel = document.querySelector("[data-submit-label]");
  const submitSpinner = document.querySelector("[data-submit-spinner]");

  if (form && submitBtn) {
    const defaultLabel = submitLabel ? submitLabel.textContent : "";

    const resetButton = () => {
      submitBtn.disabled = false;
      if (submitLabel && defaultLabel) submitLabel.textContent = defaultLabel;
      if (submitSpinner) submitSpinner.hidden = true;
    };

    window.addEventListener("pageshow", resetButton);

    const setFieldError = (input, message) => {
      const errorEl = document.getElementById(`${input.id}-client-error`);
      if (!errorEl) return;
      const textSpan = errorEl.querySelector("span");
      if (message) {
        input.setAttribute("aria-invalid", "true");
        if (textSpan) textSpan.textContent = message;
        errorEl.hidden = false;
      } else {
        input.removeAttribute("aria-invalid");
        errorEl.hidden = true;
      }
    };

    form.querySelectorAll("input").forEach((input) => {
      input.addEventListener("input", () => setFieldError(input, ""));
    });

    form.addEventListener("submit", (event) => {
      let firstInvalid = null;

      const emailField = form.querySelector('input[type="email"]');
      if (emailField) {
        const val = emailField.value.trim();
        if (!val || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
          setFieldError(emailField, "Masukkan alamat email yang valid.");
          firstInvalid = firstInvalid || emailField;
        }
      }

      const passwordField = form.querySelector("#password");
      if (passwordField) {
        const minLen = Number(passwordField.getAttribute("minlength") || "1");
        if (!passwordField.value) {
          setFieldError(passwordField, "Kata sandi wajib diisi.");
          firstInvalid = firstInvalid || passwordField;
        } else if (passwordField.value.length < minLen) {
          setFieldError(passwordField, `Kata sandi minimal ${minLen} karakter.`);
          firstInvalid = firstInvalid || passwordField;
        }
      }

      const confirmField = form.querySelector("#password_confirmation");
      if (confirmField && passwordField) {
        if (!confirmField.value) {
          setFieldError(confirmField, "Konfirmasi kata sandi wajib diisi.");
          firstInvalid = firstInvalid || confirmField;
        } else if (confirmField.value !== passwordField.value) {
          setFieldError(confirmField, "Konfirmasi kata sandi tidak cocok.");
          firstInvalid = firstInvalid || confirmField;
        }
      }

      const namaField = form.querySelector("#nama");
      if (namaField && !namaField.value.trim()) {
        setFieldError(namaField, "Nama lengkap wajib diisi.");
        firstInvalid = firstInvalid || namaField;
      }

      if (firstInvalid) {
        event.preventDefault();
        firstInvalid.focus();
        return;
      }

      submitBtn.disabled = true;
      if (submitLabel) {
        submitLabel.textContent =
          submitBtn.getAttribute("data-loading-label") || "Memproses...";
      }
      if (submitSpinner) submitSpinner.hidden = false;
    });
  }
})();
