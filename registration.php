<?php
// include DB connection from project root
include __DIR__ . "/db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration</title>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'ui-sans-serif', 'system-ui'],
            serif: ['Merriweather', 'ui-serif', 'Georgia'],
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-cover bg-center relative" 
      style="background-image: url('background/bg-law.jpg');">
  
  <!-- Black overlay -->
  <div class="absolute inset-0 bg-black bg-opacity-50"></div>

  <!-- Centered Card -->
  <div class="relative z-10 w-full max-w-md bg-white rounded-lg shadow-md p-8 flex flex-col justify-center mx-4">
    <h2 class="text-2xl font-bold mb-6 text-center font-serif">Register</h2>
    <form action="register_process.php" method="POST" class="space-y-4" novalidate>
      <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
        <div class="relative">
          <input type="text" id="name" name="name" required maxlength="20" pattern="[A-Za-z ]{1,20}"
            title="Name: letters and spaces only, max 20 characters"
            oninput="this.value = this.value.replace(/[^A-Za-z ]+/g, '')"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
          <div class="mt-1 flex items-center justify-between">
            <div class="text-xs text-gray-500">Only letters and spaces.</div>
            <div class="text-xs text-gray-500" id="name-counter">0/20</div>
          </div>
          <div id="name-error" class="hidden text-xs text-red-600 mt-1"></div>
          <div id="name-tooltip" class="hidden absolute left-0 top-full mt-2 w-64 bg-gray-800 text-white text-xs rounded px-3 py-2 shadow-lg z-20">
            Use letters and spaces only. No numbers or special characters. Max 20 characters.
          </div>
        </div>
      </div>

      <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <div class="relative">
          <input type="email" id="email" name="email" required placeholder="you@example.com"
            maxlength="100"
            pattern="^[^,;\s]+@[^,;\s]+\.[^,;\s]+$"
            title="Enter a single valid email address (no commas, semicolons or spaces). Max 100 characters."
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
          <div id="email-tooltip" class="hidden absolute left-0 top-full mt-2 w-64 bg-gray-800 text-white text-xs rounded px-3 py-2 shadow-lg z-20">
            Enter a valid email address. One account per email is required.
          </div>
          <div id="email-error" class="hidden text-xs text-red-600 mt-1"></div>
          <div class="mt-1 flex items-center justify-between">
            <div class="text-xs text-gray-500">Enter a valid email (max 100 characters).</div>
            <div class="text-xs text-gray-500" id="email-counter">0/100</div>
          </div>
        </div>
        <p class="text-xs text-gray-500 mt-1">Enter a valid email address (one per account).</p>
      </div>

      <div>
        <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
        <div class="mt-1 flex">
          <select id="country_code" name="country_code" class="rounded-l-md border-gray-300 px-3 py-2 bg-white">
            <option value="1">+1</option>
            <option value="44">+44</option>
            <option value="63" selected>+63</option>
            <option value="91">+91</option>
          </select>
     <input type="text" id="phone" name="phone" required pattern="\d{10}" maxlength="10"
       title="Enter 10 digits for local phone number"
       oninput="this.value = this.value.replace(/\D/g,'').slice(0,10)"
       class="ml-2 block w-full rounded-r-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>
        <p class="text-xs text-gray-500 mt-1">Select country code and enter 10-digit local number (numbers only).</p>
      </div>

      <div class="relative">
   <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
   <input type="password" id="password" name="password" required minlength="7"
     pattern="^(?=.*[0-9])(?=.*[!@#$%^&*]).{7,}$"
     class="mt-1 block w-full rounded-md border-gray-300 shadow-sm 
       focus:ring-blue-500 focus:border-blue-500"
     title="Password must be at least 7 characters and include at least 1 number and 1 special character."
     onfocus="document.getElementById('pw-tooltip').classList.remove('hidden')"
     onblur="document.getElementById('pw-tooltip').classList.add('hidden')">
        
   <div id="pw-tooltip" class="hidden absolute left-0 top-full mt-2 w-64 
          bg-gray-800 text-white text-xs rounded 
          px-3 py-2 shadow-lg z-20">
     Password must be max 7 characters, include at least 1 number and 1 special character.
   </div>
      </div>

      <div>
   <label for="password_confirm" class="block text-sm font-medium text-gray-700">Confirm Password</label>
  <input type="password" id="password_confirm" name="password_confirm" required
     class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500"
     title="Re-type your password">
    <div id="password-error" class="hidden text-xs text-red-600 mt-1"></div>
      </div>

      <div class="flex items-center">
        <input id="consent" name="consent" type="checkbox" required 
               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
        <label for="consent" class="ml-2 block text-sm text-gray-900">
          I agree to the 
          <a href="privacy-policy.php" class="text-blue-600 uFnderline" target="_blank">Privacy Policy</a>
        </label>
      </div>

      <button type="submit" 
              class="w-full py-2 px-4 bg-blue-600 text-white rounded-md 
                     hover:bg-blue-700 font-semibold">
        Register
      </button>

      <div class="mt-4 text-center">
        <a href="index.php" class="text-blue-600 underline">Already have an account? Login</a>
      </div>
    </form>
  </div>

  <script>
    // Client-side lightweight validation and input filtering
    document.addEventListener('DOMContentLoaded', function () {
      const form = document.querySelector('form');
      const pw = document.getElementById('password');
      const pwc = document.getElementById('password_confirm');
      const nameInput = document.getElementById('name');
      const phoneInput = document.getElementById('phone');

      // live sanitize for name and update counter
      const nameCounter = document.getElementById('name-counter');
      function updateNameCounter() {
        const len = nameInput.value.length;
        nameCounter.textContent = `${len}/20`;
        setCounterWarning(nameCounter, len >= 18);
      }
      nameInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^A-Za-z ]+/g, '');
        if (this.value.length > 20) this.value = this.value.slice(0, 20);
        updateNameCounter();
        // clear name error if present
        const ne = document.getElementById('name-error'); if (ne) { ne.textContent = ''; ne.classList.add('hidden'); }
      });
      // initialize
      updateNameCounter();

      // live sanitize for phone (already set oninput attribute too)
      phoneInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0,10);
        // clear phone error if present
        const pe = document.getElementById('phone-error'); if (pe) { pe.textContent = ''; }
      });

      // live email counter
      const emailInput = document.getElementById('email');
      const emailCounter = document.getElementById('email-counter');
      function updateEmailCounter() {
        const len = emailInput.value.length;
        emailCounter.textContent = `${len}/100`;
        setCounterWarning(emailCounter, len >= 90);
      }
      emailInput.addEventListener('input', function () {
        if (this.value.length > 100) this.value = this.value.slice(0, 100);
        updateEmailCounter();
        // clear email error if present
        const ee = document.getElementById('email-error'); if (ee) { ee.textContent = ''; ee.classList.add('hidden'); }
      });
      // initialize
      updateEmailCounter();

      const nameError = document.getElementById('name-error');
      const emailError = document.getElementById('email-error');
      const passwordError = document.getElementById('password-error');

      function setError(el, msg) {
        if (msg) { el.textContent = msg; el.classList.remove('hidden'); } else { el.textContent = ''; el.classList.add('hidden'); }
      }

      function setCounterWarning(counterEl, isWarning) {
        if (isWarning) { counterEl.classList.add('text-red-600'); counterEl.classList.remove('text-gray-500'); }
        else { counterEl.classList.add('text-gray-500'); counterEl.classList.remove('text-red-600'); }
      }

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        // clear previous errors
        setError(nameError, ''); setError(emailError, ''); setError(passwordError, '');
        const phoneErr = document.getElementById('phone-error'); if (phoneErr) phoneErr.textContent = '';

        const formData = new FormData(form);
        fetch(form.action, { method: 'POST', body: formData })
          .then(res => res.json())
          .then(data => {
            if (!data.success) {
              const errs = data.errors || {};
              if (errs.name) setError(nameError, errs.name);
              if (errs.email) setError(emailError, errs.email);
              if (errs.phone) {
                let pe = document.getElementById('phone-error');
                if (!pe) { pe = document.createElement('div'); pe.id = 'phone-error'; pe.className = 'text-xs text-red-600 mt-1'; phoneInput.parentNode.parentNode.appendChild(pe); }
                pe.textContent = errs.phone;
              }
              if (errs.password) setError(passwordError, errs.password);
            } else {
              // success - redirect to login page with a confirmation flag so index.php can show a banner
              window.location.href = 'index.php?registered=1';
            }
          }).catch(err => {
            console.error(err);
          });
      });
      
      // Tooltip behavior
      const nameTooltip = document.getElementById('name-tooltip');
      const emailTooltip = document.getElementById('email-tooltip');

      function showTooltip(el) { el.classList.remove('hidden'); el.style.display = 'block'; }
      function hideTooltip(el) { el.classList.add('hidden'); el.style.display = 'none'; }

      nameInput.addEventListener('focus', function () { showTooltip(nameTooltip); });
      nameInput.addEventListener('blur', function () { hideTooltip(nameTooltip); });
      nameInput.addEventListener('click', function () { showTooltip(nameTooltip); });

  // emailInput is declared above; attach tooltip listeners
  emailInput.addEventListener('focus', function () { showTooltip(emailTooltip); });
  emailInput.addEventListener('blur', function () { hideTooltip(emailTooltip); });
  emailInput.addEventListener('click', function () { showTooltip(emailTooltip); });

      // click outside to hide tooltips
      document.addEventListener('click', function (e) {
        if (!nameInput.contains(e.target)) hideTooltip(nameTooltip);
        if (!emailInput.contains(e.target)) hideTooltip(emailTooltip);
      });
    });
  </script>
</body>
</html>
