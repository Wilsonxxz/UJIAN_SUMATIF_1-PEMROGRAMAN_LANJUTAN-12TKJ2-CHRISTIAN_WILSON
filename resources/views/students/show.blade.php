{{-- filepath: d:\Laragon\laragon\www\UJIAN_SUMATIF_1-PEMROGRAMAN_LANJUTAN-XIITKJ2-CHRISTIAN_WILSON\resources\views\students\show.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $header }}</title>
    @vite('resources/css/app.css')
    <style>
        .layout {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 32px 24px;
        }
        .student-card {
            display: flex;
            align-items: center;
            background: #fff;
            border: 2px solid #2196f3;
            border-radius: 14px;
            padding: 24px 20px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.04);
        }
        .student-photo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            background: #e0e0e0;
            margin-right: 18px;
        }
        .student-info { flex: 1; }
        .student-name { font-size: 2em; font-weight: bold; margin-bottom: 4px; }
        .username { color: #888; font-size: 1.1em; margin-bottom: 10px; }
        .student-desc { color: #333; font-size: 1.15em; }
    </style>
</head>
<body>
    <div class="layout">
        <h1>{{ $header }}</h1>
        @if($student)
            <div class="student-card">
                <img src="{{ $student['foto'] }}" alt="Foto {{ $student['nama'] }}" class="student-photo">
                <div class="student-info">
                    <div class="student-name">{{ $student['nama'] }}</div>
                    <div class="username">{{ $student['username'] }}</div>
                    <div class="student-desc">{{ $student['deskripsi'] }}</div>
                    <div class="flex gap-3 mt-4">
                        <x-button>Edit Profile</x-button>
                        <x-button class="bg-red-200 text-red-800 hover:bg-red-300">Delete Account</x-button>
                    </div>
                </div>
            </div>
        @else
            <p>Data siswa tidak ditemukan.</p>
        @endif
    </div>
</body>
</html>