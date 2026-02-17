<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-xl font-bold text-gray-800">Dashboard</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-xl border border-gray-100 p-6">
                    <div class="text-sm text-gray-500">Services</div>
                    <div class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['services'] }}</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-6">
                    <div class="text-sm text-gray-500">Projects</div>
                    <div class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['projects'] }}</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-6">
                    <div class="text-sm text-gray-500">Total Inquiries</div>
                    <div class="mt-1 text-2xl font-bold text-gray-900">{{ $stats['inquiries'] }}</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-100 p-6">
                    <div class="text-sm text-gray-500">New Inquiries</div>
                    <div class="mt-1 text-2xl font-bold text-electric-600">{{ $stats['new_inquiries'] }}</div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-semibold text-gray-900">Recent Inquiries</h3>
                    <a href="{{ route('admin.inquiries.index') }}" class="text-sm text-electric-600 hover:text-electric-700">View all</a>
                </div>
                @if($recentInquiries->isNotEmpty())
                    <div class="divide-y divide-gray-50">
                        @foreach($recentInquiries as $inquiry)
                            <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4">
                                <div class="flex-1 min-w-0">
                                    <div class="font-medium text-gray-900 text-sm">{{ $inquiry->name }}</div>
                                    <div class="text-xs text-gray-500 truncate">{{ $inquiry->email }} &middot; {{ $inquiry->created_at->diffForHumans() }}</div>
                                </div>
                                @if($inquiry->service)<span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded whitespace-nowrap">{{ $inquiry->service->name }}</span>@endif
                                <span class="text-xs font-medium px-2 py-0.5 rounded {{ $inquiry->status === 'new' ? 'bg-electric-50 text-electric-700' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($inquiry->status) }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="px-6 py-12 text-center text-sm text-gray-500">No inquiries yet.</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
