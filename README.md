# Bitcoin Canada — Landing Quiz (HTML/CSS/JS/PHP)

Односторінковий лендінг‑квіз без редиректів між кроками. Верифікація телефону, відправка через `fetch` (POST), редирект на `thanks.php` із встановленням cookie.

**Figma:** https://www.figma.com/design/KmAjmwByfB1yIF0jOpRmiq/Untitled?node-id=142-101

## Стек
- **HTML5**, **CSS3** (mobile‑first)
- **Vanilla JS** (ES‑modules)
- **PHP** (для заглушки та cookie на `thanks.php`)

## Структура проєкту
```
/project
  index.html
  styles.css
  reset.css
  app.js
  thanks.php
  readme.md
  /images
```
## Особливості реалізації
- **Одна форма** на всій сторінці (`#lead-form`).
- **Кроки квізу**: `section.step[data-step="1..N"]`.  
  Показ/приховування класом `.is-active`. Старт — кнопкою **Start the Quiz**.
- **Автоперехід** між кроками при виборі `radio`.
- **Валідація телефону** (UA‑френдлі: `+380XXXXXXXXX`, `0XXXXXXXXX`, та фолбек 10–14 цифр).
- **Submit**: `fetch('./thanks.php', { method:'POST', body: URLSearchParams(FormData) })`.  
  При `res.ok` → редирект на `thanks.php`.
- **thanks.php**:
  - на `POST` повертає `{ ok: true }`;
  - на `GET` встановлює cookie `quiz_passed=true` на 30 днів та показує стилізовану сторінку «Дякуємо!».

## Швидкий старт

### Варіант A — XAMPP (Windows, рекомендується для перевірки PHP)
1. Відкрий **XAMPP Control Panel** → натисни **Start** навпроти **Apache**.  
2. Скопіюй проєкт у `C:\xampp\htdocs\bitcoin_canada\`.
3. Відкрий у браузері:  
   `http://localhost/bitcoin_canada/index.html`  
   (або `http://localhost:8080/...`, якщо Apache на іншому порту).

### Варіант B — Вбудований PHP‑сервер (якщо PHP встановлено)
```bash
php -S 127.0.0.1:8000 -t .
# відкрий http://127.0.0.1:8000
```

### Варіант C — Лише статичний сервер (без PHP, для верстки/JS)
> *Для локального деву без куки та PHP.*  
```bash
npx serve .            # або npx http-server .
```
> У цьому режимі `thanks.php` не виконається. Можна тимчасово використовувати `thanks.html` та мокати 200‑відповідь.

## Ключові файли

### `index.html`
- Хедер із логотипом, заголовком та кнопкою **Start the Quiz**.
- Контейнер кроків `.steps-block` (спочатку прихований класом `.is-hidden`).
- Блок контактів (ім’я, прізвище, телефон, email) та кнопка сабміту.

### `app.js` (логіка)
- Показ першого кроку після кліку **Start**.
- При `change` на `radio` → активується наступний крок (`data-step + 1`).
- Перевірка: усі кроки заповнені + телефон валідний → розблоковуємо сабміт.
- Сабміт → `POST` на `thanks.php` → при `200` редирект на `thanks.php`.

### `thanks.php`
- **POST** → повертає JSON `{ ok: true }`.
- **GET** → ставить cookie `quiz_passed=true` (30 днів, `HttpOnly`) і показує сторінку подяки (темна тема, золотий акцент).

## Валідація телефону (коротко)
```js
function isValidPhone(value) {
  const digits = (value || '').replace(/\D+/g, '');
  if (digits.startsWith('380')) return digits.length === 12; // +380XXXXXXXXX
  if (digits.startsWith('0'))   return digits.length === 10; // 0XXXXXXXXX
  return digits.length >= 10 && digits.length <= 14;         // фолбек
}
```

## Стилі
- **reset.css** — сучасний reset (box‑sizing, типографіка, медіа).
- **styles.css** — mobile‑first, десктопні правки з `@media (min-width: 1024px)`; для 1440px — легкий поліш (падінги/типографіка).
- Градієнти/димки/оверлеї реалізовані **через CSS** (без зайвих картинок).

## Доступність (a11y)
- Семантичні секції `section.step`; кнопки навігації — `type="button"`.
- Для інпутів — атрибути `name`, `required`, `autocomplete`.  
- (Опційно) можна додати `fieldset/legend` у кожен крок.


## Чек‑ліст для рев’ю
- [ ] Кроки відкриваються послідовно після вибору відповіді.
- [ ] Кнопка сабміту активується після валідного телефону та обраних відповідей.
- [ ] `POST` на `thanks.php` повертає 200.
- [ ] При відкритті `thanks.php` у вкладці **Application → Cookies** видно `quiz_passed=true`.
- [ ] Адаптив: мобільний (375px) → десктоп (≥1024px), вигляд близький до макетів.
