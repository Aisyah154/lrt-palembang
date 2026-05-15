<!DOCTYPE html>
<html>
<head>
    <title>Register - LRT Palembang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow p-4 border-0">
                <h3>Daftar Akun Baru</h3>
                <hr>
                <form action="/register" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" autocomplete="new-password" required>
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" id="roleSelect" class="form-select" onchange="toggleStasiun()" required>
                            <option value="kasir">Kasir</option>
                            <option value="owner">Owner / Pemilik</option>
                        </select>
                    </div>
                    <div class="mb-3" id="stasiunDiv">
                        <label>Pilih Lokasi Stasiun Bertugas</label>
                        <select name="stasiun_tugas" class="form-select">
                            @foreach(['DJKA', 'JAKABARING', 'POLRESTA', 'AMPERA', 'CINDE', 'DISHUB', 'BUMI SRIWIJAYA', 'DEMANG', 'GARUDA DEMPO', 'RSUD', 'PUNTI KAYU', 'ASRAMA HAJI', 'BANDARA SMB II'] as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-success w-100">Daftar Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    function toggleStasiun() {
        var role = document.getElementById('roleSelect').value;
        document.getElementById('stasiunDiv').style.display = (role == 'owner') ? 'none' : 'block';
    }
</script>
</body>
</html>
