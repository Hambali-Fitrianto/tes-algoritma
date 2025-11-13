<?php
// =========================================
// Soal Algoritma – Jawaban dengan PHP Native
// =========================================
// File ini menjawab 4 soal:
// 1. Membalik string dengan fungsi rekursif
// 2. Menghitung deret & jumlah bilangan prima < n
// 3. Mencari angka sama (duplikat) di dalam list
// 4. Menghitung umur + jumlah tahun kabisat
// =========================================



// ---------------------------------------------------------------------
// 1. FUNGSI MEMBALIK STRING DENGAN FUNGSI REKURSIF
// ---------------------------------------------------------------------
// Rekursif = fungsi yang memanggil dirinya sendiri
// ---------------------------------------------------------------------

// Jawaban Soal 1
function recursiveReverse($text)
{
    if (strlen($text) <= 1) {
        return $text;
    }

    return recursiveReverse(substr($text, 1)) . $text[0];
}

// Jawaban Soal 2
function isPrime($n)
{
    if ($n < 2) {
        return false;
    }

    if ($n == 2 || $n == 3) {
        return true;
    }

    if ($n % 2 == 0) {
        return false;
    }

    $limit = (int) sqrt($n);

    for ($i = 3; $i <= $limit; $i += 2) {
        if ($n % $i == 0) {
            return false;
        }
    }

    return true;
}

function getPrimesLessThanN($n)
{
    $primes = [];

    for ($i = 2; $i < $n; $i++) {
        if (isPrime($i)) {
            $primes[] = $i;
        }
    }

    return $primes;
}

// Jawaban Soal 3
function findDuplicates(array $numbers)
{
    $counts = [];
    $duplicates = [];

    foreach ($numbers as $num) {
        $num = (int) $num;

        if (!isset($counts[$num])) {
            $counts[$num] = 0;
        }

        $counts[$num]++;
    }

    foreach ($counts as $num => $count) {
        if ($count > 1) {
            $duplicates[] = $num;
        }
    }

    sort($duplicates);
    

    return $duplicates;
}

// Jawaban Soal 4
function isLeapYear($year)
{
    if ($year % 400 == 0) {
        return true;
    }

    if ($year % 4 == 0 && $year % 100 != 0) {
        return true;
    }

    return false;
}

function calculateAgeAndLeapYears($birthDateString, $inputDateFormat = 'm-d-Y')
{
    $birthDate = DateTime::createFromFormat($inputDateFormat, trim($birthDateString));

    if (!$birthDate) {
        return null;
    }

    $today = new DateTime();
    $diff  = $birthDate->diff($today);

    $years  = $diff->y;
    $months = $diff->m;
    $days   = $diff->d;

    $startYear = (int) $birthDate->format('Y');
    $endYear   = (int) $today->format('Y');

    $leapCount = 0;

    for ($year = $startYear; $year <= $endYear; $year++) {
        if (isLeapYear($year)) {
            $leapCount++;
        }
    }

    return [
        'years'      => $years,
        'months'     => $months,
        'days'       => $days,
        'leap_count' => $leapCount,
    ];
}

