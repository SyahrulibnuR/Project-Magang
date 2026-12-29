{{--
    resources/views/admin/complaints/partials/lampiran.blade.php

    Cara pakai di admin/complaints/show.blade.php:
    @include('admin.complaints.partials.lampiran', ['pengaduan' => $complaint])

    Ganti $complaint dengan nama variabel pengaduan di halaman show kamu.
--}}

<style>
    .lamp-panel {
        background: white;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 4px 18px rgba(50,90,130,.04);
    }

    .lamp-panel h3 {
        color: #345675;
        font-size: 16px;
        margin-bottom: 18px;
    }

    .lamp-count {
        display: inline-block;
        margin-left: 6px;
        padding: 3px 10px;
        background: #e5f2ff;
        color: #3689df;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .lamp-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .lamp-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px;
        background: #f7faff;
        border-radius: 12px;
    }

    .lamp-thumb {
        width: 62px;
        height: 62px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
        display: block;
    }

    .lamp-icon {
        width: 62px;
        height: 62px;
        border-radius: 10px;
        background: #e5f2ff;
        color: #3689df;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        font-size: 20px;
        flex-shrink: 0;
    }

    .lamp-icon span {
        font-size: 10px;
        font-weight: 800;
    }

    .lamp-info {
        flex: 1;
        min-width: 0;
    }

    .lamp-name {
        font-size: 13px;
        font-weight: 600;
        color: #345675;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .lamp-meta {
        font-size: 11px;
        color: #91a6ba;
        margin-top: 4px;
    }

    .lamp-open {
        color: #3689df;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .lamp-open:hover {
        text-decoration: underline;
    }

    .lamp-empty {
        text-align: center;
        padding: 24px;
        color: #91a6ba;
        font-size: 13px;
    }

    .lamp-empty i {
        display: block;
        font-size: 26px;
        margin-bottom: 10px;
    }

    @media (max-width: 700px) {
        .lamp-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="lamp-panel">
    <h3>
        <i class="fa-solid fa-paperclip"></i>
        Lampiran Bukti
        <span class="lamp-count">{{ $pengaduan->lampiran->count() }} file</span>
    </h3>

    @if($pengaduan->lampiran->isEmpty())
        <div class="lamp-empty">
            <i class="fa-regular fa-folder-open"></i>
            Pelanggan tidak menyertakan lampiran.
        </div>
    @else
        <div class="lamp-grid">
            @foreach($pengaduan->lampiran as $file)
                @php
                    $ext = strtoupper(pathinfo($file->nama_asli, PATHINFO_EXTENSION));
                    $ikon = match(true) {
                        $file->tipe_mime === 'application/pdf' => 'fa-file-pdf',
                        str_starts_with($file->tipe_mime, 'video/') => 'fa-file-video',
                        default => 'fa-file-word',
                    };
                @endphp

                <div class="lamp-item">
                    @if($file->isImage())
                        <a href="{{ route('lampiran.show', $file) }}" target="_blank">
                            <img class="lamp-thumb"
                                 src="{{ route('lampiran.show', $file) }}"
                                 alt="{{ $file->nama_asli }}">
                        </a>
                    @else
                        <div class="lamp-icon">
                            <i class="fa-solid {{ $ikon }}"></i>
                            <span>{{ $ext }}</span>
                        </div>
                    @endif

                    <div class="lamp-info">
                        <div class="lamp-name" title="{{ $file->nama_asli }}">
                            {{ $file->nama_asli }}
                        </div>
                        <div class="lamp-meta">
                            {{ $file->ukuranFormat() }} &middot; {{ $file->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <a href="{{ route('lampiran.show', $file) }}" target="_blank" class="lamp-open">
                        Buka
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</section>