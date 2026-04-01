@php
    $user = Auth::user();
    $avatar = $user->avatar ?: asset('assets/img/avatar.png');
    $canSeeNotifications = $user->hasAnyRole(['admin', 'obstour']);
@endphp

<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
    <div class="container-fluid">
        <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
        </nav>

        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
            @if ($canSeeNotifications)
                <li class="nav-item topbar-icon dropdown hidden-caret">
                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        id="notifDropdown"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >
                        <i class="fa fa-bell"></i>
                        <span class="notification">{{ $unreadNotificationsCount ?? 0 }}</span>
                    </a>

                    <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
                        <li>
                            <div class="dropdown-title">
                                Vous avez {{ $unreadNotificationsCount ?? 0 }} notification(s) non lue(s)
                            </div>
                        </li>
                        <li>
                            <div class="notif-scroll scrollbar-outer">
                                <div class="notif-center">
                                    @forelse (($headerNotifications ?? collect()) as $notification)
                                        @php
                                            $data = json_decode($notification->data, true) ?? [];
                                        @endphp
                                        <a href="{{ route('notifications.show', $notification->id) }}">
                                            <div class="notif-icon {{ is_null($notification->read_at) ? 'notif-info' : 'notif-primary' }}">
                                                <i class="fa fa-bell"></i>
                                            </div>
                                            <div class="notif-content">
                                                <span class="block">{{ $data['message'] ?? 'Notification sans message' }}</span>
                                                <span class="time">{{ optional($notification->created_at)->diffForHumans() }}</span>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="notif-content px-3 py-2">
                                            <span class="block">Aucune notification disponible.</span>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </li>
                        <li>
                            <a class="see-all" href="{{ route('notifications.index') }}">
                                Voir toutes les notifications <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                    </ul>
                </li>
            @endif

            <li class="nav-item topbar-user dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                    <div class="avatar-sm">
                        <img src="{{ $avatar }}" alt="Image de profil" class="avatar-img rounded-circle" />
                    </div>
                    <span class="profile-username">
                        <span class="fw-bold">{{ $user->name }}</span>
                    </span>
                </a>

                <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <li>
                        <div class="dropdown-user-scroll scrollbar-outer">
                            <div class="user-box d-flex align-items-center">
                                <div class="avatar-lg me-3">
                                    <img src="{{ $avatar }}" alt="Image de profil" class="avatar-img rounded" />
                                </div>
                                <div class="u-text">
                                    <h4>Profil</h4>
                                    <p class="text-muted">{{ $user->name }}</p>
                                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-xs btn-secondary">Voir profil</a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="{{ route('deconnexion') }}">Deconnexion</a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
