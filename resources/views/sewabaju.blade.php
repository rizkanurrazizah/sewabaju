<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sewa Baju</title>
    @vite('resources/css/app.css')

    <link rel="stylesheet" href="/styles/sewabaju.css">

</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-4xl">

        <h1 class="text-2xl font-bold text-center mb-6 text-gray-800">
            Daftar Baju Tersedia
        </h1>

        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg overflow-hidden">

                <thead class="bg-blue-500 text-white">
                    <tr>
                        <th class="py-3 px-4 text-left">No</th>
                        <th class="py-3 px-4 text-left">Gambar</th>
                        <th class="py-3 px-4 text-left">Nama Baju</th>
                        <th class="py-3 px-4 text-left">Ukuran</th>
                        <th class="py-3 px-4 text-left">Harga</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">
                    @foreach ($data as $index => $item)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-3 px-4">{{ $index + 1 }}</td>

                        <!-- GAMBAR -->
                        <td class="py-3 px-4">
                            <img src="/images/{{ $item['gambar'] }}"
                                class="w-16 h-16 object-cover rounded-lg">
                        </td>

                        <td class="py-3 px-4 font-medium">{{ $item['nama'] }}</td>
                        <td class="py-3 px-4">
                            <span class="bg-gray-200 px-3 py-1 rounded-full text-sm">
                                {{ $item['ukuran'] }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-green-600 font-semibold">
                            Rp {{ number_format($item['harga']) }}
                        </td>
                    </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

    </div>

</body>

</html>