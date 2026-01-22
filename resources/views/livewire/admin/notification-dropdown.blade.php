<div x-data="{ open: false }" @click.away="open = false" class="relative">
    <button @click="open = !open"
        class="relative p-2 text-gray-400 hover:text-gray-600 transition-colors rounded-full hover:bg-gray-100">
        <span class="material-symbols-outlined">notifications</span>
        @if ($unreadCount > 0)
            <span class="absolute top-2 right-2 block h-2.5 w-2.5 rounded-full bg-primary ring-2 ring-white"></span>
            <span
                class="absolute top-2 right-2 block h-2.5 w-2.5 rounded-full bg-primary animate-ping opacity-75"></span>
            <span
                class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold rounded-full h-5 w-5 flex items-center justify-center">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </button>

    <!-- Dropdown Panel -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute right-0 mt-2 w-96 bg-white rounded-2xl shadow-xl border border-gray-200 z-50 max-h-[calc(100vh-200px)] overflow-hidden flex flex-col"
        style="display: none;">

        <!-- Header -->
        <div class="p-4 border-b border-gray-100 flex items-center justify-between bg-gray-50">
            <div>
                <h3 class="text-sm font-black text-dark-black uppercase tracking-tight">Notifications</h3>
                <p class="text-xs text-gray-500">{{ $unreadCount }} unread</p>
            </div>
            @if ($unreadCount > 0)
                <button wire:click="markAllAsRead"
                    class="text-xs font-bold text-primary hover:text-primary/80 transition-colors">
                    Mark all as read
                </button>
            @endif
        </div>

        <!-- Notifications List -->
        <div class="overflow-y-auto flex-1">
            @forelse($notifications as $notification)
                <div wire:key="notification-{{ $notification->id }}"
                    class="p-4 border-b border-gray-50 hover:bg-gray-50 transition-colors {{ $notification->isUnread() ? 'bg-primary/5' : '' }}">
                    <div class="flex gap-3">
                        <div class="shrink-0">
                            @if ($notification->type === 'booking')
                                <div
                                    class="size-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                                    <span class="material-symbols-outlined text-lg">airplane_ticket</span>
                                </div>
                            @elseif($notification->type === 'review')
                                <div
                                    class="size-10 rounded-full bg-yellow-100 flex items-center justify-center text-yellow-600">
                                    <span class="material-symbols-outlined text-lg">rate_review</span>
                                </div>
                            @else
                                <div
                                    class="size-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                                    <span class="material-symbols-outlined text-lg">payments</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <h4 class="font-bold text-sm text-dark-black">{{ $notification->title }}</h4>
                                @if ($notification->isUnread())
                                    <span class="size-2 rounded-full bg-primary shrink-0 mt-1.5"></span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-600 mt-1 line-clamp-2">{{ $notification->message }}</p>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-[10px] text-gray-400 font-medium">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>
                                @if ($notification->isUnread())
                                    <button wire:click="markAsRead({{ $notification->id }})"
                                        class="text-[10px] font-bold text-primary hover:text-primary/80 transition-colors">
                                        Mark as read
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center">
                    <div class="size-16 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-3">
                        <span class="material-symbols-outlined text-3xl text-gray-400">notifications_off</span>
                    </div>
                    <p class="text-sm font-bold text-gray-900">No notifications</p>
                    <p class="text-xs text-gray-500 mt-1">You're all caught up!</p>
                </div>
            @endforelse
        </div>

        <!-- Footer -->
        @if ($notifications->isNotEmpty())
            <div class="p-3 border-t border-gray-100 bg-gray-50">
                <a href="#"
                    class="block text-center text-xs font-bold text-primary hover:text-primary/80 transition-colors">
                    View all notifications
                </a>
            </div>
        @endif
    </div>
</div>
