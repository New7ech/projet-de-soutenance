@extends('layouts.app')

@section('contenus')
  <div class="container">
    <h1 class="mt-4 mb-4">Liste des utilisateurs</h1>

    <table class="table table-striped table-bordered">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Email</th>
          <th>Compagnie</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($users as $user)
          <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->compagnie->denomination ?? 'Aucune' }}</td>
            <td>
              <a href="{{ route('auth.edit', $user->id) }}" class="btn btn-warning btn-sm">Editer</a>
              <a href="{{ route('auth.view', $user->id) }}" class="btn btn-info btn-sm">Voir</a>
              <form action="{{ route('auth.destroy', $user->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button
                  type="submit"
                  class="btn btn-danger btn-sm"
                  onclick="return confirm('Etes-vous sur de vouloir supprimer cet utilisateur ?');"
                >
                  Supprimer
                </button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <a href="{{ url('registration') }}" class="btn btn-primary">Ajouter un nouvel utilisateur</a>
  </div>
@endsection
