<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display text-xl font-bold text-gray-800">Inquiries</h2>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 bg-electric-50 border border-electric-200 text-electric-800 rounded-xl px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
                @if($inquiries->isNotEmpty())
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-left">
                                <tr>
                                    <th class="px-6 py-3 font-medium text-gray-500">Name</th>
                                    <th class="px-6 py-3 font-medium text-gray-500">Contact</th>
                                    <th class="px-6 py-3 font-medium text-gray-500">Service</th>
                                    <th class="px-6 py-3 font-medium text-gray-500">Status</th>
                                    <th class="px-6 py-3 font-medium text-gray-500">Date</th>
                                    <th class="px-6 py-3 font-medium text-gray-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($inquiries as $inquiry)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $inquiry->name }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $inquiry->email }}<br><span class="text-xs text-gray-400">{{ $inquiry->phone }}</span></td>
                                        <td class="px-6 py-4 text-gray-600">{{ $inquiry->service?->name ?? '-' }}</td>
                                        <td class="px-6 py-4"><span class="text-xs font-medium px-2 py-0.5 rounded {{ $inquiry->status === 'new' ? 'bg-electric-50 text-electric-700' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($inquiry->status) }}</span></td>
                                        <td class="px-6 py-4 text-gray-500">{{ $inquiry->created_at->format('M j, Y') }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                @if($inquiry->status === 'new')
                                                    <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="status" value="contacted"><button class="text-xs text-electric-600 hover:text-electric-700 font-medium">Mark Contacted</button></form>
                                                @endif
                                                <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-xs text-red-500 hover:text-red-700">Delete</button></form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="md:hidden divide-y divide-gray-100">
                        @foreach($inquiries as $inquiry)
                            <div class="p-4 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-gray-900">{{ $inquiry->name }}</span>
                                    <span class="text-xs font-medium px-2 py-0.5 rounded {{ $inquiry->status === 'new' ? 'bg-electric-50 text-electric-700' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($inquiry->status) }}</span>
                                </div>
                                <div class="text-xs text-gray-500">{{ $inquiry->email }} &middot; {{ $inquiry->created_at->diffForHumans() }}</div>
                                <p class="text-xs text-gray-600 line-clamp-2">{{ $inquiry->message }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="px-6 py-4 border-t border-gray-100">{{ $inquiries->links() }}</div>
                @else
                    <div class="px-6 py-16 text-center text-gray-500">No inquiries yet.</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
