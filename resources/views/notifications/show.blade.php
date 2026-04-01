@extends('layouts.app')

@section('contenus')
    <div class="container">
        <div class="page-inner">
            <h1 class="h3 mb-4">Details de la notification</h1>

            @if ($notification)
                @php
                    $data = json_decode($notification->data, true) ?? [];
                @endphp

                <div class="card">
                    <div class="card-body">
                        <p class="mb-3">{{ $data['message'] ?? 'Notification sans message' }}</p>
                        <p class="text-muted">
                            Statut : {{ is_null($notification->read_at) ? 'Non lue' : 'Lue' }}
                        </p>

                        @if (is_null($notification->read_at))
                            <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success">Marquer comme lue</button>
                            </form>
                        @else
                            <span class="btn btn-secondary disabled">Deja lue</span>
                        @endif
                    </div>
                </div>
            @else
                <div class="alert alert-info mb-0">
                    Aucune notification trouvee.
                </div>
            @endif
        </div>
    </div>
@endsection
