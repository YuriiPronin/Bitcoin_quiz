// app.js
// ====== КОНФІГ / ПОСИЛАННЯ НА ЕЛЕМЕНТИ =====================================
const form = document.getElementById('lead-form');
const stepsBlock = document.querySelector('.steps-block');
const steps = Array.from(document.querySelectorAll('.step'));
const startBtn = document.getElementById('startQuizBtn');
const submitBtn = form?.querySelector('.submit-btn');
const phoneInput = form?.querySelector('input[name="phone"]');

// ====== УТИЛІТИ =============================================================

function setActiveStep(n) {
  steps.forEach(s => s.classList.remove('is-active'));
  const target = document.querySelector(`.step[data-step="${n}"]`);
  if (target) target.classList.add('is-active');
}


function allAnswersChosen() {
  for (const step of steps) {
    const firstRadio = step.querySelector('input[type="radio"]');
    if (!firstRadio) continue;
    const groupName = firstRadio.name;
    if (!form.querySelector(`input[name="${groupName}"]:checked`)) return false;
  }
  return true;
}


function isValidPhone(value) {
  const digits = (value || '').replace(/\D+/g, '');
  if (digits.startsWith('380')) return digits.length === 12;
  if (digits.startsWith('0')) return digits.length === 10;
  return digits.length >= 10 && digits.length <= 14;
}


function updateSubmitState() {
  const phoneOk = isValidPhone(phoneInput?.value);
  const answersOk = allAnswersChosen();
  if (submitBtn) submitBtn.disabled = !(phoneOk && answersOk);
  if (phoneInput) {
    phoneInput.dataset.invalid = phoneOk ? 'false' : 'true';
  }
}

function smoothScrollTo(el) {
  el?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// ====== СТАРТ КВІЗУ =========================================================
startBtn?.addEventListener('click', () => {
  stepsBlock?.classList.remove('is-hidden');
  setActiveStep(1);
  smoothScrollTo(steps[0]);
});

// ====== АВТОПЕРЕХІД ПРИ ВИБОРІ RADIO =======================================
document.addEventListener('change', (e) => {
  const input = e.target;
  if (!(input instanceof HTMLInputElement)) return;

  if (input.type === 'radio') {
    const stepEl = input.closest('.step');
    if (stepEl?.dataset.step) {
      const current = Number(stepEl.dataset.step);
      const next = document.querySelector(`.step[data-step="${current + 1}"]`);
      if (next) {
        setActiveStep(current + 1);
        smoothScrollTo(next);
      } else {
        const userInfo = document.querySelector('.user-info-block');
        smoothScrollTo(userInfo || submitBtn || form);
      }
    }
    updateSubmitState();
  }

  if (input.name === 'phone') {
    updateSubmitState();
  }
});

phoneInput?.addEventListener('input', updateSubmitState);

updateSubmitState();

// ====== ВІДПРАВКА ФОРМИ ЧЕРЕЗ FETCH ========================================
form?.addEventListener('submit', async (e) => {
  e.preventDefault();

  if (!isValidPhone(phoneInput?.value)) {
    updateSubmitState();
    phoneInput?.focus();
    return;
  }
  if (!allAnswersChosen()) {
    for (const step of steps) {
      const firstRadio = step.querySelector('input[type="radio"]');
      if (!firstRadio) continue;
      const groupName = firstRadio.name;
      const checked = form.querySelector(`input[name="${groupName}"]:checked`);
      if (!checked) {
        setActiveStep(Number(step.dataset.step || 1));
        smoothScrollTo(step);
        return;
      }
    }
  }

  const fd = new FormData(form);
  const body = new URLSearchParams(fd);

  try {
    const res = await fetch('./thanks.php', {
      method: 'POST',
      body,
      // headers не ставимо навмисно — браузер сам поставить boundary коли треба
    });

    if (res.ok) {
      window.location.href = './thanks.php';
    } else {
      alert('Сталася помилка під час відправки. Спробуйте ще раз.');
    }
  } catch (err) {
    console.error(err);
    alert('Мережева помилка. Перевірте з’єднання і повторіть спробу.');
  }
});
