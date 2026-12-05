<!doctype html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Two-factor check — {{ $brandName ?? 'Festiva' }}</title>
@if(!empty($brandLogoUrl))<link rel="icon" href="{{ $brandLogoUrl }}">@endif
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
  :root{--card:#fff;--ink:#25233a;--soft:#f4effa;--muted:#6c757d}
  html[data-theme=dark]{--card:#211c2c;--ink:#f2edf7;--soft:#2c2540;--muted:#b9afc6}
  body{min-height:100vh;background:linear-gradient(135deg,#30175a,#d64e70);display:grid;place-items:center;padding:16px;margin:0}
  .login-card{width:min(900px,100%);background:var(--card);color:var(--ink);border:0;border-radius:24px;box-shadow:0 20px 60px #17072980}
  .side{background:linear-gradient(160deg,#4a2379,#8a3a8f 60%,#c0436b)}
  .mark{width:52px;height:52px;border-radius:16px;background:rgba(255,255,255,.18);color:#fff;display:grid;place-items:center;font-size:25px}
  .text-muted{color:var(--muted)!important}
  .form-control{background:var(--card);color:var(--ink)}
  .code-input{font-size:1.8rem;letter-spacing:.5rem;text-align:center;font-variant-numeric:tabular-nums}
  .tip{background:var(--soft);border-radius:14px;padding:12px 14px;font-size:.88rem}
  .tip i{color:#8a3a8f}
  .help summary{cursor:pointer;font-weight:600;font-size:.9rem;list-style:none}
  .help summary::-webkit-details-marker{display:none}
  .help summary::after{content:"\F282";font-family:"bootstrap-icons";float:right;transition:transform .2s}
  .help[open] summary::after{transform:rotate(180deg)}
  .help ul{font-size:.85rem;opacity:.9;padding-left:1.1rem;margin:.6rem 0 0}
  .help li{margin-bottom:.4rem}
   .brand-logo{max-height:48px;max-width:180px;object-fit:contain;background:rgba(255,255,255,.95);padding:8px 12px;border-radius:12px}
  @media (max-width:767.98px){
    body{place-items:start center;padding:12px}
    .login-card{border-radius:20px}
    .code-input{font-size:1.5rem;letter-spacing:.4rem}
  }
</style>
</head>
<body>
<section class="card login-card overflow-hidden position-relative">
  <button id="theme-toggle" type="button" class="btn btn-sm btn-outline-secondary position-absolute top-0 end-0 m-3" style="z-index:2" aria-label="Toggle theme"><i class="bi bi-moon-stars"></i></button>

  <div class="row g-0">

    {{-- Left: what is happening --}}
    <div class="col-md-5 side text-white p-4 p-md-5 d-flex flex-column">
      <div class="mb-3 mb-md-4">
        @if(!empty($brandLogoUrl))
          <img src="{{ $brandLogoUrl }}" alt="{{ $brandName ?? 'Festiva' }}" class="brand-logo">
        @else
          <div class="mark"><i class="bi bi-shield-lock"></i></div>
        @endif
      </div>
      <p class="text-uppercase small mb-1 opacity-75">Step 2 of 2</p>
      <h1 class="h3 fw-bold mb-2">Verify it's you</h1>
      <p class="opacity-75 mb-3 mb-md-4">
        Your password was correct. As an extra layer of protection, we need one more check before signing in
        <strong class="text-white">{{ $email }}</strong>.
      </p>

      <details class="help mt-md-auto" id="help">
        <summary>Need help?</summary>
        <ul>
          <li>This sign-in expires after <strong>5 minutes</strong>. If it does, just sign in again.</li>
          <li>After 5 wrong tries you'll be sent back to the sign-in page.</li>
          <li>Lost both your phone and recovery codes? Ask an administrator to reset two-factor authentication for you.</li>
        </ul>
      </details>
    </div>

    {{-- Right: the form --}}
    <div class="col-md-7 p-4 p-md-5 d-flex flex-column justify-content-center">

      @if($errors->any())
        <div class="alert alert-danger d-flex gap-2 align-items-start py-2">
          <i class="bi bi-exclamation-triangle"></i><div>{{ $errors->first() }}</div>
        </div>
      @endif

      <form method="post" action="{{ route('two-factor.challenge.store') }}" id="challengeForm">@csrf

        <div id="codeBox">
          <label class="form-label fw-semibold" for="code">Authenticator code</label>
          <input id="code" name="code" class="form-control form-control-lg code-input mb-2"
                 inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" maxlength="6" placeholder="••••••" autofocus>
          <div class="tip mb-3">
            <i class="bi bi-phone"></i>
            Open your authenticator app and enter the 6-digit number shown for <strong>Festiva</strong>.
            It changes every 30 seconds, so enter the current one.
          </div>
        </div>

        <div id="recoveryBox" class="d-none">
          <label class="form-label fw-semibold" for="recovery">Recovery code</label>
          <input id="recovery" name="recovery_code" class="form-control form-control-lg mb-2" autocomplete="off" placeholder="xxxxxxxxxx-xxxxxxxxxx">
          <div class="tip mb-3">
            <i class="bi bi-key"></i>
            Lost your phone? Enter one of the recovery codes you saved. <strong>Each code works only once.</strong>
          </div>
        </div>

        <button class="btn btn-primary btn-lg w-100" id="verifyBtn"><i class="bi bi-check2-circle"></i> Verify and sign in</button>
      </form>

      <div class="d-flex flex-wrap justify-content-between gap-2 mt-3 small">
        <button type="button" id="swap" class="btn btn-link btn-sm p-0">Use a recovery code instead</button>
        <a href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> Back to sign in</a>
      </div>
    </div>

  </div>
</section>

<script>
  const k='festiva-theme',h=document.documentElement,b=document.getElementById('theme-toggle');
  function t(v){h.dataset.theme=v;b.innerHTML=v==='dark'?'<i class="bi bi-sun"></i>':'<i class="bi bi-moon-stars"></i>'}
  t(localStorage.getItem(k)||'light');
  b.onclick=()=>{let v=h.dataset.theme==='dark'?'light':'dark';localStorage.setItem(k,v);t(v)};

  // "Need help?" is open on wide screens and folded on phones
  const help=document.getElementById('help');
  if(window.matchMedia('(min-width:768px)').matches) help.open=true;

  const codeBox=document.getElementById('codeBox'), recBox=document.getElementById('recoveryBox'),
        swap=document.getElementById('swap'), code=document.getElementById('code'), rec=document.getElementById('recovery'),
        form=document.getElementById('challengeForm');
  swap.onclick=()=>{
    const useRecovery=recBox.classList.toggle('d-none')===false;
    codeBox.classList.toggle('d-none',useRecovery);
    code.value=''; rec.value='';
    (useRecovery?rec:code).focus();
    swap.textContent=useRecovery?'Use my authenticator app instead':'Use a recovery code instead';
  };

  code.addEventListener('input',()=>{
    code.value=code.value.replace(/\D/g,'').slice(0,6);
    if(code.value.length===6) form.requestSubmit();
  });

  form.addEventListener('submit',()=>{const v=document.getElementById('verifyBtn');v.disabled=true;v.innerHTML='Checking…'});
</script>
</body>
</html>