/* ============================================================
   assets/js/main.js — Vanilla JavaScript
   Без внешних зависимостей
   ============================================================ */

(function () {
  'use strict';

  /* ----------------------------------------------------------
     1. Бургер-меню (мобильная навигация)
  ---------------------------------------------------------- */
  const burgerBtn = document.getElementById('burger-btn');
  const mainNav   = document.getElementById('main-nav');

  if (burgerBtn && mainNav) {
    burgerBtn.addEventListener('click', function () {
      const isOpen = mainNav.classList.toggle('is-open');
      burgerBtn.classList.toggle('is-open', isOpen);
      burgerBtn.setAttribute('aria-expanded', String(isOpen));
    });

    // Закрыть меню при клике вне его
    document.addEventListener('click', function (e) {
      if (
        mainNav.classList.contains('is-open') &&
        !mainNav.contains(e.target) &&
        !burgerBtn.contains(e.target)
      ) {
        mainNav.classList.remove('is-open');
        burgerBtn.classList.remove('is-open');
        burgerBtn.setAttribute('aria-expanded', 'false');
      }
    });

    // Закрыть меню при нажатии Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && mainNav.classList.contains('is-open')) {
        mainNav.classList.remove('is-open');
        burgerBtn.classList.remove('is-open');
        burgerBtn.setAttribute('aria-expanded', 'false');
        burgerBtn.focus();
      }
    });
  }

  /* ----------------------------------------------------------
     2. Sticky header — тень при скролле
  ---------------------------------------------------------- */
  const siteHeader = document.getElementById('site-header');

  if (siteHeader) {
    const onScroll = function () {
      siteHeader.classList.toggle('scrolled', window.scrollY > 10);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // Инициализация
  }

  /* ----------------------------------------------------------
     3. Показать/скрыть пароль
  ---------------------------------------------------------- */
  document.querySelectorAll('.toggle-password').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const targetId = btn.getAttribute('data-target');
      const input    = document.getElementById(targetId);
      if (!input) return;

      if (input.type === 'password') {
        input.type = 'text';
        btn.setAttribute('aria-label', 'Скрыть пароль');
        btn.querySelector('svg').innerHTML =
          '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>' +
          '<path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>' +
          '<line x1="1" y1="1" x2="23" y2="23"/>';
      } else {
        input.type = 'password';
        btn.setAttribute('aria-label', 'Показать пароль');
        btn.querySelector('svg').innerHTML =
          '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>' +
          '<circle cx="12" cy="12" r="3"/>';
      }
    });
  });

  /* ----------------------------------------------------------
     4. Индикатор надёжности пароля (страница регистрации)
  ---------------------------------------------------------- */
  const passwordInput  = document.getElementById('password');
  const strengthFill   = document.getElementById('strength-fill');
  const strengthLabel  = document.getElementById('strength-label');

  if (passwordInput && strengthFill && strengthLabel) {

    function calcStrength(pass) {
      let score = 0;
      if (pass.length >= 8)  score++;
      if (pass.length >= 12) score++;
      if (/[A-Z]/.test(pass)) score++;
      if (/[0-9]/.test(pass)) score++;
      if (/[^A-Za-z0-9]/.test(pass)) score++;
      return score;
    }

    passwordInput.addEventListener('input', function () {
      const val   = passwordInput.value;
      const score = calcStrength(val);

      const configs = [
        { pct: '0%',   color: 'transparent', label: '' },
        { pct: '20%',  color: '#ff5c6a',      label: 'Очень слабый' },
        { pct: '40%',  color: '#ff8a94',      label: 'Слабый' },
        { pct: '60%',  color: '#ffb547',      label: 'Средний' },
        { pct: '80%',  color: '#5b7fff',      label: 'Хороший' },
        { pct: '100%', color: '#27c98a',      label: 'Отличный' },
      ];

      const cfg = configs[Math.min(score, 5)];
      strengthFill.style.width      = cfg.pct;
      strengthFill.style.background = cfg.color;
      strengthLabel.textContent     = cfg.label;
      strengthLabel.style.color     = cfg.color;
    });
  }

  /* ----------------------------------------------------------
     5. Совпадение паролей (страница регистрации)
  ---------------------------------------------------------- */
  const password2Input = document.getElementById('password2');
  const matchHint      = document.getElementById('match-hint');

  if (passwordInput && password2Input && matchHint) {
    function checkMatch() {
      if (!password2Input.value) {
        matchHint.textContent = '';
        return;
      }
      if (passwordInput.value === password2Input.value) {
        matchHint.textContent = '✓ Пароли совпадают';
        matchHint.style.color = '#27c98a';
      } else {
        matchHint.textContent = '✗ Пароли не совпадают';
        matchHint.style.color = '#ff5c6a';
      }
    }

    password2Input.addEventListener('input', checkMatch);
    passwordInput.addEventListener('input', function () {
      if (password2Input.value) checkMatch();
    });
  }

  /* ----------------------------------------------------------
     6. Предпросмотр аватара при выборе файла
  ---------------------------------------------------------- */
  const avatarInput      = document.getElementById('avatar');
  const avatarThumb      = document.getElementById('avatar-upload-thumb');
  const avatarPreview    = document.getElementById('avatar-preview'); // в сайдбаре
  const chosenFileName   = document.getElementById('chosen-file-name');
  const uploadBtn        = document.getElementById('upload-btn');
  const avatarDropZone   = document.getElementById('avatar-drop-zone');

  if (avatarInput) {
    avatarInput.addEventListener('change', function () {
      const file = avatarInput.files[0];
      if (!file) return;

      // Валидация типа на клиенте
      const allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
      if (!allowed.includes(file.type)) {
        if (chosenFileName) {
          chosenFileName.textContent = '⚠ Неподдерживаемый формат';
          chosenFileName.style.color = '#ff5c6a';
        }
        if (uploadBtn) uploadBtn.disabled = true;
        return;
      }

      // Валидация размера на клиенте (2 МБ)
      if (file.size > 2 * 1024 * 1024) {
        if (chosenFileName) {
          chosenFileName.textContent = '⚠ Файл больше 2 МБ';
          chosenFileName.style.color = '#ff5c6a';
        }
        if (uploadBtn) uploadBtn.disabled = true;
        return;
      }

      // Показываем превью
      const reader = new FileReader();
      reader.onload = function (e) {
        if (avatarThumb)   avatarThumb.src   = e.target.result;
        if (avatarPreview) avatarPreview.src = e.target.result;
      };
      reader.readAsDataURL(file);

      if (chosenFileName) {
        chosenFileName.textContent  = file.name;
        chosenFileName.style.color  = '#4edba0';
      }
      if (uploadBtn) uploadBtn.disabled = false;
    });
  }

  // Drag & Drop для зоны загрузки аватара
  if (avatarDropZone && avatarInput) {
    avatarDropZone.addEventListener('dragover', function (e) {
      e.preventDefault();
      avatarDropZone.classList.add('drag-over');
    });

    avatarDropZone.addEventListener('dragleave', function () {
      avatarDropZone.classList.remove('drag-over');
    });

    avatarDropZone.addEventListener('drop', function (e) {
      e.preventDefault();
      avatarDropZone.classList.remove('drag-over');
      const file = e.dataTransfer.files[0];
      if (file) {
        // Присваиваем файл инпуту через DataTransfer
        const dt = new DataTransfer();
        dt.items.add(file);
        avatarInput.files = dt.files;
        avatarInput.dispatchEvent(new Event('change'));
      }
    });
  }

  /* ----------------------------------------------------------
     7. Авто-скрытие алертов через 5 секунд
  ---------------------------------------------------------- */
  document.querySelectorAll('.alert--success').forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity    = '0';
      setTimeout(function () { alert.remove(); }, 500);
    }, 5000);
  });

  /* ----------------------------------------------------------
     8. Подсветка активного пункта навигации
  ---------------------------------------------------------- */
  const currentPath = window.location.pathname;
  document.querySelectorAll('.nav-link, .footer-nav a').forEach(function (link) {
    try {
      const linkPath = new URL(link.href).pathname;
      if (
        linkPath === currentPath ||
        (currentPath.endsWith('/') && linkPath === currentPath.slice(0, -1) + '/index.php')
      ) {
        link.classList.add('active');
        link.setAttribute('aria-current', 'page');
      }
    } catch (_) { /* Игнорируем нерабочие URL */ }
  });

})();
