<x-app-layout>
	<x-slot name="bodyAttributes"> data-no-full-reload</x-slot>
	<x-slot name="header">Administration de l'hôtel</x-slot>
	
	<div class="row">
		<div class="col-md-3 mb-3">
			<div class="card border-0 shadow-sm stat-card">
				<div class="card-body text-center">
					<i class="bi bi-calendar-check text-info stat-card-icon"></i>
					<h5 class="card-title mt-1">Total</h5>
					<h3 class="text-info" id="hotel-stat-total">{{ $stats['total'] }}</h3>
					<a href="{{ route('hotel.reservations.index') }}" class="btn btn-sm btn-outline-info mt-1">Voir toutes</a>
				</div>
			</div>
		</div>
		<div class="col-md-3 mb-3">
			<div class="card border-0 shadow-sm stat-card">
				<div class="card-body text-center">
					<i class="bi bi-clock text-warning stat-card-icon"></i>
					<h5 class="card-title mt-1">En attente</h5>
					<h3 class="text-warning" id="hotel-stat-pending">{{ $stats['pending'] }}</h3>
					<a href="{{ route('hotel.reservations.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-warning mt-1">Traiter</a>
				</div>
			</div>
		</div>
		<div class="col-md-3 mb-3">
			<div class="card border-0 shadow-sm stat-card">
				<div class="card-body text-center">
					<i class="bi bi-check-circle text-success stat-card-icon"></i>
					<h5 class="card-title mt-1">Validées</h5>
					<h3 class="text-success" id="hotel-stat-validated">{{ $stats['validated'] }}</h3>
					<a href="{{ route('hotel.reservations.index', ['status' => 'validated']) }}" class="btn btn-sm btn-outline-success mt-1">Voir</a>
				</div>
			</div>
		</div>
		<div class="col-md-3 mb-3">
			<div class="card border-0 shadow-sm stat-card">
				<div class="card-body text-center">
					<i class="bi bi-people text-primary stat-card-icon"></i>
					<h5 class="card-title mt-1">Groupes</h5>
					<h3 class="text-primary" id="hotel-stat-groups">{{ $stats['groups'] }}</h3>
					<small class="text-muted">Actifs</small>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-8">
			<div class="card border-0 shadow-sm">
				<div class="card-header bg-transparent py-2 d-flex justify-content-between align-items-center">
					<h5 class="mb-0 card-title">Enregistrements récents</h5>
					<a href="{{ route('hotel.reservations.index') }}" class="btn btn-sm btn-outline-primary">Voir toutes</a>
				</div>
				<div class="card-body py-2" id="hotel-recent-reservations-container">
					@include('hotel.partials.recent-reservations', ['recentReservations' => $recentReservations])
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="card border-0 shadow-sm">
				<div class="card-header bg-transparent py-2">
					<h5 class="mb-0 card-title">Actions rapides</h5>
				</div>
				<div class="card-body py-2">
					<div class="d-grid gap-2">
						<a href="{{ route('hotel.qr') }}" class="btn btn-primary">
							<i class="bi bi-qr-code me-2"></i>Générer QR Code
						</a>
						<a href="{{ route('hotel.reservations.index') }}" class="btn btn-outline-primary">
							<i class="bi bi-list-ul me-2"></i>Voir tous les enregistrements
						</a>
						<a href="{{ route('hotel.rooms.index') }}" class="btn btn-outline-secondary">
							<i class="bi bi-door-open me-2"></i>Gérer les chambres
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script>
	(function() {
		document.addEventListener('DOMContentLoaded', function() {
			var refreshUrl = "{{ route('hotel.dashboard.refresh') }}";
			var container = document.getElementById('hotel-recent-reservations-container');
			function poll() {
				if (!refreshUrl || !container) return;
				fetch(refreshUrl, { method: 'GET', headers: { 'Accept': 'application/json' } })
					.then(function(r) { return r.json(); })
					.then(function(data) {
						if (!data.success) return;
						var s = data.stats;
						if (s) {
							var el = document.getElementById('hotel-stat-total'); if (el) el.textContent = s.total;
							el = document.getElementById('hotel-stat-pending'); if (el) el.textContent = s.pending;
							el = document.getElementById('hotel-stat-validated'); if (el) el.textContent = s.validated;
							el = document.getElementById('hotel-stat-groups'); if (el) el.textContent = s.groups;
						}
						if (container && data.recent_reservations_html !== undefined) container.innerHTML = data.recent_reservations_html;
					})
					.catch(function(err) { console.error('Hotel dashboard refresh:', err); });
			}
			setInterval(poll, 30000);
		});
	})();
	</script>
</x-app-layout>
