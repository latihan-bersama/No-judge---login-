<!DOCTYPE html>
<html lang="id" class="transition-colors duration-500">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard · {{ $username }}</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>tailwind.config={darkMode:'class'}</script>

<style>
/* ================= BASE ================= */
body{
  font-family:Inter,system-ui,sans-serif;
  min-height:100vh;
  background:
    radial-gradient(800px at 10% 10%, #22d3ee22, transparent 40%),
    radial-gradient(800px at 90% 90%, #818cf822, transparent 40%),
    linear-gradient(135deg,#f8fafc,#eef2ff);
  transition:.6s;
}
html{scroll-behavior:smooth;}
.dark body{
  background:
    radial-gradient(800px at 10% 10%, #22d3ee22, transparent 40%),
    radial-gradient(800px at 90% 90%, #818cf822, transparent 40%),
    #020617;
}

/* ================= LOADING ================= */
#loader{
  position:fixed; inset:0; background:#020617;
  display:flex; align-items:center; justify-content:center;
  z-index:9999; transition:.8s;
}
#loader.hide{opacity:0;visibility:hidden}
.loader{
  width:60px;height:60px;border-radius:50%;
  border:3px solid rgba(255,255,255,.15);
  border-top-color:#22d3ee;
  animation:spin 1.1s linear infinite;
}
@keyframes spin{to{transform:rotate(360deg)}}

/* ================= PAGE ENTER ================= */
.page{animation:enter .9s cubic-bezier(.22,1,.36,1)}
@keyframes enter{
  from{opacity:0;transform:translateY(20px) scale(.98)}
  to{opacity:1;transform:none}
}

/* ================= CURSOR AURA ================= */
#aura{
  position:fixed;width:320px;height:320px;
  background:radial-gradient(circle,rgba(34,211,238,.18),transparent 60%);
  border-radius:50%; filter:blur(45px);
  pointer-events:none; transform:translate(-50%,-50%);
  z-index:0;
}

/* ================= CARD ================= */
.stage{perspective:1200px;position:relative;z-index:1}
.card{
  background:rgba(255,255,255,.65);
  backdrop-filter:blur(18px);
  border-radius:1.6rem;
  border:1px solid rgba(255,255,255,.4);
  box-shadow:0 12px 30px rgba(0,0,0,.15);
  transition: transform .4s ease, box-shadow .4s ease, background .4s ease;
  cursor:pointer;
}
.dark .card{
  background:rgba(2,6,23,.65);
  border:1px solid rgba(148,163,184,.15);
}
.card:hover{
  transform:translateY(-15px) scale(1.03);
  box-shadow:0 40px 60px rgba(0,0,0,.35),0 0 30px rgba(34,211,238,.3);
  background:rgba(255,255,255,.75);
}
.dark .card:hover{
  background:rgba(2,6,23,.75);
  box-shadow:0 40px 60px rgba(0,0,0,.45),0 0 30px rgba(34,211,238,.2);
}

/* ================= BUTTON ================= */
.btn{
  background:linear-gradient(90deg,#22d3ee,#818cf8);
  color:#020617;font-weight:700;
  padding:.6rem 1.4rem;border-radius:999px;
  transition:.3s;
}
.btn:hover{transform:translateY(-2px);box-shadow:0 0 25px #22d3ee88}

/* ================= NAV ================= */
.nav a{
  padding:.6rem 1rem;border-radius:999px;transition:.3s
}
.nav a:hover{background:#22d3ee22;transform:translateY(-2px)}

/* ================= MODAL ================= */
#deleteModal{
  transition:opacity .3s;
}
#deleteModal.show{
  opacity:1;pointer-events:auto;
}
#deleteModal.hide{
  opacity:0;pointer-events:none;
}
</style>
</head>

<body class="text-slate-900 dark:text-slate-100">

<!-- LOADER -->
<div id="loader"><div class="loader"></div></div>

<!-- CURSOR AURA -->
<div id="aura"></div>

<!-- MODE -->
<button onclick="toggleMode()"
 class="fixed top-6 right-6 w-11 h-11 rounded-full card flex items-center justify-center z-50">
🌓
</button>

<div class="page max-w-7xl mx-auto p-6 grid grid-cols-1 lg:grid-cols-[240px_1fr] gap-6 stage">

<!-- SIDEBAR -->
<aside class="card p-6 space-y-6">
  <div>
    <h1 class="text-xl font-black">CONTROL</h1>
    <p class="text-sm text-slate-500 dark:text-slate-400">{{ $username }}</p>
  </div>

  <nav class="nav flex flex-col gap-2 text-sm font-medium">
    <a class="bg-sky-400/20">Dashboard</a>
    <a>Users</a>
    <a>Analytics</a>
    <a href="{{ route('password.edit') }}">Settings</a>
  </nav>

  <!-- Logout Form -->
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button class="btn w-full mt-6">Logout</button>
  </form>

  <!-- Delete Account Button -->
  <button id="openDeleteModal" class="btn w-full mt-2 bg-red-500 hover:bg-red-600 text-white">
    Hapus Akun
  </button>
</aside>

<!-- MAIN -->
<main class="space-y-6">

<!-- Welcome Card -->
<section class="card p-6">
  <h2 class="text-2xl font-black">Welcome back</h2>
  <p class="text-sm text-slate-500 dark:text-slate-400">
    {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d M Y · H:i') }}
  </p>
</section>

<!-- Info Cards -->
<section class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
  <div class="card p-6">
    <p class="text-sm text-slate-500">Total Users</p>
    <h3 class="text-3xl font-black mt-2">{{ $totalUsers }}</h3>
  </div>
  <div class="card p-6">
    <p class="text-sm text-slate-500">Role</p>
    <h3 class="text-xl font-bold mt-2 text-sky-400">ADMIN</h3>
  </div>
  <div class="card p-6">
    <p class="text-sm text-slate-500">System</p>
    <p class="mt-2 text-emerald-400 font-semibold">ONLINE</p>
  </div>
</section>

<!-- Users Table -->
<section class="card p-6 overflow-x-auto">
  <h3 class="font-bold mb-4">Users</h3>
  <table class="w-full text-sm">
    <thead class="text-slate-400">
      <tr>
        <th class="text-left py-2">#</th>
        <th class="text-left py-2">Username</th>
        <th class="text-left py-2">Status</th>
      </tr>
    </thead>
    <tbody>
      @foreach($users as $i=>$user)
      <tr class="border-t border-slate-200 dark:border-slate-700 hover:bg-sky-400/10 transition">
        <td class="py-2">{{ $i+1 }}</td>
        <td class="py-2 font-medium">{{ $user->username }}</td>
        <td class="py-2 text-emerald-400">ACTIVE</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</section>

<!-- Analytics Section -->
<section class="card p-6">
  <h3 class="text-xl font-bold mb-4">Analytics</h3>
  <div class="grid sm:grid-cols-2 gap-6">
    <div><canvas id="usersChart" class="w-full h-64"></canvas></div>
    <div><canvas id="rolesChart" class="w-full h-64"></canvas></div>
  </div>
</section>

</main>
</div>

<!-- DELETE MODAL -->
<div id="deleteModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 hide">
  <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 w-full max-w-md relative shadow-xl">
    <h2 class="text-xl font-bold mb-4 text-center">Konfirmasi Hapus Akun</h2>
    <p class="text-sm text-slate-500 dark:text-slate-400 mb-4 text-center">Masukkan password untuk konfirmasi</p>

    <form id="deleteAccountForm" method="POST" action="{{ route('account.delete') }}">
      @csrf
      <div class="relative mb-4">
        <input type="password" name="password" id="password_delete" required
          class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 pr-24 focus:ring-1 focus:ring-primary outline-none">
        <button type="button" onclick="togglePassword('password_delete', this)"
          class="absolute right-3 top-2.5 text-gray-500 font-semibold">Tampilkan</button>
      </div>
      <div class="flex justify-between items-center">
        <button type="button" onclick="closeDeleteModal()" class="btn bg-gray-400 hover:bg-gray-500 text-white px-4">Batal</button>
        <button type="submit" class="btn bg-red-500 hover:bg-red-600 text-white px-4">Hapus</button>
      </div>
    </form>

    <div id="deleteLoader" class="absolute inset-0 flex items-center justify-center bg-black/40 rounded-2xl opacity-0 pointer-events-none transition-opacity duration-300">
      <div class="w-16 h-16 border-4 border-white/30 border-t-white rounded-full animate-spin"></div>
    </div>
  </div>
</div>

<script>
/* ================= LOADER ================= */
window.onload=()=>setTimeout(()=>loader.classList.add('hide'),500)

/* ================= DARK MODE ================= */
const html=document.documentElement;
if(localStorage.theme==='dark') html.classList.add('dark');
function toggleMode(){
 html.classList.toggle('dark');
 localStorage.theme=html.classList.contains('dark')?'dark':'light';
}

/* ================= CURSOR AURA ================= */
const aura=document.getElementById('aura');
window.addEventListener('mousemove',e=>{
 aura.style.left=e.clientX+'px';
 aura.style.top=e.clientY+'px';
});

/* ================= CHARTS ================= */
const usersData = {!! json_encode($dailyLogins ?? [5,8,3,6,4,7,2]) !!};
const usersLabels = {!! json_encode($dailyLabels ?? ['7 Jan','8 Jan','9 Jan','10 Jan','11 Jan','12 Jan','13 Jan']) !!};
const rolesData = {!! json_encode($rolesDistribution ?? ['Admin'=>2,'User'=>8]) !!};

new Chart(document.getElementById('usersChart'), {
  type: 'line',
  data: { labels: usersLabels, datasets: [{ label: 'Login Hari Ini', data: usersData, borderColor: '#22d3ee', backgroundColor: 'rgba(34,211,238,0.2)', tension: 0.4, fill: true, pointRadius:5, pointHoverRadius:7 }]},
  options: { responsive:true, plugins:{legend:{display:false}}, scales:{x:{grid:{display:false}},y:{beginAtZero:true}}}
});

const rolesLabels = Object.keys(rolesData);
const rolesValues = Object.values(rolesData);

new Chart(document.getElementById('rolesChart'), {
  type: 'doughnut',
  data: { labels: rolesLabels, datasets:[{ data: rolesValues, backgroundColor:['#22d3ee','#818cf8','#10b981'], borderWidth:0 }]},
  options: { responsive:true, plugins:{legend:{position:'bottom', labels:{color:'#64748b'}}}}
});

/* ================= DELETE MODAL ================= */
const deleteModal=document.getElementById('deleteModal');
const openModalBtn=document.getElementById('openDeleteModal');
const deleteForm=document.getElementById('deleteAccountForm');
const deleteLoader=document.getElementById('deleteLoader');

openModalBtn.addEventListener('click',()=>{
 deleteModal.classList.remove('hide');
 deleteModal.classList.add('show');
});

function closeDeleteModal(){
 deleteModal.classList.add('hide');
 deleteModal.classList.remove('show');
}

/* ================= TOGGLE PASSWORD ================= */
function togglePassword(id, btn){
 const input=document.getElementById(id);
 input.type = input.type==='password'?'text':'password';
 btn.textContent = input.type==='password'?'Tampilkan':'Sembunyikan';
}

/* ================= LOADER ANIMASI ================= */
deleteForm.addEventListener('submit',()=>{
 deleteLoader.classList.remove('opacity-0','pointer-events-none');
 deleteLoader.classList.add('opacity-100');
});
</script>

</body>
</html>
