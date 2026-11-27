document.addEventListener('DOMContentLoaded', () => {
  initAuthForm();
});

function initAuthForm() {
  const form = document.querySelector('[data-auth-form]');
  if (!form) return;

  form.addEventListener('submit', (event) => {
    let valid = true;

    form.querySelectorAll('.form-group').forEach((group) => {
      group.classList.remove('is-invalid');
    });

    const username = form.querySelector('[name="username"]');
    const email = form.querySelector('[name="email"]');
    const password = form.querySelector('[name="password"]');
    const passwordConfirm = form.querySelector('[name="password_confirm"]');

    if (username && username.value.trim().length < 3) {
      markInvalid(username, 'Минимум 3 символа');
      valid = false;
    }

    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
      markInvalid(email, 'Введите корректный email');
      valid = false;
    }

    if (password && password.value.length < 6) {
      markInvalid(password, 'Минимум 6 символов');
      valid = false;
    }

    if (passwordConfirm && passwordConfirm.value !== password.value) {
      markInvalid(passwordConfirm, 'Пароли не совпадают');
      valid = false;
    }

    if (!valid) {
      event.preventDefault();
    }
  });
}

function markInvalid(input, message) {
  const group = input.closest('.form-group');
  if (!group) return;
  group.classList.add('is-invalid');
  const error = group.querySelector('.field-error');
  if (error) error.textContent = message;
}
