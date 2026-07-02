@extends('layouts.app')

@section('title', 'Scanner Tiket')

@section('extra_styles')
<style>
    .scanner-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        padding: 30px;
        text-align: center;
        max-width: 600px;
        margin: 0 auto;
    }
    #reader {
        width: 100%;
        border-radius: 12px;
        overflow: hidden;
        border: 2px dashed #c7d2fe;
    }
    .result-box {
        margin-top: 20px;
        padding: 20px;
        border-radius: 12px;
        display: none;
    }
    .result-box.success { background: #dcfce7; border: 1.5px solid #86efac; color: #166534; }
    .result-box.error { background: #fee2e2; border: 1.5px solid #fca5a5; color: #991b1b; }
    .result-box.warning { background: #fef3c7; border: 1.5px solid #fcd34d; color: #92400e; }
    
    .btn-scan-again {
        background: #4f46e5; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; margin-top: 15px;
    }
</style>
@endsection

@section('content')
<div class="mb-4 text-center">
    <h1 class="fw-bold text-dark"><i class="bi bi-qr-code-scan me-2" style="color: #6366f1;"></i> Scanner Cek-in Tiket</h1>
    <p class="text-muted">Arahkan kamera ke QR Code pada E-Ticket peserta.</p>
</div>

<div class="scanner-card">
    <div id="reader"></div>

    <div id="result-container" class="result-box">
        <h4 id="result-title" class="fw-bold mb-2"></h4>
        <p id="result-message" class="mb-0"></p>
        <div id="result-data" class="mt-3 text-start p-3 rounded" style="display:none; font-size:0.95rem; background: rgba(255,255,255,0.6);"></div>
        <button class="btn-scan-again" onclick="startScanner()"><i class="bi bi-camera me-1"></i> Scan Tiket Lain</button>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let html5QrcodeScanner;

    document.addEventListener("DOMContentLoaded", () => {
        startScanner();
    });

    function onScanSuccess(decodedText, decodedResult) {
        // Hentikan scanner setelah berhasil
        html5QrcodeScanner.clear().then(() => {
            document.getElementById('reader').style.display = 'none';
            processQR(decodedText);
        }).catch(err => {
            console.error("Failed to clear scanner", err);
        });
    }

    function processQR(kodeTiket) {
        const resultBox = document.getElementById('result-container');
        const resultTitle = document.getElementById('result-title');
        const resultMsg = document.getElementById('result-message');
        const resultData = document.getElementById('result-data');

        resultBox.style.display = 'block';
        resultTitle.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...';
        resultMsg.textContent = 'Kode Tiket: ' + kodeTiket;
        resultBox.className = 'result-box warning';
        resultData.style.display = 'none';

        fetch("{{ route('panitia.scan.process') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ kode_tiket: kodeTiket })
        })
        .then(res => res.json())
        .then(data => {
            resultBox.className = 'result-box ' + data.status; // success, error, warning
            resultTitle.innerHTML = data.status === 'success' 
                ? '<i class="bi bi-check-circle-fill"></i> ' + data.message 
                : '<i class="bi bi-x-octagon-fill"></i> ' + data.message;
            
            if (data.status === 'success' && data.data) {
                resultData.style.display = 'block';
                resultData.innerHTML = `
                    <div class="mb-1"><strong>Peserta:</strong> ${data.data.pembeli}</div>
                    <div class="mb-1"><strong>Event:</strong> ${data.data.event}</div>
                    <div class="mb-1"><strong>Tipe Tiket:</strong> <span class="badge bg-primary px-2 py-1">${data.data.tipe}</span></div>
                    <div><strong>Jumlah Masuk:</strong> ${data.data.jumlah} Orang</div>
                `;
            }
        })
        .catch(error => {
            resultBox.className = 'result-box error';
            resultTitle.innerHTML = '<i class="bi bi-wifi-off"></i> Gagal Memproses';
            resultMsg.textContent = 'Pastikan perangkat terhubung ke internet.';
        });
    }

    function startScanner() {
        document.getElementById('result-container').style.display = 'none';
        document.getElementById('reader').style.display = 'block';
        
        html5QrcodeScanner = new Html5QrcodeScanner(
            "reader",
            { fps: 10, qrbox: {width: 250, height: 250} },
            /* verbose= */ false
        );
        html5QrcodeScanner.render(onScanSuccess);
    }
</script>
@endsection
