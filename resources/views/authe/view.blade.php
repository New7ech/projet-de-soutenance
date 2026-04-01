@extends('layouts.app')

@section('contenus')
  <div class="container mt-4">
    <h1>Details</h1>

    <div class="card mb-4">
      <div class="card-body">
        <p><strong>Nom:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Compagnie:</strong> {{ $user->compagnie->denomination ?? 'Aucune' }}</p>
      </div>
    </div>
  </div>
@endsection
