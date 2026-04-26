@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Notifications</h1>
            <p class="mt-1 text-sm text-gray-500">Stay updated with your consultation requests and activity.</p>
        </div>
        @if(auth()->user()->unreadNotifications->count() > 0)
            <form method="POST" action="{{ route('notifications.markAllRead') }}">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors">
                    Mark all as read
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white shadow-sm rounded-xl border border-gray-100 overflow-hidden">
        <div class="divide-y divide-gray-100">
            @forelse($notifications as $notification)
                <div class="relative group {{ $notification->read_at ? 'bg-white' : 'bg-orange-50/30' }}">
                    <div class="p-5 flex items-start gap-4">
                        <div class="flex-shrink-0 mt-1">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center {{ $notification->read_at ? 'bg-gray-100 text-gray-400' : 'bg-orange-100 text-orange-600' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-bold text-gray-900 truncate">
                                    {{ $notification->data['title'] ?? 'Notification' }}
                                </p>
                                <span class="text-xs text-gray-400">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-gray-600 leading-relaxed">
                                {{ $notification->data['message'] ?? '' }}
                            </p>
                            <div class="mt-3 flex items-center gap-4">
                                <a href="{{ route('notifications.readAndRedirect', $notification) }}" class="text-xs font-semibold text-orange-600 hover:text-orange-700">
                                    View Details
                                </a>
                                @if(!$notification->read_at)
                                    <form method="POST" action="{{ route('notifications.markRead', $notification) }}">
                                        @csrf
                                        <button type="submit" class="text-xs font-semibold text-gray-500 hover:text-gray-700">
                                            Mark as read
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        @if(!$notification->read_at)
                            <div class="flex-shrink-0 self-center">
                                <div class="w-2.5 h-2.5 bg-orange-600 rounded-full ring-4 ring-orange-50"></div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-20 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 text-gray-300 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">All caught up!</h3>
                    <p class="mt-1 text-sm text-gray-500">You don't have any notifications at the moment.</p>
                </div>
            @endforelse
        </div>
    </div>
    
    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