// Bagian utama
$reverseResult   = '';
$primeList       = '';
$primeSum        = '';
$duplicatesList  = '';
$ageResult       = '';
$ageError        = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Soal 1
    if (isset($_POST['reverse_input'])) {
        $inputText     = trim($_POST['reverse_input']);
        $reverseResult = recursiveReverse($inputText);
    }

    // Soal 2
    if (isset($_POST['prime_input'])) {
        $n      = (int) $_POST['prime_input'];
        $primes = getPrimesLessThanN($n);
        $primeList = implode(', ', $primes);
        $primeSum  = array_sum($primes);
    }

    // Soal 3
    if (isset($_POST['list_input'])) {
        $rawList = $_POST['list_input'];
        $parts   = explode(',', $rawList);
        $numbers = [];

        foreach ($parts as $p) {
            $numbers[] = trim($p);
        }

        $duplicates     = findDuplicates($numbers);
        $duplicatesList = implode(', ', $duplicates);
    }

    // Soal 4
    if (isset($_POST['birthdate'])) {
        $birthdateInput = $_POST['birthdate'];
        $ageData        = calculateAgeAndLeapYears($birthdateInput, 'm-d-Y');

        if ($ageData === null) {
            $ageError = 'Format tanggal salah. Gunakan format mm-dd-yyyy (contoh: 08-12-1990).';
        } else {
            $ageResult = $ageData['years'] . ' tahun, ' .
                         $ageData['months'] . ' bulan, ' .
                         $ageData['days'] . ' hari, ' .
                         $ageData['leap_count'] . ' tahun kabisat';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soal Algoritma - PHP Native</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f5f7fb;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.06);
        }
        .section-title {
            font-weight: 600;
            color: #0d6efd;
        }
        .result-box {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 10px 12px;
            min-height: 40px;
            border: 1px dashed #ced4da;
        }
        .badge-soal {
            font-size: 0.75rem;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h2 class="text-center mb-4">Soal Algoritma – PHP Native</h2>
    <p class="text-center text-muted mb-5">
        Empat mini aplikasi dalam satu halaman:
        rekursif string, bilangan prima, angka duplikat, dan perhitungan umur.
    </p>

    <div class="row g-4">

        <!-- Soal 1 -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <span class="badge bg-primary badge-soal mb-2">Soal 1</span>
                    <h5 class="section-title">Pembalik String (Rekursif)</h5>
                    <p class="text-muted small mb-3">
                        Masukkan kata/kalimat, contoh: <strong>INDONESIA</strong>.
                    </p>

                    <form method="post" class="mb-3">
                        <div class="mb-3">
                            <label class="form-label">Input String</label>
                            <input type="text"
                                   name="reverse_input"
                                   class="form-control"
                                   placeholder="Contoh: INDONESIA"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            Proses Rekursif
                        </button>
                    </form>

                    <div>
                        <label class="form-label">Output:</label>
                        <div class="result-box">
                            <?php if ($reverseResult !== ''): ?>
                                <strong><?= htmlspecialchars($reverseResult) ?></strong>
                            <?php else: ?>
                                <span class="text-muted small">
                                    Belum ada hasil. Silakan isi form di atas.
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Soal 2 -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <span class="badge bg-success badge-soal mb-2">Soal 2</span>
                    <h5 class="section-title">Deret &amp; Jumlah Bilangan Prima (&lt; n)</h5>
                    <p class="text-muted small mb-3">
                        Masukkan bilangan bulat <em>n</em>.
                    </p>

                    <form method="post" class="mb-3">
                        <div class="mb-3">
                            <label class="form-label">Input n</label>
                            <input type="number"
                                   name="prime_input"
                                   class="form-control"
                                   placeholder="Contoh: 6 atau 12"
                                   min="2"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm">
                            Hitung Bilangan Prima
                        </button>
                    </form>

                    <div class="mb-2">
                        <label class="form-label">Deret Bilangan Prima:</label>
                        <div class="result-box">
                            <?php if ($primeList !== ''): ?>
                                <?= htmlspecialchars($primeList) ?>
                            <?php else: ?>
                                <span class="text-muted small">Belum ada hasil.</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Jumlah Semua Bilangan Prima:</label>
                        <div class="result-box">
                            <?php if ($primeList !== ''): ?>
                                <strong><?= htmlspecialchars($primeSum) ?></strong>
                            <?php else: ?>
                                <span class="text-muted small">Belum ada hasil.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Soal 3 -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <span class="badge bg-warning text-dark badge-soal mb-2">Soal 3</span>
                    <h5 class="section-title">Pencari Angka Sama / Ganda</h5>
                    <p class="text-muted small mb-3">
                        Masukkan deret angka dipisah koma.
                    </p>

                    <form method="post" class="mb-3">
                        <div class="mb-3">
                            <label class="form-label">Input List Angka</label>
                            <input type="text"
                                   name="list_input"
                                   class="form-control"
                                   placeholder="Contoh: 3, 7, 3, 5, 9, 3, 5, 8, 5"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-warning btn-sm">
                            Cari Angka Duplikat
                        </button>
                    </form>

                    <div>
                        <label class="form-label">Angka Duplikat:</label>
                        <div class="result-box">
                            <?php if ($duplicatesList !== ''): ?>
                                <strong><?= htmlspecialchars($duplicatesList) ?></strong>
                            <?php else: ?>
                                <span class="text-muted small">Belum ada hasil.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Soal 4 -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <span class="badge bg-danger badge-soal mb-2">Soal 4</span>
                    <h5 class="section-title">Menghitung Umur &amp; Tahun Kabisat</h5>
                    <p class="text-muted small mb-3">
                        Masukkan tanggal lahir format <strong>mm-dd-yyyy</strong>.
                    </p>

                    <form method="post" class="mb-3">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Lahir (mm-dd-yyyy)</label>
                            <input type="text"
                                   name="birthdate"
                                   class="form-control"
                                   placeholder="Contoh: 08-12-1990"
                                   required>
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm">
                            Hitung Umur
                        </button>
                    </form>

                    <?php if ($ageError !== ''): ?>
                        <div class="alert alert-danger py-2">
                            <?= htmlspecialchars($ageError) ?>
                        </div>
                    <?php endif; ?>

                    <div>
                        <label class="form-label">Hasil:</label>
                        <div class="result-box">
                            <?php if ($ageResult !== ''): ?>
                                <strong><?= htmlspecialchars($ageResult) ?></strong>
                            <?php else: ?>
                                <span class="text-muted small">Belum ada hasil.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
