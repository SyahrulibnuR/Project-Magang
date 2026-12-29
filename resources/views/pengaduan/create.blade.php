<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan - Suara Merdeka</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f0f7ff;
            color: #1e293b;
            min-height: 100vh;
        }

        .navbar {
            background: white;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 12px rgba(0,0,0,.05);
        }

        .brand {
            font-size: 20px;
            font-weight: 800;
            color: #1684d6;
        }

        .back {
            text-decoration: none;
            color: #1684d6;
            font-weight: 600;
        }

        .container {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #123b60;
        }

        .heading p {
            color: #64748b;
            line-height: 1.6;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(30,100,160,.08);
        }

        .info {
            background: #e8f5ff;
            border-left: 4px solid #2496e3;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            color: #285b80;
            font-size: 13px;
            line-height: 1.7;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: 700;
            color: #334155;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #dbe5ef;
            border-radius: 9px;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #2496e3;
            box-shadow: 0 0 0 3px rgba(36,150,227,.12);
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .readonly {
            background: #f1f5f9;
            color: #64748b;
        }

        /* ===== Lampiran bukti ===== */
        .optional {
            font-weight: 500;
            color: #94a3b8;
        }

        .dropzone {
            border: 2px dashed #b9d4ec;
            border-radius: 12px;
            background: #f8fbff;
            padding: 26px 20px;
            text-align: center;
            transition: border-color .15s, background .15s;
        }

        .dropzone.drag {
            border-color: #1684d6;
            background: #e8f5ff;
        }

        .dropzone p {
            font-size: 14px;
            color: #64748b;
        }

        .dropzone .hint {
            margin-top: 12px;
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.6;
        }

        .btn-pilih {
            margin-top: 10px;
            background: #1684d6;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-pilih:hover {
            background: #096bb5;
        }

        .upload-error {
            display: none;
            margin-top: 10px;
            font-size: 13px;
            color: #b91c1c;
        }

        .file-list {
            list-style: none;
            margin-top: 14px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .file-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border: 1px solid #dbe5ef;
            border-radius: 10px;
            background: white;
        }

        .file-thumb {
            width: 46px;
            height: 46px;
            border-radius: 8px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .file-ext {
            width: 46px;
            height: 46px;
            border-radius: 8px;
            background: #e8f5ff;
            color: #1684d6;
            font-size: 11px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .file-info {
            flex: 1;
            min-width: 0;
        }

        .file-name {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .file-size {
            font-size: 12px;
            color: #94a3b8;
        }

        .file-remove {
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 16px;
            cursor: pointer;
            padding: 4px 6px;
        }

        .file-remove:hover {
            color: #dc2626;
        }

        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            padding: 13px 22px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-back {
            background: #e2e8f0;
            color: #475569;
        }

        .btn-submit {
            background: #1684d6;
            color: white;
        }

        .btn-submit:hover {
            background: #096bb5;
        }

        @media(max-width: 600px) {
            .card {
                padding: 22px;
            }

            .heading h1 {
                font-size: 23px;
            }

            .file-list {
                grid-template-columns: 1fr;
            }

            .buttons {
                flex-direction: column;
            }

            .btn {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">SUARA MERDEKA</div>
        <a href="{{ route('dashboard') }}" class="back">← Kembali ke Dashboard</a>
    </nav>

    <main class="container">

        <div class="heading">
            <h1>Buat Pengaduan</h1>
            <p>Sampaikan keluhan atau kendala layanan Suara Merdeka melalui formulir berikut.</p>
        </div>

        <div class="card">

            <div class="info">
                <strong>Informasi:</strong><br>
                Pastikan informasi yang kamu sampaikan jelas dan lengkap agar tim Admin dapat membantu menyelesaikan pengaduan.
            </div>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="errors">
                    <strong>Mohon periksa kembali:</strong>
                    <ul style="margin-left: 20px; margin-top: 8px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Nama Pengguna</label>
                    <input type="text"
                           value="{{ auth()->user()->name }}"
                           class="readonly"
                           readonly>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email"
                           value="{{ auth()->user()->email }}"
                           class="readonly"
                           readonly>
                </div>

                <div class="form-group">
                    <label for="title">Judul Pengaduan</label>
                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title') }}"
                           placeholder="Contoh: Kendala pembayaran E-Paper"
                           required>
                </div>

                <div class="form-group">
                    <label for="category">Kategori Pengaduan</label>
                    <select name="category" id="category" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach(['Berlangganan E-Paper', 'Pembayaran', 'Akses Akun', 'Layanan', 'Lainnya'] as $category)
                            <option value="{{ $category }}"
                                {{ old('category') == $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Isi Pengaduan</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Jelaskan masalah atau keluhan kamu secara lengkap..."
                        required>{{ old('description') }}</textarea>
                </div>

                <!-- LAMPIRAN BUKTI -->
                <div class="form-group">
                    <label>Lampiran Bukti <span class="optional">(opsional)</span></label>

                    <div class="dropzone" id="dropzone">
                        <p>Tarik file ke sini, atau</p>
                        <button type="button" class="btn-pilih" id="btnPilih">Pilih File</button>
                        <p class="hint">
                            Maksimal 5 file. Foto (JPG/PNG) maks. 5 MB,
                            dokumen (PDF/DOCX) maks. 10 MB, video (MP4) maks. 50 MB.
                        </p>
                        <input type="file"
                               id="lampiranInput"
                               name="lampiran[]"
                               multiple
                               accept=".jpg,.jpeg,.png,.pdf,.docx,.mp4"
                               style="display:none">
                    </div>

                    <p class="upload-error" id="uploadError"></p>
                    <ul class="file-list" id="fileList"></ul>
                </div>

                <div class="buttons">
                    <a href="{{ route('dashboard') }}" class="btn btn-back">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-submit">
                        Kirim Pengaduan
                    </button>
                </div>

            </form>

        </div>
    </main>

    <script>
        (function () {
            const BATAS_MB = { jpg: 5, jpeg: 5, png: 5, pdf: 10, docx: 10, mp4: 50 };
            const MAKS_FILE = 5;

            const dropzone = document.getElementById('dropzone');
            const input    = document.getElementById('lampiranInput');
            const btnPilih = document.getElementById('btnPilih');
            const listEl   = document.getElementById('fileList');
            const errorEl  = document.getElementById('uploadError');

            let files = [];

            function ukuran(b) {
                return b >= 1048576
                    ? (b / 1048576).toFixed(1) + ' MB'
                    : Math.max(1, Math.round(b / 1024)) + ' KB';
            }

            function tampilError(pesan) {
                errorEl.textContent = pesan;
                errorEl.style.display = pesan ? 'block' : 'none';
            }

            // Samakan isi input file dengan daftar yang tampil di layar
            function sinkron() {
                const dt = new DataTransfer();
                files.forEach(function (f) { dt.items.add(f); });
                input.files = dt.files;
            }

            function gambar(file) {
                return /^image\//.test(file.type);
            }

            function render() {
                listEl.innerHTML = '';

                files.forEach(function (file, i) {
                    const ext = file.name.split('.').pop().toLowerCase();
                    const li = document.createElement('li');
                    li.className = 'file-item';

                    let thumb;
                    if (gambar(file)) {
                        thumb = document.createElement('img');
                        thumb.className = 'file-thumb';
                        thumb.alt = '';
                        thumb.src = URL.createObjectURL(file);
                    } else {
                        thumb = document.createElement('div');
                        thumb.className = 'file-ext';
                        thumb.textContent = ext.toUpperCase();
                    }

                    const info = document.createElement('div');
                    info.className = 'file-info';

                    const nama = document.createElement('div');
                    nama.className = 'file-name';
                    nama.textContent = file.name;

                    const size = document.createElement('div');
                    size.className = 'file-size';
                    size.textContent = ukuran(file.size);

                    info.appendChild(nama);
                    info.appendChild(size);

                    const hapus = document.createElement('button');
                    hapus.type = 'button';
                    hapus.className = 'file-remove';
                    hapus.setAttribute('aria-label', 'Hapus file');
                    hapus.textContent = '✕';
                    hapus.addEventListener('click', function () {
                        files.splice(i, 1);
                        tampilError('');
                        sinkron();
                        render();
                    });

                    li.appendChild(thumb);
                    li.appendChild(info);
                    li.appendChild(hapus);
                    listEl.appendChild(li);
                });
            }

            function tambah(fileList) {
                tampilError('');

                Array.from(fileList).forEach(function (file) {
                    const ext = file.name.split('.').pop().toLowerCase();

                    if (!(ext in BATAS_MB)) {
                        tampilError(file.name + ': format tidak didukung.');
                        return;
                    }
                    if (file.size > BATAS_MB[ext] * 1048576) {
                        tampilError(file.name + ': melebihi batas ' + BATAS_MB[ext] + ' MB.');
                        return;
                    }
                    if (files.length >= MAKS_FILE) {
                        tampilError('Maksimal ' + MAKS_FILE + ' file.');
                        return;
                    }

                    files.push(file);
                });

                sinkron();
                render();
            }

            btnPilih.addEventListener('click', function () { input.click(); });

            input.addEventListener('change', function () {
                // Simpan pilihan baru ke daftar, lalu sinkronkan ulang
                const dipilih = Array.from(input.files);
                const lama = files.slice();
                files = lama;
                tambah(dipilih);
            });

            ['dragenter', 'dragover'].forEach(function (ev) {
                dropzone.addEventListener(ev, function (e) {
                    e.preventDefault();
                    dropzone.classList.add('drag');
                });
            });

            ['dragleave', 'drop'].forEach(function (ev) {
                dropzone.addEventListener(ev, function (e) {
                    e.preventDefault();
                    dropzone.classList.remove('drag');
                });
            });

            dropzone.addEventListener('drop', function (e) {
                tambah(e.dataTransfer.files);
            });
        })();
    </script>

</body>
</html>
