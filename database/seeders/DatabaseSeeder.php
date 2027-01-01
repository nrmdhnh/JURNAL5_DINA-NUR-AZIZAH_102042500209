<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\MataKuliah;
use App\Models\Material;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Dosen Pengampu Default
        $dosen = User::updateOrCreate(
            ['email' => 'dosen@celoe.test'],
            [
                'name' => 'Dr. Ir. Budi Santoso, M.T.',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
                'nomor_induk' => '198501012015041001',
            ]
        );

        // 2. Akun Mahasiswa Default
        $mahasiswa1 = User::updateOrCreate(
            ['email' => 'mahasiswa@celoe.test'],
            [
                'name' => 'Ahmad Pratama',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210001',
            ]
        );

        // Mahasiswa Tambahan
        $mahasiswa2 = User::updateOrCreate(
            ['email' => 'mahasiswa2@celoe.test'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'mahasiswa',
                'nomor_induk' => '1301210002',
            ]
        );

        // 3. Mata Kuliah Dasar (Modul 3)
        $course1 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'IF301'],
            [
                'nama_mk' => 'Pengembangan Aplikasi Website',
                'deskripsi' => 'Mata kuliah yang membahas arsitektur aplikasi web modern menggunakan framework Laravel, MVC, Eloquent ORM, dan keamanan web.',
                'sks' => 4,
                'semester' => 'Ganjil 2026/2027',
                'dosen_id' => $dosen->id,
            ]
        );

        // Mata Kuliah Tambahan 1 (Semester Berbeda)
        $course2 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'SI204'],
            [
                'nama_mk' => 'Analisis dan Perancangan Sistem',
                'deskripsi' => 'Membahas pemodelan proses bisnis, analisis kebutuhan sistem, perancangan basis data, dan diagram UML/BPMN.',
                'sks' => 3,
                'semester' => 'Genap 2025/2026',
                'dosen_id' => $dosen->id,
            ]
        );

        // Mata Kuliah Tambahan 2 (Semester Berbeda)
        $course3 = MataKuliah::updateOrCreate(
            ['kode_mk' => 'SI308'],
            [
                'nama_mk' => 'Administrasi Basis Data',
                'deskripsi' => 'Membahas manajemen transaksi, optimasi query, backup & recovery, serta keamanan sistem basis data relasional.',
                'sks' => 3,
                'semester' => 'Ganjil 2025/2026',
                'dosen_id' => $dosen->id,
            ]
        );

        // 4. Daftarkan Mahasiswa ke Mata Kuliah (status approved)
        $course1->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
            $mahasiswa2->id => ['status' => 'approved'],
        ]);

        $course2->students()->syncWithoutDetaching([
            $mahasiswa1->id => ['status' => 'approved'],
            $mahasiswa2->id => ['status' => 'approved'],
        ]);

        $course3->students()->syncWithoutDetaching([
            $mahasiswa2->id => ['status' => 'approved'],
        ]);

        // 5. Tambahkan Materi Contoh
        Material::updateOrCreate(
            ['course_id' => $course1->id, 'minggu_ke' => 1, 'urutan' => 1],
            [
                'judul' => 'Pengenalan Arsitektur MVC & Routing di Laravel 12',
                'konten' => 'Mempelajari alur HTTP Request, Route Middleware, Controller, dan pembuatan View menggunakan Blade Template.',
            ]
        );

        // 6. Tambahkan 2 Tugas Contoh
        $assignment1 = Assignment::updateOrCreate(
            ['course_id' => $course1->id, 'judul' => 'Tugas 1: Implementasi Routing, Middleware & Blade'],
            [
                'deskripsi' => 'Buat fitur autentikasi berbasis peran (dosen & mahasiswa) dan halaman katalog mata kuliah dengan filter.',
                'deadline' => now()->addDays(7),
            ]
        );

        $assignment2 = Assignment::updateOrCreate(
            ['course_id' => $course2->id, 'judul' => 'Tugas 1: Pemodelan Proses Bisnis & ERD'],
            [
                'deskripsi' => 'Susun dokumen analisis kebutuhan, diagram BPMN, dan skema relasi tabel basis data.',
                'deadline' => now()->addDays(10),
            ]
        );

        // 7. Tambahkan Contoh Data Submission (termasuk nilai & catatan_dosen)
        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Middleware auth dan role membatasi akses route sesuai peran pengguna, sementara Eloquent ORM digunakan untuk mengelola relasi mata kuliah, tugas, dan pengumpulan.',
                'submitted_at' => now()->subDay(),
                'nilai' => 88,
                'catatan_dosen' => 'Struktur kode rapi dan middleware sudah berjalan dengan baik.',
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment1->id, 'user_id' => $mahasiswa2->id],
            [
                'jawaban' => 'Implementasi pengelompokan middleware pada routes/web.php serta fitur filter semester dan sorting pada katalog mata kuliah sudah dijalankan.',
                'submitted_at' => now()->subHours(5),
                'nilai' => null,
                'catatan_dosen' => null,
            ]
        );

        Submission::updateOrCreate(
            ['assignment_id' => $assignment2->id, 'user_id' => $mahasiswa1->id],
            [
                'jawaban' => 'Diagram BPMN menggambarkan alur proses akademik dan ERD menghubungkan entitas pengguna, mata kuliah, tugas, serta pengumpulan.',
                'submitted_at' => now()->subHours(12),
                'nilai' => 92,
                'catatan_dosen' => 'Analisis alur proses jelas dan lengkap.',
            ]
        );
    }
}