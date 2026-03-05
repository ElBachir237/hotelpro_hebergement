<x-app-layout>
    <x-slot name="bodyAttributes"> data-no-full-reload</x-slot>
    <x-slot name="header">{{ __('Tableau de bord Réception') }}</x-slot>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <p class="text-muted small mb-0"><i class="bi bi-building me-1"></i>{{ auth()->user()->hotel->name }}</p>
        <div class="d-flex gap-2">
            <a href="{{ route('reception.reservations.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-list-ul me-1"></i>Tous les enregistrements
            </a>
            <a href="{{ route('reception.rooms.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-door-open me-1"></i>État des chambres
            </a>
            <a href="{{ route('reception.guests.staying') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-person-check me-1"></i>Clients en séjour
            </a>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="reception-dashboard-refresh-btn">
                <i class="bi bi-arrow-clockwise me-1"></i>Actualiser
            </button>
        </div>
    </div>

    <div class="py-2">
        <div class="container-fluid">

            <!-- Statistiques rapides -->
            <div class="row mb-3">
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm stat-card">
                        <div class="card-body text-center">
                            <i class="bi bi-box-arrow-in-right stat-card-icon text-primary"></i>
                            <h3 class="mt-1 mb-0" id="reception-stat-arrivees">{{ $stats['arrivees_aujourd_hui'] }}</h3>
                            <p class="mb-0 small">Enregistrés</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm stat-card">
                        <div class="card-body text-center">
                            <i class="bi bi-box-arrow-right stat-card-icon text-primary"></i>
                            <h3 class="mt-1 mb-0" id="reception-stat-departs">{{ $stats['departs_aujourd_hui'] }}</h3>
                            <p class="mb-0 small">Départs aujourd'hui</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm stat-card">
                        <div class="card-body text-center">
                            <i class="bi bi-door-open stat-card-icon text-primary"></i>
                            <h3 class="mt-1 mb-0"><span id="reception-stat-chambres-occupees">{{ $stats['chambres_occupees'] }}</span> / <span id="reception-stat-chambres-total">{{ $stats['chambres_total'] }}</span></h3>
                            <p class="mb-0 small">Occupation</p>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm stat-card">
                        <div class="card-body text-center">
                            <i class="bi bi-clock stat-card-icon text-primary"></i>
                            <h3 class="mt-1 mb-0">{{ $stats['en_attente'] }}</h3>
                            <p class="mb-0 small">En attente</p>
                        </div>
                    </div>
                </div> -->
            </div>

            <!-- Action rapide : Linge client -->
            <div class="card border-0 shadow-sm mb-3 border-primary border">
                <div class="card-body py-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-basket text-primary me-2 stat-card-icon"></i>
                        <div>
                            <h5 class="mb-1">Linge client – Dépôt à la réception</h5>
                            <p class="text-muted small mb-0">Enregistrer un dépôt de linge laissé par un client (à laver / à repasser). La buanderie sera notifiée.</p>
                        </div>
                    </div>
                    <a href="{{ route('reception.client-linen.index') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Enregistrer un linge client
                    </a>
                </div>
            </div>

            <!-- Nouvelles demandes (prioritaire) -->
            <div id="reception-nouvelles-demandes-container">
            @if($nouvellesDemandes->count() > 0)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header py-2">
                    <h5 class="mb-0 card-title">
                        <i class="bi bi-bell-fill me-2"></i>
                        Enregistrement(s) à traiter ({{ $nouvellesDemandes->count() }})
                    </h5>
                </div>
                <div class="card-body py-2">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-striped align-middle mb-0 app-table table-compact" aria-label="Nouvelles demandes à traiter">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col"><i class="bi bi-clock me-1 text-muted"></i>Reçue</th>
                                    <th scope="col"><i class="bi bi-person me-1 text-muted"></i>Client</th>
                                    <th scope="col"><i class="bi bi-telephone me-1 text-muted"></i>Contact</th>
                                    <th scope="col"><i class="bi bi-calendar-range me-1 text-muted"></i>Dates</th>
                                    <th scope="col"><i class="bi bi-door-open me-1 text-muted"></i>Chambre</th>
                                    <th scope="col" class="text-center w-actions">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($nouvellesDemandes as $reservation)
                                <tr>
                                    <td>
                                        <strong class="text-danger">{{ $reservation->created_at->diffForHumans() }}</strong>
                                    </td>
                                    <td>
                                        <strong class="text-black">{{ $reservation->client_full_name }}</strong><br>
                                        <small class="text-black">{{ $reservation->data['nombre_adultes'] }} adulte(s), {{ $reservation->data['nombre_enfants'] ?? 0 }} enfant(s)</small>
                                    </td>
                                    <td>
                                        <small class="text-black">
                                            <i class="text-black bi bi-envelope me-1"></i>{{ $reservation->client_email }}<br>
                                            <i class="text-black bi bi-telephone me-1"></i>{{ $reservation->client_phone }}
                                        </small>
                                    </td>
                                    <td class="text-black">
                                        {{ $reservation->check_in_date->format('d/m') }} → {{ $reservation->check_out_date->format('d/m') }}<br>
                                        <small class="text-black badge bg-info">{{ $reservation->check_in_date->diffInDays($reservation->check_out_date) }} nuits</small>
                                    </td>
                                    <td>
                                        <small class="text-black">{{ $reservation->roomType->name ?? 'Non spécifié' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex flex-wrap gap-1 justify-content-center">
                                            <a href="{{ route('reception.reservations.show', $reservation->id) }}" class="btn btn-outline-primary btn-sm" title="Voir détails">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            @if($reservation->status === 'pending')
                                                <form action="{{ route('reception.reservations.validate', $reservation->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Valider cet enregistrement ?')" title="Valider">
                                                        <i class="bi bi-check-circle"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('reception.reservations.reject', $reservation->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Rejeter cet enregistrement ?')" title="Rejeter">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
            </div>

            <!-- Arrivées du jour -->
            <div id="reception-arrivees-container">
                @include('reception.partials.dashboard-arrivees', ['arriveesAujourdhui' => $arriveesAujourdhui])
            </div>

            <!-- Départs du jour -->
            <div id="reception-departs-container">
                @include('reception.partials.dashboard-departs', ['departsAujourdhui' => $departsAujourdhui])
            </div>
            
		</div>
	</div>
    
    @push('scripts')
    <script>
    (function() {
        var refreshUrl = "{{ route('reception.dashboard.refresh') }}";
        function refreshDashboard() {
            if (!refreshUrl) return;
            fetch(refreshUrl, { method: 'GET', headers: { 'Accept': 'application/json' } })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (!data.success) return;
                    var s = data.stats;
                    if (s) {
                        var el = document.getElementById('reception-stat-arrivees'); if (el) el.textContent = s.arrivees_aujourd_hui;
                        el = document.getElementById('reception-stat-departs'); if (el) el.textContent = s.departs_aujourd_hui;
                        el = document.getElementById('reception-stat-chambres-occupees'); if (el) el.textContent = s.chambres_occupees;
                        el = document.getElementById('reception-stat-chambres-total'); if (el) el.textContent = s.chambres_total;
                    }
                    var c = document.getElementById('reception-nouvelles-demandes-container');
                    if (c && data.nouvelles_demandes_html !== undefined) c.innerHTML = data.nouvelles_demandes_html || '';
                    c = document.getElementById('reception-arrivees-container');
                    if (c && data.arrivees_html !== undefined) c.innerHTML = data.arrivees_html;
                    c = document.getElementById('reception-departs-container');
                    if (c && data.departs_html !== undefined) c.innerHTML = data.departs_html;
                })
                .catch(function(err) { console.error('Reception dashboard refresh:', err); });
        }
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('reception-dashboard-refresh-btn') && document.getElementById('reception-dashboard-refresh-btn').addEventListener('click', refreshDashboard);
            setInterval(refreshDashboard, 30000);
            document.body.addEventListener('submit', function(e) {
                var form = e.target;
                if (form && form.getAttribute('data-ajax-validate')) {
                    e.preventDefault();
                    if (!confirm('Valider cet enregistrement ?')) return;
                    fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(function(r) { return r.json().catch(function() { return {} }); })
                        .then(function(data) {
                            if (data.success) { alert('Enregistrement validé.'); refreshDashboard(); }
                            else { alert('Erreur: ' + (data.message || 'Échec')); }
                        }).catch(function() { alert('Erreur de connexion'); });
                }
                if (form && form.getAttribute('data-ajax-reject')) {
                    e.preventDefault();
                    var raison = prompt('Raison du rejet (optionnel):');
                    if (raison === null) return;
                    var fd = new FormData(form);
                    if (raison) fd.append('reason', raison);
                    fetch(form.action, { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(function(r) { return r.json().catch(function() { return {} }); })
                        .then(function(data) {
                            if (data.success) { alert('Enregistrement rejeté.'); refreshDashboard(); }
                            else { alert('Erreur: ' + (data.message || 'Échec')); }
                        }).catch(function() { alert('Erreur de connexion'); });
                }
            });
        });
    })();
    </script>
    @endpush
</x-app-layout>
