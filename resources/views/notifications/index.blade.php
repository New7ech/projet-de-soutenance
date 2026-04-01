@extends('layouts.app')

@section('contenus')
    <div class="container">
        <div class="page-inner">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Notifications</h1>
            </div>

            @forelse ($notifications as $notification)
                @php
                    $data = json_decode($notification->data, true) ?? [];
                @endphp
                <div class="card mb-3">
                    <div class="card-body d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <h5 class="card-title mb-1">{{ $data['message'] ?? 'Notification sans message' }}</h5>
                            <p class="text-muted mb-0">
                                {{ is_null($notification->read_at) ? 'Non lue' : 'Lue' }}
                                •
                                {{ optional($notification->created_at)->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('notifications.show', $notification->id) }}" class="btn btn-outline-primary btn-sm">
                                Voir
                            </a>

                            @if (is_null($notification->read_at))
                                <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm">Marquer comme lue</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info mb-0">
                    Aucune notification.
                </div>
            @endforelse
        </div>
    </div>
@endsection
