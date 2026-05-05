<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $category->name }} - Billets & Événements</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --tm-green: #28a745;
            --tm-dark: #121212;
            --tm-gray: #6c757d;
            --tm-border: #dee2e6;
            --tm-bg: #f8f9fa;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: white;
            color: var(--tm-dark);
            margin: 0;
            padding: 0;
        }

        /* Hero Artist Style */
        .category-hero {
            height: 300px;
            background: var(--tm-dark);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .category-hero img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.4;
            filter: blur(2px);
        }

        .category-hero h1 {
            position: relative;
            z-index: 2;
            color: white;
            font-size: 4rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -2px;
            margin: 0;
            text-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .breadcrumb {
            max-width: 1100px;
            margin: 1.5rem auto;
            width: 90%;
            font-size: 0.85rem;
            color: var(--tm-gray);
            font-weight: 500;
        }

        .main-title {
            max-width: 1100px;
            margin: 2rem auto;
            width: 90%;
            font-size: 1.8rem;
            font-weight: 800;
        }

        /* Filter Bar Seatsnet */
        .filter-bar {
            max-width: 1100px;
            margin: 0 auto 3rem;
            width: 90%;
            background: var(--tm-bg);
            padding: 1rem;
            border-radius: 8px;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
            border: 1px solid var(--tm-border);
        }

        .filter-item {
            flex: 1;
            min-width: 150px;
        }

        .filter-item label {
            display: block;
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            color: var(--tm-gray);
            margin-bottom: 0.3rem;
        }

        .filter-item select, .filter-item input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid var(--tm-border);
            border-radius: 4px;
            font-weight: 600;
            outline: none;
        }

        /* Events Table Seatsnet Style */
        .events-table {
            max-width: 1100px;
            margin: 0 auto 100px;
            width: 90%;
            display: flex;
            flex-direction: column;
            gap: 0;
            border: 1px solid var(--tm-border);
            border-bottom: none;
        }

        .event-row {
            display: grid;
            grid-template-columns: 150px 1fr 200px;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid var(--tm-border);
            transition: background 0.2s;
        }

        .event-row:hover {
            background: #fdfdfd;
        }

        .event-date {
            border-right: 1px dotted var(--tm-border);
            padding-right: 1.5rem;
        }

        .date-main {
            font-weight: 800;
            font-size: 1rem;
            display: block;
        }

        .date-sub {
            font-size: 0.75rem;
            color: var(--tm-gray);
            font-weight: 700;
            text-transform: uppercase;
        }

        .event-info {
            padding: 0 2rem;
        }

        .event-name {
            font-weight: 900;
            font-size: 1.25rem;
            text-transform: uppercase;
            margin-bottom: 0.3rem;
        }

        .event-venue {
            font-size: 0.9rem;
            color: var(--tm-gray);
            font-weight: 600;
        }

        .event-inventory {
            font-size: 0.75rem;
            color: var(--tm-green);
            font-weight: 700;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .event-action {
            text-align: right;
        }

        .btn-seatsnet {
            display: inline-block;
            border: 2px solid var(--tm-green);
            color: var(--tm-green);
            text-decoration: none;
            padding: 0.7rem 1.5rem;
            border-radius: 4px;
            font-weight: 800;
            font-size: 0.8rem;
            text-transform: uppercase;
            transition: all 0.2s;
        }

        .btn-seatsnet:hover {
            background: var(--tm-green);
            color: white;
        }

        @media (max-width: 768px) {
            .event-row {
                grid-template-columns: 1fr;
                gap: 1rem;
                text-align: center;
            }
            .event-date { border-right: none; border-bottom: 1px dotted var(--tm-border); padding-right: 0; padding-bottom: 1rem; }
            .event-action { text-align: center; }
        }
    </style>
</head>
<body>

    <header style="padding: 1rem 5%; border-bottom: 1px solid var(--tm-border); display: flex; justify-content: space-between; align-items: center;">
        <a href="/" style="font-size: 1.5rem; font-weight: 900; color:#026cdf; text-decoration:none;">TICKET<span style="color:black">HUB</span></a>
        <a href="/" style="font-weight: 800; color: black; text-decoration: none; font-size: 0.9rem;">Retour à l'accueil</a>
    </header>

    <div class="category-hero">
        <img src="{{ $category->image }}" alt="">
        <h1>{{ $category->name }}</h1>
    </div>

    <div class="breadcrumb">
        Accueil > Événements > <span style="color: var(--tm-dark);">{{ $category->name }}</span>
    </div>

    <h2 class="main-title">Acheter des Billets pour {{ $category->name }}</h2>

    <div class="filter-bar">
        <div class="filter-item">
            <label>Mots-clés</label>
            <input type="text" placeholder="Rechercher...">
        </div>
        <div class="filter-item">
            <label>Ville</label>
            <select>
                <option>Toutes les villes</option>
                @foreach($events->pluck('city')->unique() as $city)
                    <option>{{ $city }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-item">
            <label>Date De</label>
            <input type="date">
        </div>
        <div class="filter-item">
            <label>Date À</label>
            <input type="date">
        </div>
    </div>

    <div class="events-table">
        @forelse($events as $event)
            <div class="event-row">
                <div class="event-date">
                    <span class="date-main">{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</span>
                    <span class="date-sub">{{ \Illuminate\Support\Str::upper(\Carbon\Carbon::parse($event->date)->translatedFormat('l')) }}</span>
                    <span class="date-sub" style="display:block; margin-top:2px;">{{ \Carbon\Carbon::parse($event->date)->format('H:i') }}</span>
                </div>
                
                <div class="event-info">
                    <div class="event-name">{{ $event->title }}</div>
                    <div class="event-venue">{{ $event->venue }} - {{ $event->city }}</div>
                    @php 
                        $totalTickets = $event->ticketTypes->sum(function($t){ return $t->capacity - $t->sold; });
                    @endphp
                    @if($totalTickets > 0)
                        <div class="event-inventory">
                            <span style="font-size: 1rem;">🎫</span> {{ $totalTickets }} billets disponibles
                        </div>
                    @else
                        <div class="event-inventory" style="color: var(--tm-gray);">
                            Indisponible actuellement
                        </div>
                    @endif
                </div>

                <div class="event-action">
                    @if($totalTickets > 0)
                        <a href="{{ route('events.show', $event->slug) }}" class="btn-seatsnet">Voir les Billets</a>
                    @else
                        <a href="#" style="color: var(--tm-green); font-weight: 800; font-size: 0.8rem; text-decoration: underline;">M'alerter</a>
                    @endif
                </div>
            </div>
        @empty
            <div style="padding: 5rem; text-align: center; color: var(--tm-gray); font-weight: 600;">
                Aucun événement trouvé dans cette catégorie.
            </div>
        @endforelse
    </div>

</body>
</html>
