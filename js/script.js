/* =====================================================
   UniHostel - script.js
   1. Form validation (all forms with class "validate-form")
   2. Room search and filter (rooms page)
   3. Confirmation before delete (admin dashboard)
   ===================================================== */

document.addEventListener('DOMContentLoaded', function () {
  initFormValidation();
  initRoomFilter();
  initConfirmForms();
});

/* ---------- 1. FORM VALIDATION ---------- */

var PHONE_PATTERN = /^[0-9+\-\s]{10,20}$/;
var EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

// Returns an error message for one field, or '' if the field is fine
function validateField(field) {
  var type  = field.type;
  var value = field.value.trim();

  if (field.disabled || type === 'hidden' || type === 'submit' ||
      type === 'button' || type === 'radio') {
    return '';
  }

  if (type === 'checkbox') {
    if (field.required && !field.checked) {
      return 'You must agree to continue.';
    }
    return '';
  }

  if (field.required && value === '') {
    return 'This field is required.';
  }
  if (value === '') {
    return '';
  }

  if (type === 'email' && !EMAIL_PATTERN.test(value)) {
    return 'Please enter a valid email address.';
  }
  if (type === 'tel' && !PHONE_PATTERN.test(value)) {
    return 'Please enter a valid phone number (10 to 20 digits).';
  }
  if (type === 'number') {
    var num = Number(value);
    if (isNaN(num)) {
      return 'Please enter a number.';
    }
    if (field.min !== '' && num < Number(field.min)) {
      return 'Value must be at least ' + field.min + '.';
    }
    if (field.max !== '' && num > Number(field.max)) {
      return 'Value must be at most ' + field.max + '.';
    }
  }
  if (type === 'date' && field.min && value < field.min) {
    return 'Date cannot be in the past.';
  }
  if (field.minLength > 0 && value.length < field.minLength) {
    return 'Please enter at least ' + field.minLength + ' characters.';
  }
  return '';
}

function showFieldError(field, message) {
  var holder = field.type === 'checkbox' ? field.closest('label') : field;
  var box = holder.parentNode.querySelector('.field-error[data-for="' + (field.id || field.name) + '"]');

  if (message) {
    if (!box) {
      box = document.createElement('span');
      box.className = 'field-error';
      box.setAttribute('data-for', field.id || field.name);
      box.style.display = 'block';
      box.style.color = '#c0392b';
      box.style.fontSize = '.82rem';
      box.style.margin = '3px 0 8px';
      holder.insertAdjacentElement('afterend', box);
    }
    box.textContent = message;
    field.classList.add('invalid');
    field.style.borderColor = '#c0392b';
  } else {
    if (box) { box.remove(); }
    field.classList.remove('invalid');
    field.style.borderColor = '';
  }
}

function initFormValidation() {
  var forms = document.querySelectorAll('form.validate-form');

  forms.forEach(function (form) {
    var fields = form.querySelectorAll('input, select, textarea');

    // Check a field again when the user leaves it or changes it
    fields.forEach(function (field) {
      field.addEventListener('blur', function () {
        showFieldError(field, validateField(field));
      });
      field.addEventListener('input', function () {
        if (field.classList.contains('invalid')) {
          showFieldError(field, validateField(field));
        }
      });
      field.addEventListener('change', function () {
        if (field.classList.contains('invalid')) {
          showFieldError(field, validateField(field));
        }
      });
    });

    form.addEventListener('submit', function (event) {
      var firstBad = null;

      fields.forEach(function (field) {
        var msg = validateField(field);
        showFieldError(field, msg);
        if (msg && !firstBad) { firstBad = field; }
      });

      if (firstBad) {
        event.preventDefault();          // stop: errors found
        firstBad.focus();
        return;
      }

      // No errors. If the form has an action (PHP page) let it submit to the server.
      if (form.getAttribute('action')) {
        var btn = form.querySelector('button[type="submit"]');
        if (btn) { btn.disabled = true; btn.textContent = 'Please wait...'; }
        return;
      }

      // Forms without PHP action: show the success message only
      event.preventDefault();
      var ok = form.querySelector('.success-msg');
      if (ok) { ok.style.display = 'block'; }
      form.reset();
    });
  });
}

/* ---------- 2. ROOM SEARCH AND FILTER ---------- */

function initRoomFilter() {
  var searchBox   = document.getElementById('searchBox');
  var typeFilter  = document.getElementById('typeFilter');
  var blockFilter = document.getElementById('blockFilter');
  var noResult    = document.getElementById('noResult');
  var cards       = document.querySelectorAll('.room-card');

  if (!searchBox || !typeFilter || !blockFilter) { return; }

  function applyFilters() {
    var text  = searchBox.value.trim().toLowerCase();
    var type  = typeFilter.value;
    var block = blockFilter.value;
    var shown = 0;

    cards.forEach(function (card) {
      var title = card.querySelector('h3').textContent.toLowerCase();   // "room 101"
      var matchText  = text === ''  || title.indexOf(text) !== -1;
      var matchType  = type === 'all'  || card.dataset.type === type;
      var matchBlock = block === 'all' || card.dataset.block === block;

      if (matchText && matchType && matchBlock) {
        card.style.display = '';
        shown++;
      } else {
        card.style.display = 'none';
      }
    });

    if (noResult) {
      noResult.style.display = shown === 0 ? 'block' : 'none';
    }
  }

  searchBox.addEventListener('input', applyFilters);
  typeFilter.addEventListener('change', applyFilters);
  blockFilter.addEventListener('change', applyFilters);
}

/* ---------- 3. CONFIRM BEFORE DELETE ---------- */

function initConfirmForms() {
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!window.confirm(form.getAttribute('data-confirm'))) {
        event.preventDefault();
      }
    });
  });
}
