<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Wahai Kisanak</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
/* ================= BASE ================= */
body{
  font-family: Inter, system-ui, sans-serif;
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  transition: background .6s ease;
  background: linear-gradient(135deg,#e5e7eb,#f8fafc);
}

/* DARK MODE */
.dark body{
  background:
    radial-gradient(700px circle at 10% 10%, #22d3ee22, transparent 40%),
    radial-gradient(700px circle at 90% 90%, #818cf822, transparent 40%),
    #020617;
}

/* ================= CARD ================= */
.card{
  width:100%;
  max-width:1100px;
  height:640px;
  border-radius:2.5rem;
  overflow:hidden;
  background: rgba(255,255,255,.92);
  color:#020617;
  box-shadow:
    0 0 0 1px rgba(0,0,0,.05),
    0 40px 120px rgba(0,0,0,.25);
  transition: background .5s,color .5s;
}

.dark .card{
  background: rgba(2,6,23,.75);
  color:white;
  box-shadow:
    0 0 0 1px rgba(148,163,184,.15),
    0 60px 160px rgba(0,0,0,.7);
}

/* ================= SLIDER ================= */
.slider{
  width:200%;
  height:100%;
  display:flex;
  transition: transform .9s cubic-bezier(.22,1,.36,1), filter .4s;
}
.blur{ filter: blur(14px) brightness(.9); }

.panel{
  width:50%;
  display:grid;
  grid-template-columns:1fr 1fr;
}

/* ================= INFO ================= */
.info{
  padding:4rem;
  display:flex;
  flex-direction:column;
  justify-content:center;
  gap:1.2rem;
}
.info h1{ font-size:3rem;font-weight:900; }
.info p{ color:#64748b; }
.dark .info p{ color:#94a3b8; }

.info button{
  width:fit-content;
  padding:.6rem 1.6rem;
  border-radius:999px;
  border:1px solid #22d3ee;
  color:#22d3ee;
  transition:.3s;
}
.info button:hover{
  background:#22d3ee;
  color:#020617;
}

/* ================= FORM ================= */
.form{
  padding:4rem;
  display:flex;
  align-items:center;
}
form{ width:100%; max-width:380px; }
label{ font-size:.75rem;color:#64748b; }
.dark label{ color:#94a3b8; }

.input{
  width:100%;
  padding:.85rem 1.1rem;
  border-radius:1rem;
  background:#f1f5f9;
  border:1px solid #cbd5e1;
  color:#020617;
  transition:.3s;
}
.input:focus{
  border-color:#22d3ee;
  box-shadow:0 0 0 3px rgba(34,211,238,.3);
}

.dark .input{
  background:#020617;
  border-color:#334155;
  color:white;
}

.submit{
  width:100%;
  padding:.95rem;
  border-radius:1rem;
  background:#22d3ee;
  color:#020617;
  font-weight:800;
  display: flex;
  justify-content: center;
  align-items: center;
}
.submit:disabled{ opacity:.5 }

/* ================= PASSWORD TOGGLE ================= */
.relative { position: relative; }

/* ================= LOADING ================= */
.spinner {
  border: 3px solid rgba(0,0,0,0.1);
  border-left-color: #22d3ee;
  border-radius: 50%;
  width: 18px;
  height: 18px;
  animation: spin 1s linear infinite;
  display: inline-block;
  vertical-align: middle;
  margin-left: 0.5rem;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

/* ================= MOBILE ================= */
@media(max-width:900px){
  .card{ height:auto; }
  .slider{ flex-direction:column;width:100%; }
  .panel{ width:100%;grid-template-columns:1fr; }
}

/* ================= TOGGLE ================= */
#modeBtn{
  position:fixed;
  top:1.5rem;
  right:1.5rem;
  width:44px;
  height:44px;
  border-radius:999px;
  background:#020617;
  color:white;
  z-index:50;
}
.dark #modeBtn{
  background:white;
  color:#020617;
}
</style>
</head>

<body>

<button id="modeBtn" onclick="toggleMode()">🌓</button>

<div class="card">
<div id="slider" class="slider">

<!-- ================= LOGIN ================= -->
<div class="panel">

<div class="info">
<h1>Welcome.</h1>
<p>Masuk untuk melanjutkan</p>
<button onclick="goRegister()">Create Account →</button>
</div>

<div class="form">
<form method="POST" action="{{ route('login.process') }}" class="space-y-5">
@csrf

@if(session('login_error'))
<div class="text-red-500 text-sm">{{ session('login_error') }}</div>
@endif

<div class="relative">
  <label>Username</label>
  <input name="username" required class="input">
</div>

<div class="relative">
  <label>Password</label>
  <input type="password" name="password" required class="input" id="loginPass">
  <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-500 hover:text-gray-700"
          onclick="togglePassword('loginPass', this)">
    Show
  </button>
  
  <div class="text-right mt-1">
    <a href="{{ route('forgot.show') }}"
       class="text-xs text-cyan-500 hover:text-cyan-400 transition">
      Forgot password?
    </a>
  </div>
</div>

<button class="submit">LOGIN</button>
</form>
</div>

</div>

<!-- ================= REGISTER ================= -->
<div class="panel">

<div class="form">
<form method="POST" action="{{ route('register.process') }}" class="space-y-5">
@csrf

@if(session('register_error'))
<div class="text-red-500 text-sm">{{ session('register_error') }}</div>
@endif

<div class="relative">
<label>Username</label>
<input name="username" required class="input">
</div>

<div class="relative">
<label>Password</label>
<input type="password" id="rp" name="password" required class="input">
<button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-500 hover:text-gray-700"
        onclick="togglePassword('rp', this)">Show</button>
</div>

<div class="relative">
<label>Confirm Password</label>
<input type="password" id="rc" name="password_confirmation" required class="input">
<button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-500 hover:text-gray-700"
        onclick="togglePassword('rc', this)">Show</button>
<p id="match" class="text-xs mt-1"></p>
</div>

<button id="regBtn" class="submit" disabled>REGISTER</button>
</form>
</div>

<div class="info">
<h1>Create.</h1>
<p>Buat akun baru</p>
<button onclick="goLogin()">← Back to Login</button>
</div>

</div>

</div>
</div>

<script>
const html=document.documentElement;
const slider=document.getElementById('slider');
const rp=document.getElementById('rp');
const rc=document.getElementById('rc');
const match=document.getElementById('match');
const btn=document.getElementById('regBtn');

/* ===== INIT THEME ===== */
if(localStorage.theme){
  html.classList.toggle('dark',localStorage.theme==='dark');
}else if(window.matchMedia('(prefers-color-scheme: dark)').matches){
  html.classList.add('dark');
}

/* ===== TOGGLE MODE ===== */
function toggleMode(){
  html.classList.toggle('dark');
  localStorage.theme = html.classList.contains('dark')?'dark':'light';
}

/* ===== SLIDE ===== */
function blur(){ slider.classList.add('blur'); setTimeout(()=>slider.classList.remove('blur'),300); }
function goRegister(){ blur(); slider.style.transform=window.innerWidth>900?'translateX(-50%)':'translateY(-50%)'; }
function goLogin(){ blur(); slider.style.transform='translate(0)'; }

/* ===== VALIDATION ===== */
function check(){
  if(rp.value && rc.value && rp.value===rc.value){
    match.textContent='Password cocok';
    match.className='text-emerald-500 text-xs';
    btn.disabled=false;
  }else{
    match.textContent='Password tidak sama';
    match.className='text-red-500 text-xs';
    btn.disabled=true;
  }
}
rp?.addEventListener('input',check);
rc?.addEventListener('input',check);

/* ===== PASSWORD TOGGLE ===== */
function togglePassword(id, btn){
  const input = document.getElementById(id);
  if(input.type==='password'){
    input.type='text';
    btn.textContent='Hide';
  }else{
    input.type='password';
    btn.textContent='Show';
  }
}

/* ===== LOADING ON SUBMIT ===== */
document.querySelectorAll('form').forEach(form=>{
  form.addEventListener('submit', function(e){
    const btn = form.querySelector('.submit');
    const spinner = document.createElement('span');
    spinner.className='spinner';
    btn.appendChild(spinner);
    btn.disabled=true;
  });
});

/* ===== AUTO SLIDE IF REGISTER ERROR/SUCCESS ===== */
@if(session('register_error') || session('register_success'))
goRegister();
@endif

/* ===== AUTO BACK TO LOGIN AFTER REGISTER SUCCESS ===== */
@if(session('register_success'))
setTimeout(()=>{
  goLogin();
}, 2000);
@endif
</script>

</body>
</html>
