@if($rooms->count() > 0)
    <div class="row g-3">
        @foreach($rooms as $room)
            <div class="col-md-4 col-lg-3">
                <div class="card border h-100 {{ $room->cleaning_state === 'in_progress' ? 'border-info' : 'border-warning' }}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">Chambre {{ $room->room_number }}</h5>
                            <span class="badge {{ $room->cleaning_state === 'in_progress' ? 'bg-info' : 'bg-warning text-dark' }}">
                                {{ $room->cleaning_state === 'in_progress' ? 'En cours' : 'En attente' }}
                            </span>
                        </div>
                        <p class="text-muted small mb-2">{{ $room->roomType->name ?? '-' }} @if($room->floor)– {{ $room->floor }} @endif</p>
                        <div class="d-flex gap-2">
                            @if($room->cleaning_state === 'pending')
                                <form action="{{ route('housekeeping.rooms.start-cleaning', $room) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">Démarrer</button>
                                </form>
                            @endif
                            @if($room->cleaning_state === 'in_progress')
                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#completeModal{{ $room->id }}">Terminer</button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="completeModal{{ $room->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Terminer le nettoyage – Chambre {{ $room->room_number }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('housekeeping.rooms.complete-cleaning', $room) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <label class="form-label">Notes (optionnel)</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="Remarques éventuelles..."></textarea>
                                <div class="mt-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="client_linen_flagged" value="1" id="clientLinen{{ $room->id }}" data-room-id="{{ $room->id }}">
                                        <label class="form-check-label" for="clientLinen{{ $room->id }}">Linge client oublié dans la chambre</label>
                                    </div>
                                    <div class="client-linen-desc mt-2" id="clientLinenDesc{{ $room->id }}" style="display: none;">
                                        <label class="form-label small">Description du linge</label>
                                        <textarea name="client_linen_description" class="form-control form-control-sm" rows="2" placeholder="Ex: chemise, pantalon..."></textarea>
                                        <small class="text-muted">La buanderie sera notifiée.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-success">Valider – Chambre disponible</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
        <p class="text-muted mt-3 mb-0">Aucune chambre à nettoyer pour le moment.</p>
        <a href="{{ route('housekeeping.dashboard') }}" class="btn btn-outline-primary mt-3">Retour au tableau de bord</a>
    </div>
@endif
