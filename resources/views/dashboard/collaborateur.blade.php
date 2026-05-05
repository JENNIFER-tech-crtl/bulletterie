<x-app-layout>
    <x-slot name="header">
        <div>
            <h1>Scanner de Billets</h1>
            <p>Sélectionnez l'événement pour commencer à scanner les billets à l'entrée.</p>
        </div>
    </x-slot>

    <div style="max-width:800px; margin:0 auto; padding-bottom:5rem;">
        <div class="fluid-card" style="padding:0;">
            <div style="padding:1.5rem; border-bottom:1px solid var(--border-color);">
                <h2 style="font-size:1.1rem; font-weight:800; margin:0;">Événements de l'organisateur</h2>
            </div>

            <div style="padding:1.5rem;">
                <div style="display:grid; gap:1.5rem;">
                    @forelse($events as $event)
                        <div style="display:flex; justify-content:space-between; align-items:center; padding:1.5rem; border:2px solid var(--border-color); border-radius:1rem; transition:0.2s;">
                            <div>
                                <div style="font-size:1.1rem; font-weight:800; color:var(--text-main); margin-bottom:0.2rem;">{{ $event->title }}</div>
                                <div style="font-size:0.8rem; color:var(--text-muted); font-weight:600;">{{ \Carbon\Carbon::parse($event->date)->format('d M Y à H:i') }} • {{ $event->city }}</div>
                            </div>
                            <a href="{{ route('events.scan', $event->id) }}" class="btn-tm" style="background:#16a34a; box-shadow:0 4px 12px rgba(22, 163, 74, 0.2);">
                                📸 Démarrer le Scanner
                            </a>
                        </div>
                    @empty
                        <div style="text-align:center; padding:3rem; color:var(--text-muted); font-weight:600;">
                            L'organisateur n'a aucun événement actif pour le moment.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
