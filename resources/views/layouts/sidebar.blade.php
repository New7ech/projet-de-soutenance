<div class="sidebar sidebar-style-2" data-background-color="dark">
    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            <a href="{{ url('/') }}" class="logo">
                <img
                    src="{{ asset('assets/img/kaiadmin/logo1.png') }}"
                    alt="navbar brand"
                    class="navbar-brand"
                    style="max-height: 50px; width: auto;"
                />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-item">
                    <a href="{{ url('/') }}">
                        <i class="fas fa-home"></i>
                        <p>Accueil</p>
                    </a>
                </li>

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Menu Principal</h4>
                </li>

                @if (auth()->user()->hasRole('admin'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#agence-menu">
                            <i class="fab fa-avianex"></i>
                            <p>Agence de voyages</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="agence-menu">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{{ url('compagnie') }}">
                                        <i class="fas fa-luggage-cart"></i>
                                        <span>Liste des AVT</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('formulaire/trimesters') }}">
                                        <i class="fas fa-toolbox"></i>
                                        <span>Initialisation</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @elseif (auth()->user()->hasRole('obstour'))
                    <li class="nav-item">
                        <a href="{{ url('formulaire/trimesters') }}">
                            <i class="fas fa-toolbox"></i>
                            <p>Initialisation</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('compagnie') }}">
                            <i class="fas fa-luggage-cart"></i>
                            <p>Liste des AVT</p>
                        </a>
                    </li>
                @endif

                @if (auth()->user()->hasRole('compagnie'))
                    <li class="nav-item">
                        <a href="{{ url('mensuel/create') }}">
                            <i class="fas fa-plane-departure"></i>
                            <p>Canevas AVT</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('formulairebarometre/trimesters') }}">
                            <i class="fas fa-toolbox"></i>
                            <p>Barometre AVT</p>
                        </a>
                    </li>
                @elseif (auth()->user()->hasRole('admin'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#demande-menu">
                            <i class="fas fa-plus"></i>
                            <p>Demandes touristiques</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="demande-menu">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{{ url('mensuel/create') }}">
                                        <i class="fas fa-plane-departure"></i>
                                        <span>Canevas AVT</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('formulairebarometre/trimesters') }}">
                                        <i class="fas fa-toolbox"></i>
                                        <span>Barometre AVT</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                @if (auth()->user()->hasAnyRole(['admin', 'obstour']))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#statistique-menu">
                            <i class="fas fa-chart-pie"></i>
                            <p>Statistique</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="statistique-menu">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{{ url('output/sinare') }}">
                                        <i class="fas fa-chart-pie"></i>
                                        <span>Statistique</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('mensuelform/create') }}">
                                        <i class="fas fa-chart-line"></i>
                                        <span>Statistique Graphe</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#output-menu">
                            <i class="fas fa-paste"></i>
                            <p>Output</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="output-menu">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{{ url('output/barometre') }}">
                                        <i class="fas fa-vials"></i>
                                        <span>Barometre</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('output/vactivite') }}">
                                        <i class="fas fa-signal"></i>
                                        <span>Volume activite</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('output/cacircuits') }}">
                                        <i class="fas fa-money-bill-wave"></i>
                                        <span>Chiffre circuit</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('output/zone') }}">
                                        <i class="fab fa-google-wallet"></i>
                                        <span>Zone de provenance</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('output/nbbilletdests') }}">
                                        <i class="fas fa-money-check"></i>
                                        <span>Billet emis continent</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('output/cabilletteries') }}">
                                        <i class="fas fa-plane"></i>
                                        <span>Ca billeteries</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('output/billetsaerienne') }}">
                                        <i class="fab fa-cc-visa"></i>
                                        <span>Billet compagnies aeriennes</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('output/activite') }}">
                                        <i class="fab fa-readme"></i>
                                        <span>Activites connexes</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('output/emploi') }}">
                                        <i class="fas fa-user-lock"></i>
                                        <span>Emplois</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                @if (auth()->user()->hasRole('admin'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#sondage-menu">
                            <i class="fas fa-file-signature"></i>
                            <p>Sondage</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="sondage-menu">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{{ url('barometres') }}">
                                        <i class="fas fa-outdent"></i>
                                        <span>Barometre AVT</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                @if (auth()->user()->hasRole('obstour'))
                    <li class="nav-item">
                        <a href="{{ url('output/formulaire') }}">
                            <i class="fas fa-sort-amount-up"></i>
                            <p>Canevas AVT</p>
                        </a>
                    </li>
                @elseif (auth()->user()->hasRole('admin'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#formulaire-menu">
                            <i class="fab fa-readme"></i>
                            <p>Formulaire</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="formulaire-menu">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a href="{{ url('output/formulaire') }}">
                                        <i class="fas fa-sort-amount-up"></i>
                                        <span>Canevas AVT</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif

                @if (auth()->user()->hasRole('admin'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#administration-menu">
                            <i class="fas fa-user-tie"></i>
                            <p>Administration</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse" id="administration-menu">
                            <ul class="nav nav-collapse">
                                <li class="nav-item">
                                    <a data-bs-toggle="collapse" href="#users-menu">
                                        <i class="fas fa-users"></i>
                                        <p>Utilisateurs</p>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse" id="users-menu">
                                        <ul class="nav nav-collapse">
                                            <li>
                                                <a href="{{ url('/users') }}">
                                                    <span>Liste des utilisateurs</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ url('/users/create') }}">
                                                    <span>Creer un utilisateur</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>

                                <li class="nav-item">
                                    <a data-bs-toggle="collapse" href="#roles-menu">
                                        <i class="fas fa-user-shield"></i>
                                        <p>Roles</p>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse" id="roles-menu">
                                        <ul class="nav nav-collapse">
                                            <li>
                                                <a href="{{ url('/roles') }}">
                                                    <span>Liste des roles</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ url('/roles/create') }}">
                                                    <span>Creer un role</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>

                                <li class="nav-item">
                                    <a data-bs-toggle="collapse" href="#permissions-menu">
                                        <i class="fab fa-audible"></i>
                                        <p>Permission</p>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse" id="permissions-menu">
                                        <ul class="nav nav-collapse">
                                            <li>
                                                <a href="{{ url('/permissions') }}">
                                                    <span>Liste des permissions</span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ url('/permissions/create') }}">
                                                    <span>Creer une permission</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</div>
