// Character counter
const textarea = document.querySelector('textarea[name="message"]');
const charCount = document.getElementById('char-count');
if (textarea && charCount) {
  textarea.addEventListener('input', () => {
    charCount.textContent = textarea.value.length;
    if (textarea.value.length > 900) charCount.style.color = '#EF4444';
    else charCount.style.color = '';
  });
  textarea.setAttribute('maxlength', '1000');
}

// Form submission via AJAX → send_mail.php
const contactForm = document.getElementById('contact-form');
const submitBtn = document.getElementById('submit-btn');
const btnText = document.getElementById('btn-text');
const btnLoading = document.getElementById('btn-loading');
const formSuccess = document.getElementById('form-success');
const formError = document.getElementById('form-error');
const errorMsg = document.getElementById('error-msg');

if (contactForm) {
  contactForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    // Client-side validation
    const required = contactForm.querySelectorAll('[required]');
    let valid = true;
    required.forEach(field => {
      field.style.borderColor = '';
      if (!field.value.trim()) {
        field.style.borderColor = '#EF4444';
        field.style.boxShadow = '0 0 0 3px rgba(239,68,68,0.1)';
        valid = false;
      }
    });

    if (!valid) return;

    // Show loading
    btnText.style.display = 'none';
    btnLoading.style.display = 'inline-flex';
    submitBtn.disabled = true;
    formSuccess.style.display = 'none';
    formError.style.display = 'none';

    try {
      const formData = new FormData(contactForm);
      const res = await fetch('send_mail.php', {
        method: 'POST',
        body: formData
      });

      const data = await res.json();

      if (data.success) {
        formSuccess.style.display = 'flex';
        contactForm.reset();
        if (charCount) charCount.textContent = '0';
        formSuccess.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      } else {
        errorMsg.textContent = data.message || 'Something went wrong. Please try again.';
        formError.style.display = 'flex';
      }
    } catch (err) {
      errorMsg.textContent = 'Network error. Please email me directly at souravrrr75@gmail.com';
      formError.style.display = 'flex';
    } finally {
      btnText.style.display = 'inline-flex';
      btnLoading.style.display = 'none';
      submitBtn.disabled = false;
    }
  });

  // Remove red border on input
  contactForm.querySelectorAll('input, textarea, select').forEach(field => {
    field.addEventListener('input', () => {
      field.style.borderColor = '';
      field.style.boxShadow = '';
    });
  });
}
