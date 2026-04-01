@extends('layouts.app')

@section('contenus')
    <div class="container">
        <h1>Barometre trimestriel de l'annee {{ \Carbon\Carbon::now()->year }}</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>Trimestre</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($filteredFormulairebars as $f)
                    <tr>
                        <td>Trimestre {{ $f->trimestre }}</td>
                        <td>
                            @if ($f->notification && $f->notification->is_read)
                                <span class="btn btn-secondary disabled">Transmis</span>
                            @elseif ($f->estRenseigne)
                                <a href="{{ route('notification.validateb', $f->id) }}" class="btn btn-success">
                                    <span class="btn-label"><i class="fa fa-check"></i></span> Valider
                                </a>
                            @else
                                <a href="{{ route('barometres.create', $f) }}" class="btn btn-primary">
                                    <span class="btn-label"><i class="fa fa-plus"></i></span> Creer
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-danger">
                            {{ $compagnie ? 'Aucun trimestre disponible.' : 'Aucune compagnie n\'est associee a votre compte.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
