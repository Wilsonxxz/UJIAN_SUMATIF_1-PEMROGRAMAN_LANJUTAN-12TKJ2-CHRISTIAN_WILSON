
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $header }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .layout {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 32px 24px;
        }
        h1 { text-align: center; margin-bottom: 32px; font-size: 2.5em; font-weight: bold;}
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px 20px;
        }
        .student-card {
            display: flex;
            align-items: center;
            background: #fff;
            border: 2px solid #e0e0e0;
            border-radius: 14px;
            padding: 22px 18px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.04);
            transition: border 0.2s;
        }
        .student-card.selected {
            border: 2px solid #2196f3;
        }
        .student-photo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            background: #e0e0e0;
            margin-right: 16px;
        }
        .student-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }
        .student-name {
            font-size: 1.7em;
            font-weight: bold;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .username {
            color: #888;
            font-size: 1em;
            margin-bottom: 2px;
        }
        .student-desc {
            color: #333;
            font-size: 1.08em;
            margin-bottom: 8px;
        }
        .flex.gap-3 {
            display: flex;
            gap: 12px;
            margin-top: 6px;
        }
        .btn-detail {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 7px 16px;
            border-radius: 7px;
            font-weight: 600;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.2s;
        }
        .btn-detail:hover {
            background: #1d4ed8;
        }
        .btn-delete {
            background: #ef4444;
            color: #fff;
            border: none;
            padding: 7px 16px;
            border-radius: 7px;
            font-weight: 600;
            cursor: pointer;
            font-size: 1em;
            transition: background 0.2s;
        }
        .btn-delete:hover {
            background: #dc2626;
        }
        @media (max-width: 700px) {
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="layout">
        <h1>{{ $header }}</h1>
        <div class="grid">
            @foreach($students as $student)
                <div class="student-card{{ $loop->last ? ' selected' : '' }}">
                    <img src="{{ $student['foto'] }}" alt="Foto {{ $student['nama'] }}" class="student-photo">
                    <div class="student-info">
                        <div class="student-name">
                         {{ $student['nama'] }}⚡
                        </div>
                        <div class="username">{{ $student['username'] }}</div>
                        <div class="student-desc">{{ $student['deskripsi'] }}</div>
                        <div class="flex gap-3">
                            <button class="btn-detail">Detail</button>
                            <button class="btn-delete">Delete Account</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>