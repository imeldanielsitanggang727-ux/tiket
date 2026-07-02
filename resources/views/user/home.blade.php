
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Halaman Tiket Peserta</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 p-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-gray-800">Area Pembelian Tiket Peserta</h1>

        <h2 class="text-xl font-bold mb-4 text-gray-700">Event Berlangsung</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
            @foreach($events as $event)
            <div class="bg-white rounded-lg shadow-md overflow-hidden flex">
                <img src="{{ asset('storage/' . $event->poster) }}" class="w-1/3 object-cover" alt="Poster">
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-bold">{{ $event->title }}</h3>
                        <p class="text-gray-600 text-sm mt-1">{{ $event->description }}</p>
                        <p class="text-sm font-semibold text-blue-600 mt-2">Sisa Kuota: {{ $event->quota }} | Rp {{ number_format($event->price) }}</p>
                    </div>
                    
                    <form action="{{ route('ticket.book', $event->id) }}" method="POST" class="mt-4 pt-2 border-t">
                        @csrf
                        <div class="mb-2">
                            <label class="text-xs font-bold text-gray-500">Jumlah Tiket:</label>
                            <input type="number" name="quantity" value="1" min="1" class="border text-center w-16 p-1 rounded mx-2">
                        </div>
                        <div class="mb-3 space-x-2">
                            <span class="text-xs font-bold text-gray-500 block mb-1">Opsi Tambahan (Addons):</span>
                            <label class="inline-flex items-center text-xs"><input type="checkbox" name="addons[]" value="Kaos" class="mr-1"> +Kaos (+50k)</label>
                            <label class="inline-flex items-center text-xs"><input type="checkbox" name="addons[]" value="Lanyard" class="mr-1"> +Lanyard (+15k)</label>
                        </div>
                        <button type="submit" class="w-full bg-indigo-600 text-white py-1.5 rounded text-sm font-medium hover:bg-indigo-700">Beli Tiket</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold mb-4 text-gray-700">Tiket Saya</h2>
            <div class="space-y-4">
                @forelse($myTickets as $ticket)
                <div class="border p-4 rounded-lg flex justify-between items-center bg-gray-50">
                    <div>
                        <h4 class="font-bold text-lg text-indigo-900">{{ $ticket->event->title }}</h4>
                        <p class="text-sm text-gray-500">Jumlah: {{ $ticket->quantity }} Tiket | Total Bayar: <strong>Rp {{ number_format($ticket->total_price) }}</strong></p>
                        <p class="text-xs mt-1 text-gray-400">Status: <span class="font-bold text-gray-700">{{ $ticket->status }}</span></p>
                    </div>
                    <div>
                        @if($ticket->status === 'Lunas')
                            <a href="{{ route('ticket.download', $ticket->id) }}" class="bg-green-600 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-green-700 transition">Download E-Ticket (PDF)</a>
                        @else
                            <span class="text-sm bg-yellow-100 text-yellow-800 font-medium px-3 py-1.5 rounded">Menunggu Pembayaran</span>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center">Kamu belum membeli tiket apapun.</p>
                @endforelse
            </div>
        </div>

    </div>
</body>
</html>