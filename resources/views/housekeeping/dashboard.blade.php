<x-app-layout>
    <x-slot name="bodyAttributes"> data-no-full-reload</x-slot>
    <x-slot name="header">Service des étages</x-slot>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0"><i class="bi bi-brush me-2"></i>Tableau de bord Housekeeping</h4>
            <p class="text-muted small mb-0">{{ $hotel->name }}</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('housekeeping.rooms.index') }}" class="btn btn-primary">
                <i class="bi bi-door-open me-1"></i>Chambres à nettoyer
            </a>
            <a href="{{ route('housekeeping.client-linen.create') }}" class="btn btn-outline-primary">
                <i class="bi bi-basket me-1"></i>Linge client (dépôt)
            </a>
        </div>
    </div>

    <!-- Action rapide : Linge client trouvé en chambre -->
    <div class="card border-0 shadow-sm mb-4 border-primary border-2">
        <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <i class="bi bi-basket text-primary me-3" style="font-size: 2rem;"></i>
                <div>
                    <h5 class="mb-1">Linge client – Dépôt (trouvé en chambre)</h5>
                    <p class="text-muted small mb-0">Enregistrer du linge client trouvé en chambre (numéro de chambre, nom client, description). La buanderie sera notifiée.</p>
                </div>
            </div>
            <a href="{{ route('housekeeping.client-linen.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Enregistrer un dépôt de linge client
            </a>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-hourglass-split text-warning" style="font-size: 2rem;"></i>
                    <h3 class="mt-2 mb-0" id="housekeeping-stat-pending">{{ $stats['pending'] }}</h3>
                    <p class="mb-0 text-muted">En attente</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-brush text-info" style="font-size: 2rem;"></i>
                    <h3 class="mt-2 mb-0" id="housekeeping-stat-in-progress">{{ $stats['in_progress'] }}</h3>
                    <p class="mb-0 text-muted">En cours</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-day text-secondary" style="font-size: 2rem;"></i>
                    <h3 class="mt-2 mb-0" id="housekeeping-stat-tasks-today">{{ $stats['total_tasks_today'] }}</h3>
                    <p class="mb-0 text-muted">Tâches aujourd'hui</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                    <h3 class="mt-2 mb-0" id="housekeeping-stat-done-today">{{ $stats['done_today'] }}</h3>
                    <p class="mb-0 text-muted">Terminées aujourd'hui</p>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Chambres en attente -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-hourglass-split me-2"></i>À nettoyer (<span id="housekeeping-pending-count">{{ $roomsPending->count() }}</span>)</h5>
                    <span id="housekeeping-pending-link">@if($roomsPending->count() > 0)<a href="{{ route('housekeeping.rooms.index', ['state' => 'pending']) }}" class="btn btn-sm btn-outline-primary">Voir tout</a>@endif</span>
                </div>
                <div class="card-body" id="housekeeping-rooms-pending-container">
                    @include('housekeeping.partials.rooms-pending', ['rooms' => $roomsPending->take(10)])
                </div>
            </div>
        </div>

        <!-- Chambres en cours -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-brush me-2"></i>En cours (<span id="housekeeping-in-progress-count">{{ $roomsInProgress->count() }}</span>)</h5>
                    <span id="housekeeping-in-progress-link">@if($roomsInProgress->count() > 0)<a href="{{ route('housekeeping.rooms.index', ['state' => 'in_progress']) }}" class="btn btn-sm btn-outline-info">Voir tout</a>@endif</span>
                </div>
                <div class="card-body" id="housekeeping-rooms-in-progress-container">
                    @include('housekeeping.partials.rooms-in-progress', ['rooms' => $roomsInProgress->take(10)])
                </div>
            </div>
        </div>
    </div>

    <p class="text-muted small">
        <i class="bi bi-info-circle me-1"></i>
        Les chambres libérées par la réception (check-out) apparaissent ici en « À nettoyer ». Après avoir terminé le nettoyage, la chambre redevient disponible pour l'enregistrement.
    </p>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var refreshUrl = "{{ route('housekeeping.dashboard.refresh') }}";
        function pollHousekeeping() {
            if (!refreshUrl) return;
            fetch(refreshUrl, { method: 'GET', headers: { 'Accept': 'application/json' } })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (!data.success) return;
                    if (data.stats) {
                        var el = document.getElementById('housekeeping-stat-pending'); if (el) el.textContent = data.stats.pending;
                        el = document.getElementById('housekeeping-stat-in-progress'); if (el) el.textContent = data.stats.in_progress;
                        el = document.getElementById('housekeeping-stat-tasks-today'); if (el) el.textContent = data.stats.total_tasks_today;
                        el = document.getElementById('housekeeping-stat-done-today'); if (el) el.textContent = data.stats.done_today;
                    }
                    var c = document.getElementById('housekeeping-rooms-pending-container');
                    if (c && data.rooms_pending_html !== undefined) c.innerHTML = data.rooms_pending_html;
                    c = document.getElementById('housekeeping-rooms-in-progress-container');
                    if (c && data.rooms_in_progress_html !== undefined) c.innerHTML = data.rooms_in_progress_html;
                    var countEl = document.getElementById('housekeeping-pending-count');
                    if (countEl && data.rooms_pending_count !== undefined) countEl.textContent = data.rooms_pending_count;
                    var linkEl = document.getElementById('housekeeping-pending-link');
                    if (linkEl) linkEl.innerHTML = (data.rooms_pending_count > 0) ? '<a href="{{ route('housekeeping.rooms.index', ['state' => 'pending']) }}" class="btn btn-sm btn-outline-primary">Voir tout</a>' : '';
                    countEl = document.getElementById('housekeeping-in-progress-count');
                    if (countEl && data.rooms_in_progress_count !== undefined) countEl.textContent = data.rooms_in_progress_count;
                    linkEl = document.getElementById('housekeeping-in-progress-link');
                    if (linkEl) linkEl.innerHTML = (data.rooms_in_progress_count > 0) ? '<a href="{{ route('housekeeping.rooms.index', ['state' => 'in_progress']) }}" class="btn btn-sm btn-outline-info">Voir tout</a>' : '';
                })
                .catch(function(err) { console.error('Housekeeping refresh:', err); });
        }
        setInterval(pollHousekeeping, 30000);
    });
    </script>
</x-app-layout>
