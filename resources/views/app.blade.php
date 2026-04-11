<!DOCTYPE html>
<html lang="en">

<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Sewa Baju Online</title>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="bg-gray-500 fixed w-full z-20 top-0 start-0 border-b border-default">
        <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
            <a href="#" class="flex items-center space-x-3">
                <span class="self-center text-xl text-heading font-semibold whitespace-nowrap">SewaBaju</span>
            </a>

            <div class="hidden w-full md:block md:w-auto">
                <ul class="font-medium flex flex-col md:flex-row md:space-x-8">
                    <li><a href="#" class="text-fg-brand">Home</a></li>
                    <li><a href="#">Tentang</a></li>
                    <li><a href="#">Koleksi</a></li>
                    <li><a href="#">Harga</a></li>
                    <li><a href="#">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ABOUT -->
    <section class="py-24 max-w-7xl mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-16 items-center">

            <!-- IMAGE -->
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-4">
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=800&q=80" class="rounded-3xl h-72 w-full object-cover">
                    <img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=800&q=80" class="rounded-3xl h-40 w-full object-cover">
                </div>
                <div class="pt-10 space-y-4">
                    <img src="https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80" class="rounded-3xl h-48 w-full object-cover">
                    <img src="https://images.unsplash.com/photo-1520975661595-6453be3f7070?auto=format&fit=crop&w=800&q=80" class="rounded-3xl h-64 w-full object-cover">
                </div>
            </div>


            <!-- TEXT -->
            <div>
                <span class="text-pink-500 font-bold uppercase text-sm">Fashion Rental</span>
                <h2 class="text-4xl font-extrabold text-gray-800 mb-6">
                    Sewa Baju <span class="text-pink-500 italic">Stylish</span> Tanpa Ribet
                </h2>

                <p class="text-gray-600 mb-8">
                    SewaBaju hadir untuk memudahkan kamu tampil stylish tanpa harus membeli pakaian mahal.
                    Kami menyediakan berbagai pilihan outfit seperti dress, jas, kebaya, dan pakaian pesta
                    dengan kualitas terbaik dan harga terjangkau.
                </p>

                <!-- FEATURES -->
                @php
                $features = [
                ['title' => 'Koleksi Fashion Lengkap'],
                ['title' => 'Kualitas Premium'],
                ['title' => 'Harga Terjangkau'],
                ['title' => 'Pengiriman Cepat']
                ];
                @endphp

                <div class="grid grid-cols-2 gap-4">
                    @foreach($features as $feature)
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center">
                            ✔
                        </div>
                        <p class="text-sm font-semibold">{{ $feature['title'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-4 gap-8">

            <div>
                <h3 class="text-xl font-bold mb-3">SewaBaju</h3>
                <p class="text-gray-400 text-sm">
                    Platform penyewaan baju terbaik untuk berbagai acara.
                </p>
            </div>

            <div>
                <h4 class="font-semibold mb-3">Kategori</h4>
                <ul class="text-sm space-y-2 text-gray-400">
                    <li>Dress</li>
                    <li>Jas</li>
                    <li>Kebaya</li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold mb-3">Perusahaan</h4>
                <ul class="text-sm space-y-2 text-gray-400">
                    <li>Tentang Kami</li>
                    <li>Kebijakan</li>
                    <li>Kontak</li>
                </ul>
            </div>

            <div>
                <h4 class="font-semibold mb-3">Support</h4>
                <ul class="text-sm space-y-2 text-gray-400">
                    <li>FAQ</li>
                    <li>WhatsApp</li>
                </ul>
            </div>

        </div>

        <div class="text-center text-xs text-gray-500 mt-8">
            <p>&copy; 2026 SewaBaju. All rights reserved.</p>
        </div>
    </footer>

</body>

</html>