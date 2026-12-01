document.addEventListener('DOMContentLoaded', () => {
  initProfileTabs();
  initProfileForms();
  initAvatarPreview();
});

function initProfileTabs() {
  const root = document.querySelector('[data-profile-tabs]');
  if (!root) return;

  const tabs = [...root.querySelectorAll('[data-tab]')];
  const panels = [...root.querySelectorAll('[data-panel]')];

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const name = tab.getAttribute('data-tab');
      tabs.forEach((item) => {
        const active = item === tab;
        item.classList.toggle('is-active', active);
        item.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      panels.forEach((panel) => {
        panel.classList.toggle('is-active', panel.getAttribute('data-panel') === name);
      });
    });
  });
}

function initProfileForms() {
  document.querySelectorAll('[data-profile-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      clearInvalid(form);
      let valid = true;
      const type = form.getAttribute('data-profile-form');

      if (type === 'nick') {
        const username = form.querySelector('[name="username"]');
        if (username && !/^[a-zA-Z0-9_]{3,50}$/.test(username.value.trim())) {
          markInvalid(username, '3–50 символов: латиница, цифры, _');
          valid = false;
        }
      }

      if (type === 'password') {
        const currentPassword = form.querySelector('[name="current_password"]');
        const password = form.querySelector('[name="password"]');
        const passwordConfirm = form.querySelector('[name="password_confirm"]');

        if (currentPassword && currentPassword.value.length < 1) {
          markInvalid(currentPassword, 'Введи текущий пароль');
          valid = false;
        }

        if (password && password.value.length < 6) {
          markInvalid(password, 'Минимум 6 символов');
          valid = false;
        }

        if (passwordConfirm && password && passwordConfirm.value !== password.value) {
          markInvalid(passwordConfirm, 'Пароли не совпадают');
          valid = false;
        }
      }

      if (type === 'avatar') {
        const avatar = form.querySelector('[name="avatar"]');
        if (avatar && (!avatar.files || avatar.files.length === 0)) {
          markInvalid(avatar, 'Выбери файл');
          valid = false;
        }
      }

      if (!valid) {
        event.preventDefault();
      }
    });
  });
}

function initAvatarPreview() {
  const input = document.querySelector('#avatar');
  const preview = document.querySelector('[data-avatar-preview]');
  if (!input || !preview) return;

  input.addEventListener('change', () => {
    const file = input.files && input.files[0];
    if (!file) return;

    if (!file.type.startsWith('image/')) {
      markInvalid(input, 'Нужен файл изображения');
      return;
    }

    const url = URL.createObjectURL(file);
    preview.innerHTML = `<img src="${url}" alt="">`;
  });
}

function clearInvalid(form) {
  form.querySelectorAll('.form-group').forEach((group) => {
    group.classList.remove('is-invalid');
  });
}

function markInvalid(input, message) {
  const group = input.closest('.form-group');
  if (!group) return;
  group.classList.add('is-invalid');
  const error = group.querySelector('.field-error');
  if (error) error.textContent = message;
}
