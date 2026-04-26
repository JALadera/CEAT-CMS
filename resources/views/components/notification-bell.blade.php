<div x-data="{ open: false }" class="relative inline-block text-left">
    <button @click="open = !open"
        class="relative p-2 text-gray-500 hover:text-orange-700 hover:bg-orange-50 rounded-full transition-all duration-200 focus:outline-none">
        <span class="sr-only">View notifications</span>
        <!-- Bell Icon -->
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        <!-- Unread Count Badge -->
        @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
        @if($unreadCount > 0)
            <span
                class="absolute top-1.5 right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-orange-600 text-[10px] font-bold text-white ring-2 ring-white">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown -->
    <section x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         @click.away="open = false" 
         class="absolute !right-0 !left-auto mt-2 w-80 max-w-[calc(100vw-2rem)] bg-white rounded-xl shadow-2xl z-50 border border-gray-100 overflow-hidden origin-top-right"
         style="display: none;">

        <div class="p-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
            <h3 class="text-sm font-bold text-gray-900">Notifications</h3>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.markAllRead') }}">
                    @csrf
                    <button type="submit"
                        class="text-xs font-semibold text-orange-600 hover:text-orange-700 transition-colors">
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-[400px] overflow-y-auto custom-scrollbar">
            @forelse(auth()->user()->notifications->take(15) as $notification)
                <div class="border-b border-gray-50 last:border-0">
                    <a href="{{ route('notifications.readAndRedirect', $notification) }}"
                        class="block px-4 py-3 hover:bg-orange-50/50 transition-colors {{ $notification->read_at ? 'opacity-75' : 'bg-white' }}">
                        <div class="flex gap-3">
                            <div class="mt-1 flex-shrink-0">
                                <div
                                    class="w-8 h-8 rounded-full flex items-center justify-center {{ $notification->read_at ? 'bg-gray-100 text-gray-400' : 'bg-orange-100 text-orange-600' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1">
                                <p
                                    class="text-sm {{ $notification->read_at ? 'font-normal text-gray-600' : 'font-semibold text-gray-900' }}">
                                    {{ $notification->data['title'] ?? 'New Notification' }}
                                </p>
                                <p class="text-xs text-gray-500 line-clamp-2 mt-0.5">
                                    {{ $notification->data['message'] ?? '' }}
                                </p>
                                <p class="text-[10px] text-gray-400 mt-1">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                            @if(!$notification->read_at)
                                <div class="flex-shrink-0 self-center">
                                    <div class="w-2 h-2 bg-orange-600 rounded-full"></div>
                                </div>
                            @endif
                        </div>
                    </a>
                </div>
            @empty
                <div class="px-4 py-12 text-center">
                    <div
                        class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-gray-100 text-gray-400 mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <p class="text-sm text-gray-500 font-medium">No new notifications</p>
                    <p class="text-xs text-gray-400 mt-1">We'll let you know when something happens.</p>
                </div>
            @endforelse
        </div>

        <div class="p-3 text-center bg-gray-50/50 border-t border-gray-100">
            <a href="{{ route('notifications.index') }}"
                class="text-xs font-bold text-gray-600 hover:text-orange-700 transition-colors uppercase tracking-wider">
                View All Notifications
            </a>
        </div>
    </section>
</div>