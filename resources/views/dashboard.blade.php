<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">

                <!-- Messages de session -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Bouton ajouter -->
                
                <!-- Boutons d'action -->
<div class="d-flex justify-content-between mb-4">
    <!-- Bouton ajouter -->
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ajouterSiteModal">
        Ajouter un site
    </button>

    <div>
        <a href="#" class="btn btn-outline-info me-2" data-bs-toggle="modal" data-bs-target="#messagesModal">
         Voir les messages
        </a>

        <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#voirReservationsModal">
            Voir les réservations
        </button>
    </div>
</div>

                

                <!-- Tableau des sites -->
                <div class="table-responsive mt-4">
                    <table class="table table-hover table-bordered align-middle shadow-sm rounded">
                        <thead class="table-light">
                            <tr class="align-middle text-center">
                                <th>Image</th>
                                <th>Nom</th>
                                <th>Localisation</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sites as $site)
                                <tr>
                                    <td class="text-center">
                                        @if ($site->image)
                                            <img src="{{ asset('storage/' . $site->image) }}" alt="Image" width="100" class="img-thumbnail">
                                        @else
                                            <span class="text-muted">Aucune</span>
                                        @endif
                                    </td>
                                    <td>{{ $site->nom }}</td>
                                    <td>{{ $site->localisation }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('sites.destroy', $site->id) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Aucun site enregistré pour le moment.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>


                <!-- Modale Bootstrap -->
                <div class="modal fade" id="ajouterSiteModal" tabindex="-1" aria-labelledby="ajouterSiteModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content text-black">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="ajouterSiteModalLabel">Ajouter un site touristique</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                            </div>
                            <form action="{{ route('sites.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="nom" class="form-label">Nom du site</label>
                                            <input type="text" name="nom" class="form-control" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="localisation" class="form-label">Localisation</label>
                                            <input type="text" name="localisation" class="form-control" required>
                                        </div>
                                        
                                        <div class="col-12">
                                            <label for="image" class="form-label">Image</label>
                                            <input type="file" name="image" class="form-control" accept="image/*">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-success">Enregistrer</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Fin Modale -->

            </div>
        </div>
    </div>
    <!-- Modale Voir les Réservations -->
<div class="modal fade" id="voirReservationsModal" tabindex="-1" aria-labelledby="voirReservationsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content text-black">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title" id="voirReservationsModalLabel">Liste des réservations</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                @if(count($reservations) > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Nombre de personnes</th>
                                    <th>Site</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reservations as $res)
                                <tr>
                                    <td>{{ $res->visiteur->name ?? 'Non défini' }}</td>
                                    <td>{{ $res->visiteur->email ?? 'Non défini' }}</td>
                                    <td>{{ $res->nombre_personnes }}</td>
                                    <td>{{ $res->site->nom ?? 'Site inconnu' }}</td>
                                    <td>{{ $res->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucune réservation enregistrée pour le moment.</p>
                @endif
            </div>
        </div>
    </div>
</div>


<!-- Modale Messages -->
<div class="modal fade" id="messagesModal" tabindex="-1" aria-labelledby="messagesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-black">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="messagesModalLabel">Messages des visiteurs</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                @php
                    $messages = session('messages', []);
                @endphp

                @if (count($messages) > 0)
                    <ul class="list-group">
                        @foreach ($messages as $index => $msg)
                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="ms-2 me-auto">
                                    <div class="fw-bold">{{ $msg['prenom'] }} {{ $msg['nom'] }}</div>
                                    <div class="text-muted">{{ $msg['email'] ?? 'email inconnu' }} - {{ \Carbon\Carbon::parse($msg['date'])->format('d/m/Y H:i') }}</div>
                                    <p class="mt-2 mb-1">{{ $msg['message'] }}</p>
                                </div>
                                <!-- Formulaire suppression -->
                                <form action="{{ route('admin.deleteMessage', ['index' => $index]) }}" method="POST" onsubmit="return confirm('Supprimer ce message ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">Aucun message disponible.</p>
                @endif
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>


</x-app-layout>
