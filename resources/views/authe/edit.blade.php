@extends('layouts.app')

@section('contenus')
  <div class="container mt-4">
    <h1 class="mb-4">Editer utilisateur</h1>

    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('auth.update', $user->id) }}" method="POST">
      @csrf
      <div class="mb-3">
        <label for="name" class="form-label">Nom</label>
        <input
          type="text"
          class="form-control"
          id="name"
          name="name"
          value="{{ old('name', $user->name) }}"
          required
        />
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input
          type="email"
          class="form-control"
          id="email"
          name="email"
          value="{{ old('email', $user->email) }}"
          required
        />
      </div>

      <div class="mb-3">
        <label for="compagnie_id" class="form-label">Compagnie</label>
        <select id="compagnie_id" name="compagnie_id" class="form-select">
          <option value="">-- Aucune --</option>
          @foreach ($compagnies as $compagnie)
            <option
              value="{{ $compagnie->id }}"
              {{ old('compagnie_id', $user->compagnie_id) == $compagnie->id ? 'selected' : '' }}
            >
              {{ $compagnie->denomination }}
            </option>
          @endforeach
        </select>
      </div>

      <button type="submit" class="btn btn-primary">Mettre a jour</button>
    </form>

    <a href="{{ route('auth.list') }}" class="btn btn-secondary mt-3">Retour a la liste des utilisateurs</a>
  </div>
@endsection
