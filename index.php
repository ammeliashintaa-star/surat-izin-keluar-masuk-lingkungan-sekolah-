<?php
$nama     = $_POST['nama'];
$kelas    = $_POST['kelas'];
$tanggal  = $_POST['tanggal'];
$alasan   = $_POST['alasan'];

date_default_timezone_set("Asia/Jakarta");
$jam = date("H:i") . " WIB";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Izin</title>

    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="kertas-elektronik">

    <button class="btn-print" onclick="window.print()">
        🖨 Cetak Surat
    </button>

    <!-- KOP SURAT -->
    <div class="kop-surat">

        <img src="../logo_smk.png" class="logo-sekolah">

        <div class="kop-teks">
            <h2>SMK PUSDIKHUBAD CIMAHI</h2>

            <p>
                Bidang Kesiswaan (Hubadci) - Surat Izin Keluar / Masuk Lingkungan Sekolah
            </p>
        </div>

    </div>

    <!-- JUDUL -->
    <h3>SURAT IZIN KESISWAAN</h3>

    <!-- ISI -->
    <div class="isi-surat">

        <p style="margin-bottom:20px;">
            Diberikan izin keluar/masuk sekolah kepada siswa/i dengan identitas di bawah ini:
        </p>

        <table>

            <tr>
                <td>Nama Siswa</td>
                <td>: <strong><?php echo $nama; ?></strong></td>
            </tr>

            <tr>
                <td>Kelas</td>
                <td>: <strong><?php echo $kelas; ?></strong></td>
            </tr>

            <tr>
                <td>Tanggal</td>
                <td>: <strong><?php echo $tanggal; ?></strong></td>
            </tr>

            <tr>
                <td>Jam</td>
                <td>: <strong><?php echo $jam; ?></strong></td>
            </tr>

            <tr>
                <td>Alasan Izin</td>
                <td>: <strong><?php echo nl2br($alasan); ?></strong></td>
            </tr>

            <tr>
                <td>Guru Piket Bertugas</td>
                <td>: <strong>Pak Pandu</strong></td>
            </tr>

        </table>

        <p class="catatan">
            *Surat ini merupakan bukti sah perizinan elektronik dan tidak dapat diedit.
        </p>

    </div>

    <!-- TTD -->
    <div class="ttd-section">

        <div class="ttd-box">

            <p>
                Cimahi, <?php echo $tanggal; ?><br>
                Guru Piket,
            </p>

            <div class="ttd-space"></div>

            <p class="nama-ttd