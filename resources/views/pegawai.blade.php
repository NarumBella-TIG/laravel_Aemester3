<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profil Pegawai</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 2.5rem;
            color: #2c3e50;
        }
        .card {
            max-width: 600px;
            margin: auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
            padding: 2.5rem 3rem;
            transition: box-shadow 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 24px 48px rgba(0,0,0,0.18);
        }
        h1 {
            font-family: 'Montserrat', sans-serif;
            color: #1e40af;
            margin-bottom: 1.5rem;
            font-weight: 700;
            text-align: center;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.8rem;
        }
        h1 i {
            color: #2563eb;
            font-size: 2.8rem;
        }
        .info {
            margin-bottom: 1.25rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            color: #344054;
        }
        .info i {
            color: #2563eb;
            margin-right: 12px;
            min-width: 22px;
            font-size: 1.3rem;
            text-align: center;
        }
        .info strong {
            display: inline-block;
            width: 150px;
            font-weight: 600;
            color: #2563eb;
        }
        ul.skills {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }
        ul.skills li {
            background: #2563eb;
            color: white;
            padding: 0.4rem 1.1rem;
            border-radius: 24px;
            font-size: 0.95rem;
            font-weight: 500;
            box-shadow: 0 4px 6px rgba(37, 99, 235, 0.3);
            transition: background-color 0.3s ease;
        }
        ul.skills li:hover {
            background: #1e40af;
            cursor: default;
        }
        .message {
            margin-top: 2rem;
            padding: 1.3rem 1rem;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1.2rem;
            text-align: center;
            letter-spacing: 0.9px;
            user-select: none;
            border: 2px solid;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.8rem;
        }
        .message i {
            font-size: 1.5rem;
        }
        .newbie {
            background: #fef3c7;
            color: #b45309;
            border-color: #d97706;
        }
        .senior {
            background: #d1fae5;
            color: #166534;
            border-color: #059669;
        }
    </style>
</head>
<body>

    <div class="card">
        <h1><i class="fas fa-user-tie"></i> Profil Pegawai</h1>

        <div class="info"><i class="fas fa-id-badge"></i> <strong>Nama:</strong> {{ $employee_name }}</div>
        <div class="info"><i class="fas fa-birthday-cake"></i> <strong>Usia:</strong> {{ $age }} tahun</div>
        <div class="info"><i class="fas fa-briefcase"></i> <strong>Jabatan:</strong> {{ $position }}</div>
        <div class="info" style="align-items: flex-start;">
            <i class="fas fa-lightbulb"></i>
            <strong>Skills:</strong>
            <ul class="skills" style="margin-left: 12px;">
                @foreach ($skills as $skill)
                    <li>{{ $skill }}</li>
                @endforeach
            </ul>
        </div>
        <div class="info"><i class="fas fa-calendar-alt"></i> <strong>Tanggal Bergabung:</strong> {{ \Carbon\Carbon::parse($join_date)->format('d M Y H:i') }}</div>
        <div class="info"><i class="fas fa-clock"></i> <strong>Durasi Kerja:</strong> {{ $working_duration }} hari</div>
        <div class="info"><i class="fas fa-money-bill-wave"></i> <strong>Gaji:</strong> {{ $salary }}</div>
        <div class="info"><i class="fas fa-bullseye"></i> <strong>Career Goal:</strong> {{ $career_goal }}</div>

        @if ($working_duration < 730)
            <div class="message newbie">
                <i class="fas fa-info-circle"></i> Masih pegawai baru, tingkatkan pengalaman kerja!
            </div>
        @else
            <div class="message senior">
                <i class="fas fa-star"></i> Sudah senior, jadilah teladan bagi rekan kerja!
            </div>
        @endif
    </div>

</body>
</html>
