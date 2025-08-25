<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Ecommerce</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    @livewireStyles
</head>

<body class="bg-gray-100 text-gray-800">
    <!-- Navbar goes here -->

    <main class="min-h-screen py-6">
        {{ $slot }}
    </main>

    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.x/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @push('scripts')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/toastify-js">
            document.addEventListener('livewire:load', function () {
                // Cart update animation and notification
                Livewire.on('cartUpdated', (message) => {
                    // Cart icon ping animation
                    const cartIcon = document.querySelector('.fa-shopping-cart');
                    if (cartIcon) {
                        cartIcon.parentElement.classList.add('animate-ping');
                        setTimeout(() => cartIcon.parentElement.classList.remove('animate-ping'), 500);
                    }

                    // Show notification
                    Toastify({
                        text: message,
                        duration: 3000,
                        close: true,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#4f46e5",
                        stopOnFocus: true,
                    }).showToast();
                });

                // Error handling for cart operations
                Livewire.on('cartError', (message) => {
                    Toastify({
                        text: message,
                        duration: 3000,
                        close: true,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#ef4444",
                        stopOnFocus: true,
                    }).showToast();
                });
            });
        </script>
    @endpush
</body>

</html>
