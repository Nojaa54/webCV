<?php
$nama = "Muhammad Najwan Athoriq";
$jabatan = "Full Stack Developer";
$foto = "foto.jpg";
$kontak = [
    "Email" => "najwangt54@gmail.com",
    "Telepon" => "0838-4482-8589",
    "Lokasi" => "Bandung, Indonesia"
];

$pengalaman = [
    [
        "posisi" => "Senior Developer",
        "perusahaan" => "PT. Teknologi Maju",
        "tahun" => "2022 - Sekarang",
        "deskripsi" => "Mengembangkan aplikasi berbasis web menggunakan PHP dan Laravel."
    ],
    [
        "posisi" => "Junior Web Designer",
        "perusahaan" => "Creative Studio",
        "tahun" => "2020 - 2022",
        "deskripsi" => "Mendesain antarmuka pengguna (UI) yang responsif dan modern."
    ]
];

$keahlian = ["PHP", "JavaScript", "HTML/CSS", "MySQL", "Laravel", "React"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - <?php echo $nama; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo $nama; ?></h1>
            <p class="subtitle"><?php echo $jabatan; ?></p>
            <div class="contact-info">
                <?php foreach ($kontak as $key => $val): ?>
                    <span><strong><?php echo $key; ?>:</strong> <?php echo $val; ?></span>
                <?php endforeach; ?>
            </div>
        </header>

        <section>
            <h2>Pengalaman Kerja</h2>
            <?php foreach ($pengalaman as $job): ?>
                <div class="item">
                    <h3><?php echo $job['posisi']; ?> | <?php echo $job['perusahaan']; ?></h3>
                    <p class="date"><?php echo $job['tahun']; ?></p>
                    <p><?php echo $job['deskripsi']; ?></p>
                </div>
            <?php endforeach; ?>
        </section>

        <section>
            <h2>Keahlian</h2>
            <div class="skills">
                <?php foreach ($keahlian as $skill): ?>
                    <span class="skill-badge"><?php echo $skill; ?></span>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</body>
</html>