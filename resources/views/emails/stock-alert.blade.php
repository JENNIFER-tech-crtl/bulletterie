<x-mail::message>
# Rupture de Stock Détectée

@if($recipientRole === 'Admin')
📢 **Alerte Administrateur**
@else
⚠️ **Alerte Organisateur**
@endif

La catégorie de billets **{{ $ticketType->name }}** pour l'événement **{{ $event->title }}** est désormais **épuisée**.

<x-mail::panel>
**Détails de l'événement :**
- **Organisateur :** {{ $event->user->name }}
- **Lieu :** {{ $event->venue }}, {{ $event->city }}
- **Date :** {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y H:i') }}
</x-mail::panel>

@if($recipientRole === 'Organisateur')
Il se peut que des clients potentiels ne puissent plus acheter de billets pour cette catégorie. Nous vous recommandons d'augmenter le quota si le lieu le permet.
@else
L'organisateur a été notifié et invité à augmenter son quota si possible.
@endif

<x-mail::button :url="config('app.url') . '/dashboard'">
Accéder au Dashboard
</x-mail::button>

Merci,<br>
L'équipe {{ config('app.name') }}
</x-mail::message>
