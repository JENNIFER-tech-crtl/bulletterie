<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center w-full">
            <div>
                <h1 class="text-2xl font-black text-gray-900">Notifications</h1>
                <p class="text-gray-500 text-sm">Restez informé des ventes et des alertes système.</p>
            </div>
            @if($notifications->where('is_read', false)->count() > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm font-bold text-indigo-600 hover:text-indigo-800 transition">
                        Tout marquer comme lu
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="divide-y divide-gray-100">
                    @forelse($notifications as $notification)
                        <div class="p-6 flex items-start gap-4 {{ $notification->is_read ? 'opacity-60' : 'bg-indigo-50/30' }}">
                            <div class="shrink-0 mt-1">
                                @if($notification->type === 'stock_alert')
                                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                                        ⚠️
                                    </div>
                                @else
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                                        ℹ️
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <p class="text-sm font-medium text-gray-900 leading-relaxed">
                                        {{ $notification->message }}
                                    </p>
                                    @if(!$notification->is_read)
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-xs font-bold text-indigo-600 hover:underline">
                                                Lire
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                <span class="text-xs text-gray-400 font-semibold mt-2 block uppercase tracking-wider">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="p-12 text-center">
                            <div class="text-4xl mb-4">📭</div>
                            <p class="text-gray-500 font-medium">Vous n'avez aucune notification pour le moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>
            
            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
