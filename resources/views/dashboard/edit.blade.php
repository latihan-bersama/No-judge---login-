<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Password</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<style>
  /* Smooth transitions for all elements */
  #body, #formContainer, input, #updateBtn, #formTitle, .customAlert, #toggleDot {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  }

  /* Input focus glow futuristic */
  input {
    transition: all 0.3s ease;
    box-shadow: inset 0 0 0 0 rgba(99,102,241,0);
  }
  input:focus {
    outline: none;
    border-color: #6366f1;
    box-shadow: 0 0 10px rgba(99,102,241,0.5);
  }

  /* Animated gradient button */
  #updateBtn {
    background: linear-gradient(90deg, #6366f1, #22c55e, #6366f1);
    background-size: 200% 200%;
    animation: gradientMove 4s ease infinite;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    transform: translateY(0);
  }
  @keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }
  #updateBtn:hover {
    transform: translateY(-2px) scale(1.03);
  }
  #updateBtn:active {
    transform: translateY(1px) scale(0.97);
  }

  /* Loader futuristic */
  .loader-circle {
    stroke: white;
    stroke-linecap: round;
    animation: rotate 1s linear infinite;
  }
  @keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  /* Eye toggle button */
  button[type="button"] {
    transition: all 0.2s ease;
  }
  button[type="button"]:hover {
    color: #6366f1;
  }

  /* Alert modern */
  .customAlert {
    position: fixed;
    top: 5%;
    left: 50%;
    transform: translateX(-50%) translateY(-30px);
    padding: 14px 26px;
    border-radius: 14px;
    font-weight: 500;
    opacity: 0;
    pointer-events: none;
    z-index: 9999;
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    transition: all 0.5s ease;
    font-family: 'Inter', sans-serif;
  }
  .customAlert.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
  }

  /* Dark mode toggle dot */
  #toggleDot {
    transition: transform 0.3s ease, background-color 0.3s ease;
  }
</style>
</head>
<body id="body" class="bg-gray-100 min-h-screen flex items-center justify-center px-4">

<!-- Dark Mode Toggle -->
<div class="fixed top-5 right-5 flex items-center space-x-2 z-50">
  <span id="darkLabel" class="font-medium text-gray-700">Light Mode</span>
  <div id="toggleBg" class="w-12 h-6 bg-gray-300 rounded-full relative cursor-pointer">
    <div id="toggleDot" class="w-5 h-5 bg-white rounded-full shadow absolute top-0.5 left-0.5"></div>
  </div>
</div>

<!-- Custom Alert -->
<div id="customAlert" class="customAlert"></div>

<!-- Form Container -->
<div id="formContainer" class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8 relative">
  <h2 id="formTitle" class="text-3xl font-extrabold text-gray-800 mb-6 text-center">Update Password</h2>

  <form id="updateForm" class="space-y-5" method="POST" action="{{ route('password.update') }}">
    @csrf

    <!-- Password Lama -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Password Lama</label>
      <div class="relative">
        <input type="password" name="password_lama" id="oldPassword" required
          class="w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 pr-12 focus:ring-0 outline-none" />
        <button type="button" onclick="togglePassword('oldPassword', this)"
          class="absolute right-3 top-3 text-gray-500 hover:text-gray-700 font-medium">Show</button>
      </div>
    </div>

    <!-- Password Baru -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
      <div class="relative">
        <input type="password" name="password_baru" id="newPassword" required
          class="w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 pr-12 focus:ring-0 outline-none" />
        <button type="button" onclick="togglePassword('newPassword', this)"
          class="absolute right-3 top-3 text-gray-500 hover:text-gray-700 font-medium">Show</button>
      </div>
    </div>

    <!-- Konfirmasi Password Baru -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
      <div class="relative">
        <input type="password" name="password_baru_confirmation" id="confirmPassword" required
          class="w-full rounded-2xl border border-gray-300 bg-white px-4 py-3 pr-12 focus:ring-0 outline-none" />
        <button type="button" onclick="togglePassword('confirmPassword', this)"
          class="absolute right-3 top-3 text-gray-500 hover:text-gray-700 font-medium">Show</button>
      </div>
    </div>

    <!-- Submit Button -->
    <button id="updateBtn" type="submit"
      class="w-full text-white font-bold py-3 rounded-2xl flex items-center justify-center gap-3">
      <span id="btnText">Update Password</span>
      <svg id="loader" class="hidden w-5 h-5" fill="none" viewBox="0 0 24 24">
        <circle class="loader-circle opacity-25" cx="12" cy="12" r="10" stroke-width="4"/>
        <path class="loader-circle opacity-75" fill="white" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 00-8 8z"/>
      </svg>
    </button>
  </form>
