{{--
    resources/views/partials/peta-kantor.blade.php

    Cara pakai, di halaman mana pun (dashboard, informasi, dll):
    @include('partials.peta-kantor')

    Peta memakai Leaflet + OpenStreetMap: gratis, tanpa API key.
--}}

@php
    // ====== UBAH DATA DI BAWAH INI ======
    $petaNama   = 'Redaksi Harian Suara Merdeka';
    $petaAlamat = 'Jl. Kawi No. 20, Semarang, Jawa Tengah 50249';
    $petaLat    = -7.0088633;
    $petaLng    = 110.4224444;
    $petaJam    = 'Senin - Jumat, 08.00 - 16.00 WIB';
    // =====================================
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">

<style>
    .peta-card {
        background: white;
        border: 1px solid #e6e8ed;
        border-radius: 15px;
        padding: 27px;
        box-shadow: 0 3px 12px rgba(0,0,0,.035);
    }

    .peta-card h3 {
        font-size: 18px;
        font-weight: 800;
        color: #172033;
        margin-bottom: 6px;
    }

    .peta-card .peta-alamat {
        font-size: 13px;
        color: #64748b;
        line-height: 1.7;
        margin-bottom: 4px;
    }

    .peta-card .peta-jam {
        font-size: 12px;
        color: #94a3b8;
        margin-bottom: 16px;
    }

    #petaKantor {
        width: 100%;
        height: 340px;
        border-radius: 14px;
        z-index: 0;
    }

    .peta-aksi {
        margin-top: 16px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .peta-btn {
        display: inline-block;
        padding: 11px 18px;
        border-radius: 9px;
        background: var(--sm-blue);
        color: white;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .peta-btn:hover {
        background: #12429d;
    }

    .peta-btn.alt {
        background: #e2eeff;
        color: var(--sm-blue);
    }

    @media (max-width: 600px) {
        #petaKantor {
            height: 260px;
        }
    }
</style>

<section class="peta-card">
    <h3>{{ $petaNama }}</h3>
    <p class="peta-alamat">{{ $petaAlamat }}</p>
    <p class="peta-jam">{{ $petaJam }}</p>

    <div id="petaKantor"></div>

    <div class="peta-aksi">
        <a class="peta-btn"
           href="https://www.google.com/maps/search/?api=1&query={{ $petaLat }},{{ $petaLng }}"
           target="_blank" rel="noopener">
            Buka di Google Maps
        </a>
        <a class="peta-btn alt"
           href="https://www.google.com/maps/dir/?api=1&destination={{ $petaLat }},{{ $petaLng }}"
           target="_blank" rel="noopener">
            Petunjuk Arah
        </a>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
    (function () {
        var lat = {{ $petaLat }};
        var lng = {{ $petaLng }};

        var peta = L.map('petaKantor', { scrollWheelZoom: false }).setView([lat, lng], 16);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(peta);

        L.marker([lat, lng])
            .addTo(peta)
            .bindPopup(@json($petaNama) + '<br>' + @json($petaAlamat))
            .openPopup();

        // Zoom dengan scroll hanya aktif setelah peta diklik,
        // supaya halaman tetap nyaman di-scroll
        peta.on('click', function () { peta.scrollWheelZoom.enable(); });
        peta.on('mouseout', function () { peta.scrollWheelZoom.disable(); });
    })();
</script>