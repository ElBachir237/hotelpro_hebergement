<x-app-layout>
    <x-slot name="bodyAttributes"> data-no-full-reload</x-slot>
    <x-slot name="header">Chambres à nettoyer</x-slot>

    <div class="mb-4">
        <h4 class="mb-0"><i class="bi bi-door-open me-2"></i>Service des étages – Chambres</h4>
        <p class="text-muted small mb-0">{{ $hotel->name }}</p>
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

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-hourglass-split text-warning me-3" style="font-size: 2rem;"></i>
                    <div>
                        <h4 class="mb-0" id="housekeeping-rooms-stat-pending">{{ $stats['pending'] }}</h4>
                        <span class="text-muted">En attente</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-brush text-info me-3" style="font-size: 2rem;"></i>
                    <div>
                        <h4 class="mb-0" id="housekeeping-rooms-stat-in-progress">{{ $stats['in_progress'] }}</h4>
                        <span class="text-muted">En cours</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">État</label>
                    <select name="state" class="form-select" onchange="this.form.submit()">
                        <option value="">Tous (attente + en cours)</option>
                        <option value="pending" {{ request('state') === 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="in_progress" {{ request('state') === 'in_progress' ? 'selected' : '' }}>En cours</option>
                    </select>
                </div>
                @if($floors->isNotEmpty())
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Étage</label>
                    <select name="floor" class="form-select" onchange="this.form.submit()">
                        <option value="">Tous</option>
                        @foreach($floors as $f)
                            <option value="{{ $f }}" {{ request('floor') == $f ? 'selected' : '' }}>{{ $f }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-md-4">
                    <a href="{{ route('housekeeping.rooms.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Grille des chambres -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent">
            <i class="bi bi-grid-3x3-gap me-2"></i>Chambres (<span id="housekeeping-rooms-count-badge">{{ $rooms->count() }}</span>)
        </div>
        <div class="card-body" id="housekeeping-rooms-grid-container">
            @include('housekeeping.rooms.partials.grid', ['rooms' => $rooms])
        </div>
    </div>

    <script>
    (function() {
        document.body.addEventListener('change', function(e) {
            if (e.target.matches('[name="client_linen_flagged"]')) {
                var id = e.target.getAttribute('data-room-id');
                var desc = id ? document.getElementById('clientLinenDesc' + id) : null;
                if (desc) desc.style.display = e.target.checked ? 'block' : 'none';
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            var baseRefresh = "{{ route('housekeeping.rooms.refresh') }}";
            var refreshUrl = baseRefresh + (window.location.search || '');
            var container = document.getElementById('housekeeping-rooms-grid-container');
            var badge = document.getElementById('housekeeping-rooms-count-badge');
            function poll() {
                if (!refreshUrl || !container) return;
                fetch(refreshUrl, { method: 'GET', headers: { 'Accept': 'application/json' } })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        if (!data.success) return;
                        var el = document.getElementById('housekeeping-rooms-stat-pending');
                        if (el && data.stats) el.textContent = data.stats.pending;
                        el = document.getElementById('housekeeping-rooms-stat-in-progress');
                        if (el && data.stats) el.textContent = data.stats.in_progress;
                        if (container && data.rooms_html !== undefined) container.innerHTML = data.rooms_html;
                        if (badge && data.rooms_count !== undefined) badge.textContent = data.rooms_count;
                    })
                    .catch(function(err) { console.error('Housekeeping rooms refresh:', err); });
            }
            setInterval(poll, 30000);
        });
    })();
    </script>
</x-app-layout>