</div>

<script>
  // Eye toggle
  function togglePassword(id, btn) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.textContent = input.type === 'password' ? 'Show' : 'Hide';
    btn.style.color = input.type === 'password' ? '#6b7280' : '#4f46e5';
  }

  // Custom alert
  const customAlert = document.getElementById('customAlert');
  function showAlert(message, type){
    customAlert.textContent = message;
    if(darkMode){
      customAlert.style.backgroundColor = type==='red' ? '#b91c1c' : '#15803d';
      customAlert.style.color = 'white';
    } else {
      customAlert.style.backgroundColor = type==='red' ? '#f87171' : '#4ade80';
      customAlert.style.color = 'black';
    }
    customAlert.classList.add('show');
    setTimeout(()=> customAlert.classList.remove('show'), 3000);
  }

  // Form submit
  const updateForm = document.getElementById('updateForm');
  const btnText = document.getElementById('btnText');
  const loader = document.getElementById('loader');

  updateForm.addEventListener('submit', function(e){
    const oldPass = document.getElementById('oldPassword').value;
    const newPass = document.getElementById('newPassword').value;
    const confirmPass = document.getElementById('confirmPassword').value;

    if(oldPass === newPass){
      e.preventDefault();
      showAlert("Password baru tidak boleh sama dengan password lama!", "red");
      return;
    }
    if(newPass !== confirmPass){
      e.preventDefault();
      showAlert("Konfirmasi password tidak cocok!", "red");
      return;
    }

    btnText.textContent = 'Processing...';
    loader.classList.remove('hidden');
  });

  // Dark mode toggle
  const darkLabel = document.getElementById('darkLabel');
  const toggleBg = document.getElementById('toggleBg');
  const toggleDot = document.getElementById('toggleDot');
  const formContainer = document.getElementById('formContainer');
  const formTitle = document.getElementById('formTitle');
  const body = document.getElementById('body');
  const updateBtn = document.getElementById('updateBtn');
  let darkMode = false;

  toggleBg.addEventListener('click', () => {
    darkMode = !darkMode;
    toggleDot.style.transform = darkMode ? 'translateX(1.5rem)' : 'translateX(0)';
    toggleBg.style.backgroundColor = darkMode ? '#4f46e5' : '#d1d5db';
    darkLabel.textContent = darkMode ? 'Dark Mode' : 'Light Mode';
    darkLabel.style.color = darkMode ? 'white' : '#374151';

    body.style.backgroundColor = darkMode ? '#111827' : '#f3f4f6';
    formContainer.style.backgroundColor = darkMode ? '#1f2937' : 'white';
    formTitle.style.color = darkMode ? 'white' : '#1f2937';

    formContainer.querySelectorAll('label').forEach(l => l.style.color = darkMode ? 'white' : '#374151');
    formContainer.querySelectorAll('input').forEach(i => {
      i.style.backgroundColor = darkMode ? '#374151' : 'white';
      i.style.borderColor = darkMode ? '#4b5563' : '#d1d5db';
      i.style.color = darkMode ? 'white' : 'black';
    });

    updateBtn.style.background = darkMode 
      ? 'linear-gradient(90deg, #4f46e5, #22c55e, #4f46e5)' 
      : 'linear-gradient(90deg, #6366f1, #22c55e, #6366f1)';
  });
</script>
</body>
</html>
