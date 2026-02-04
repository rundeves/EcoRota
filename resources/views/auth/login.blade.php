<!doctype html>
<html lang="pt-PT" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Login • ECO-ROTA</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <style>
    body{
      min-height:100vh;
      background:
        radial-gradient(1000px 450px at 20% 0%, rgba(14,165,233,.18), transparent 55%),
        radial-gradient(900px 450px at 90% 10%, rgba(34,197,94,.16), transparent 55%),
        #0b1220;
      display:flex; align-items:center; justify-content:center;
      padding: 18px;
    }
    .cardx{
      width:min(460px, 100%);
      border-radius: 18px;
      background: rgba(255,255,255,.94);
      border: 1px solid rgba(148,163,184,.25);
      box-shadow: 0 20px 60px rgba(0,0,0,.35);
      overflow:hidden;
    }
    .head{
      padding: 18px 18px 12px;
      background: linear-gradient(135deg, rgba(14,165,233,.18), rgba(34,197,94,.12));
      border-bottom: 1px solid rgba(148,163,184,.18);
    }
    .brand{display:flex; gap:12px; align-items:center;}
    .logo{
      width:44px;height:44px;border-radius: 14px;
      display:grid; place-items:center;
      background: rgba(14,165,233,.16);
      color:#0284c7;
      font-size: 24px;
    }
  </style>
</head>
<body>
  <div class="cardx">
    <div class="head">
      <div class="brand">
        <div class="logo"><i class='bx bxs-leaf'></i></div>
        <div>
          <div class="fw-bold">ECO-ROTA</div>
          <small class="text-secondary">Acesso ao sistema municipal</small>
        </div>
      </div>
    </div>

    <div class="p-4">
      @if($errors->any())
        <div class="alert alert-danger">
          <div class="fw-semibold mb-1">Não foi possível entrar:</div>
          <ul class="mb-0">
            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('login.store') }}" class="needs-validation" novalidate>
        @csrf

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control form-control-lg" value="{{ old('email') }}" required>
          <div class="invalid-feedback">Informe um email válido.</div>
        </div>

        <div class="mb-3">
          <label class="form-label">Palavra-passe</label>
          <input type="password" name="password" class="form-control form-control-lg" required>
          <div class="invalid-feedback">Informe a palavra-passe.</div>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
            <label class="form-check-label" for="remember">Manter sessão</label>
          </div>
          <span class="text-secondary small"><i class='bx bx-lock'></i> Sessão segura</span>
        </div>

        <button class="btn btn-primary btn-lg w-100">
          <i class='bx bx-log-in'></i> Entrar
        </button>

        <div class="mt-3 small text-secondary">
          <a href="users">link</a>
        </div>
      </form>
    </div>
  </div>

  <script>
    (function(){
      const forms = document.querySelectorAll('.needs-validation');
      forms.forEach(f=>{
        f.addEventListener('submit', (e)=>{
          if(!f.checkValidity()){
            e.preventDefault();
            e.stopPropagation();
          }
          f.classList.add('was-validated');
        });
      });
    })();
  </script>
</body>
</html>
