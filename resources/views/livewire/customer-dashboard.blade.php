<div class="max-w-6xl mx-auto p-6 space-y-10">
    <h2 class="text-2xl font-bold">Customer Dashboard</h2>

    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="bg-green-100 text-green-800 p-3 rounded">{{ session('message') }}</div>
    @endif

    <!-- Profile Update -->
    <div class="bg-white shadow p-6 rounded">
        <h3 class="text-xl font-semibold mb-4">Update Profile</h3>
        <div class="space-y-4">
            <input type="text" wire:model="name" placeholder="Name" class="w-full border p-2 rounded" />
            <input type="email" wire:model="email" placeholder="Email" class="w-full border p-2 rounded" />
            <input type="text" wire:model="phone" placeholder="Phone (optional)" class="w-full border p-2 rounded" />
            <input type="password" wire:model="password" placeholder="New Password (optional)" class="w-full border p-2 rounded" />

            <button wire:click="updateProfile" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Save Changes</button>
        </div>
    </div>

    <!-- Order History -->
    <div class="bg-white shadow p-6 rounded">
        <h3 class="text-xl font-semibold mb-4">My Orders</h3>
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-2">#</th>
                    <th class="p-2">Total</th>
                    <th class="p-2">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-t">
                        <td class="p-2">#{{ $order->id }}</td>
                        <td class="p-2">₦{{ number_format($order->total, 2) }}</td>
                        <td class="p-2">{{ $order->created_at->format('d M, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-4 text-gray-500 text-center">No orders yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
