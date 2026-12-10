<?php

namespace App\Support;

// Simple keyword-based FAQ assistant shown on the public landing page
class AiAssistant
{
    public static function reply(string $question): string
    {
        $text = mb_strtolower($question);

        if (str_contains($text, 'aircond') || str_contains($text, 'penyaman udara') || str_contains($text, 'panas')) {
            return 'Untuk kerosakan <strong>Penyaman Udara (Aircond)</strong> di makmal atau dewan kuliah, sila klik <strong>Log Masuk</strong>, pilih kawasan <strong>Fakulti</strong>, dan tetapkan tahap keutamaan kepada <strong>Segera</strong>. Unit HVAC UiTM akan mengambil tindakan dalam tempoh <strong>&le; 24 jam</strong>.';
        }

        if (str_contains($text, 'kolej') || str_contains($text, 'lampu') || str_contains($text, 'kipas') || str_contains($text, 'bilik')) {
            return 'Bagi kerosakan di <strong>Kolej Kediaman</strong> (lampu, kipas, paip atau perabot), log masuk menggunakan <strong>No. Matrik (Student)</strong>, pilih <strong>Buat Aduan Baharu &rarr; Kolej Kediaman</strong>, nyatakan nama kolej serta nombor blok/bilik. Tempoh tindakan standard ialah <strong>1&ndash;3 hari bekerja</strong>.';
        }

        if (str_contains($text, 'login') || str_contains($text, 'log masuk') || str_contains($text, 'matrik') || str_contains($text, 'staff')) {
            return 'Klik butang <strong>Log Masuk</strong> di penjuru atas kanan, kemudian pilih peranan anda (<strong>Student</strong>, <strong>Staff</strong>, atau <strong>Admin</strong>). Gunakan ID demo seperti <code>2024881920</code> / <code>uitm123</code> (Student) atau <code>ADM001</code> / <code>admin123</code> (Admin).';
        }

        if (str_contains($text, 'pdf') || str_contains($text, 'resit') || str_contains($text, 'status') || str_contains($text, 'semak')) {
            return 'Anda boleh menyemak status terus di kotak <strong>Semakan Awam</strong> di halaman utama menggunakan No. Rujukan (contoh: <code>ADU-2026-101</code>), atau log masuk ke portal untuk melihat catatan juruteknik dan memuat turun laporan PDF.';
        }

        return 'Terima kasih atas pertanyaan anda! Sistem <strong>e-Aduan UiTM</strong> mengendalikan aduan kerosakan fasiliti di <strong>Fakulti</strong> dan <strong>Kolej Kediaman</strong>. Sila klik butang <strong>Log Masuk</strong> di bahagian atas untuk menghantar laporan atau masukkan No. Rujukan di ruangan Semakan Awam.';
    }
}
