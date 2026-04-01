@extends('layouts.app')

@section('contenus')
<div class="container">
    <h1>Rapport mensuel de l'annee {{ \Carbon\Carbon::now()->year }}</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Mois</th>
                <th>Trimestre</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($filteredMensuels as $f)
                <tr>
                    <td>{{ $f->mois }} eme mois</td>
                    <td>Trimestre {{ $f->trimestre }}</td>
                    <td>
                        @if ($f->notification && $f->notification->is_read)
                            <span class="btn btn-secondary disabled">Transmis</span>
                        @elseif ($f->estRenseigne)
                            <a href="{{ route('notification.validate', $f->id) }}" class="btn btn-success"><span class="btn-label"><i class="fa fa-check"></i></span>Valider</a>
                        @elseif ($f->edition)
                            <a href="{{ route('formulaire.create', $f) }}" class="btn btn-warning"><span class="btn-label"><i class="fa fa-exclamation-circle"></i></span>Editer</a>
                        @else
                            <a href="{{ route('formulaire.create', $f) }}" class="btn btn-primary"><span class="btn-label"><i class="fa fa-plus"></i></span> Creer</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-danger">
                        {{ $compagnie ? 'Aucun mois disponible.' : 'Aucune compagnie n\'est associee a votre compte.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
