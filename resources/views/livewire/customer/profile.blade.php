<div class="max-w-2xl mx-auto bg-white shadow rounded p-6">
    <h2 class="text-2xl font-bold mb-4">My Profile</h2>

    <div class="mb-4">
        <label class="block text-gray-700">Name:</label>
        <input type="text" class="w-full border rounded p-2" value="{{ $name }}" readonly>
    </div>

    <div class="mb-4">
        <label class="block text-gray-700">Email:</label>
        <input type="email" class="w-full border rounded p-2" value="{{ $email }}" readonly>
    </div>
</div>
