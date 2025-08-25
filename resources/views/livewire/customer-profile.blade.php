<div class="p-8">
    <!-- Header (consistent with home.blade.php) -->
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-2xl font-semibold text-gray-800 flex items-center">
            <i class="fas fa-user-circle text-indigo-600 mr-3"></i> My Profile
        </h2>
    </div>

    <!-- Enhanced Success Notification -->
    @if(session()->has('success'))
        <div class="mb-6 bg-white border border-green-100 rounded-lg shadow-sm p-4 flex items-start">
            <div class="bg-green-50 p-2 rounded-full mr-3">
                <i class="fas fa-check-circle text-green-500"></i>
            </div>
            <div>
                <p class="font-medium text-gray-800">Profile updated successfully!</p>
                <p class="text-sm text-gray-600 mt-1">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <!-- Profile Form Card -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 max-w-2xl">
        <form wire:submit.prevent="updateProfile" class="space-y-6">
            <!-- Name Field -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2 items-center">
                    <i class="fas fa-user text-indigo-500 mr-2"></i> Full Name
                </label>
                <input
                    type="text"
                    wire:model="name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Field -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2 items-center">
                    <i class="fas fa-envelope text-indigo-500 mr-2"></i> Email Address
                </label>
                <input
                    type="email"
                    wire:model="email"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                >
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button
                    type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-medium flex items-center transition-colors"
                >
                    <i class="fas fa-save mr-2"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
