<?php

namespace Database\Seeders;

use App\Enums\AnnouncementStatus;
use App\Enums\AspirationStatus;
use App\Enums\EventStatus;
use App\Enums\MemberStatus;
use App\Enums\OrkemasType;
use App\Enums\RegistrationStatus;
use App\Enums\Role;
use App\Models\Announcement;
use App\Models\Aspiration;
use App\Models\Category;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Orkemas;
use App\Models\OrkemasMember;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Awal (Admin & Mahasiswa)
        $admin = User::firstOrCreate(
            ['email' => 'admin@fasthub.test'],
            [
                'nim' => null,
                'full_name' => 'Admin FASTHub',
                'password_hash' => 'password123',
                'study_program' => null,
                'role' => Role::ADMIN,
                'is_active' => true,
            ]
        );

        $budi = User::firstOrCreate(
            ['email' => 'budi.santoso@fasthub.test'],
            [
                'nim' => '2401010001',
                'full_name' => 'Budi Santoso',
                'password_hash' => 'password123',
                'study_program' => 'Informatika',
                'role' => Role::USER,
                'is_active' => true,
            ]
        );

        $siti = User::firstOrCreate(
            ['email' => 'siti.rahma@fasthub.test'],
            [
                'nim' => '2401010002',
                'full_name' => 'Siti Rahma',
                'password_hash' => 'password123',
                'study_program' => 'Sistem Informasi',
                'role' => Role::USER,
                'is_active' => true,
            ]
        );

        // 2. Kategori Pengumuman
        $catAkademik = Category::firstOrCreate(['slug' => 'akademik'], ['name' => 'Akademik']);
        Category::firstOrCreate(['slug' => 'kemahasiswaan'], ['name' => 'Kemahasiswaan']);
        Category::firstOrCreate(['slug' => 'beasiswa'], ['name' => 'Beasiswa']);
        $catLomba = Category::firstOrCreate(['slug' => 'lomba-kegiatan'], ['name' => 'Lomba & Kegiatan']);

        // 3. Direktori Orkemas (BEM, BPM, HMJ, UKM)
        $bem = Orkemas::firstOrCreate(
            ['abbreviation' => 'BEM FAST'],
            [
                'name' => 'Badan Eksekutif Mahasiswa Fakultas Sains dan Teknologi',
                'type' => OrkemasType::BEM,
                'description' => 'Lembaga eksekutif tertinggi mahasiswa tingkat fakultas.',
                'contact_email' => 'bem@fasthub.test',
                'is_active' => true,
            ]
        );

        Orkemas::firstOrCreate(
            ['abbreviation' => 'BPM FAST'],
            [
                'name' => 'Badan Perwakilan Mahasiswa Fakultas Sains dan Teknologi',
                'type' => OrkemasType::BPM,
                'description' => 'Lembaga legislatif dan pengawas organisasi kemahasiswaan fakultas.',
                'contact_email' => 'bpm@fasthub.test',
                'is_active' => true,
            ]
        );

        $hmj = Orkemas::firstOrCreate(
            ['abbreviation' => 'HMJ IF'],
            [
                'name' => 'Himpunan Mahasiswa Jurusan Informatika',
                'type' => OrkemasType::HMJ,
                'description' => 'Wadah pengembangan akademik dan minat bakat mahasiswa Informatika.',
                'contact_email' => 'hmj.if@fasthub.test',
                'is_active' => true,
            ]
        );

        Orkemas::firstOrCreate(
            ['abbreviation' => 'UKM ROBOTIK'],
            [
                'name' => 'Unit Kegiatan Mahasiswa Robotik dan IoT',
                'type' => OrkemasType::UKM,
                'description' => 'Komunitas riset dan kompetisi robotika serta Internet of Things.',
                'contact_email' => 'robotik@fasthub.test',
                'is_active' => true,
            ]
        );

        // 4. Pengurus Orkemas
        OrkemasMember::firstOrCreate(
            [
                'user_id' => $budi->id,
                'orkemas_id' => $hmj->id,
                'period_year' => '2026/2027',
            ],
            [
                'position' => 'Ketua',
                'status' => MemberStatus::ACTIVE,
            ]
        );

        OrkemasMember::firstOrCreate(
            [
                'user_id' => $siti->id,
                'orkemas_id' => $bem->id,
                'period_year' => '2026/2027',
            ],
            [
                'position' => 'Sekretaris',
                'status' => MemberStatus::ACTIVE,
            ]
        );

        // 5. Pengumuman (PUBLISHED & DRAFT)
        Announcement::firstOrCreate(
            ['title' => 'Pembukaan Pendaftaran Panitia TECHVERSE Vol. 2'],
            [
                'created_by' => $admin->id,
                'orkemas_id' => $hmj->id,
                'category_id' => $catLomba->id,
                'content' => 'Pendaftaran panitia resmi dibuka untuk seluruh mahasiswa aktif FAST.',
                'status' => AnnouncementStatus::PUBLISHED,
                'published_at' => now()->subDays(2),
            ]
        );

        Announcement::firstOrCreate(
            ['title' => 'Draf Jadwal Rapat Koordinasi Orkemas Semester Genap'],
            [
                'created_by' => $admin->id,
                'orkemas_id' => null,
                'category_id' => $catAkademik->id,
                'content' => 'Menunggu konfirmasi ruang rapat dari bagian akademik fakultas.',
                'status' => AnnouncementStatus::DRAFT,
                'published_at' => null,
            ]
        );

        // 6. Event & Pendaftaran
        $event = Event::firstOrCreate(
            ['title' => 'Workshop Pengembangan Web dengan Laravel'],
            [
                'orkemas_id' => $hmj->id,
                'created_by' => $admin->id,
                'description' => 'Pelatihan intensif arsitektur MVC, Eloquent ORM, dan Blade di lingkungan Laragon.',
                'event_date' => now()->addDays(14)->setTime(9, 0),
                'location' => 'Laboratorium Komputer 1 FAST',
                'quota' => 50,
                'status' => EventStatus::PUBLISHED,
            ]
        );

        EventRegistration::firstOrCreate(
            [
                'event_id' => $event->id,
                'user_id' => $budi->id,
            ],
            [
                'status' => RegistrationStatus::CONFIRMED,
            ]
        );

        EventRegistration::firstOrCreate(
            [
                'event_id' => $event->id,
                'user_id' => $siti->id,
            ],
            [
                'status' => RegistrationStatus::PENDING,
            ]
        );

        // 7. Aspirasi (PENDING untuk fakultas & RESOLVED untuk Orkemas)
        Aspiration::firstOrCreate(
            [
                'user_id' => $budi->id,
                'subject' => 'Penambahan stop kontak di ruang baca',
            ],
            [
                'orkemas_id' => null,
                'message' => 'Mohon dipertimbangkan penambahan stop kontak pada meja area ruang baca lantai 2.',
                'status' => AspirationStatus::PENDING,
                'responded_by' => null,
                'admin_response' => null,
                'responded_at' => null,
            ]
        );

        Aspiration::firstOrCreate(
            [
                'user_id' => $siti->id,
                'subject' => 'Jadwal rutin rapat evaluasi Orkemas',
            ],
            [
                'orkemas_id' => $bem->id,
                'message' => 'Diusulkan rapat evaluasi rutin dilakukan tiap akhir bulan agar koordinasi lebih terjaga.',
                'status' => AspirationStatus::RESOLVED,
                'responded_by' => $admin->id,
                'admin_response' => 'Terima kasih atas masukannya, usulan akan dibahas pada rapat koordinasi awal bulan depan.',
                'responded_at' => now()->subDay(),
            ]
        );
    }
}