@php
    $loginAction = $loginAction ?? route('connexion');
@endphp

<main class="d-flex align-items-center min-vh-100 py-3 auth-login-page">
  <div class="container">
    <div class="card login-card mx-auto">
      <div class="row g-0">
        <div class="col-md-5">
          <img
            src="{{ asset('assets/img/bg-404.jpeg') }}"
            alt="login"
            class="login-card-img img-fluid"
          />
        </div>
        <div class="col-md-7">
          <div class="card-body">
            <div class="brand-wrapper text-center mb-4">
              <img
                src="{{ asset('assets/img/obstour.jpg') }}"
                alt="logo"
                class="logo"
              />
            </div>
            <p class="login-card-description text-center">
              Connectez-vous a votre compte
            </p>

            @if ($errors->any())
              <div class="alert alert-danger">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form action="{{ $loginAction }}" method="POST">
              @csrf
              <div class="mb-3">
                <label for="email" class="visually-hidden">Email</label>
                <input
                  type="email"
                  name="email"
                  id="email"
                  class="form-control"
                  placeholder="Adresse email"
                  required
                  autofocus
                />
              </div>
              <div class="mb-3">
                <label for="password" class="visually-hidden">Mot de passe</label>
                <input
                  type="password"
                  name="password"
                  id="password"
                  class="form-control"
                  placeholder="***********"
                  required
                />
              </div>
              <button type="submit" id="login" class="btn btn-primary mb-4">
                Connexion
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
