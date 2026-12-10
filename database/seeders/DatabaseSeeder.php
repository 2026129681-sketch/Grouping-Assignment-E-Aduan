<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintResponse;
use App\Models\Location;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUnits();
        $this->seedLocations();
        $this->seedCategories();
        $this->seedUsers();
        $this->seedComplaints();
    }

    private function seedUnits(): void
    {
        $units = [
            ['elektrik', 'Unit Elektrik & Pencahayaan', 'En. Hafiz Bin Omar', 'En. Hafiz (Unit Elektrik)', '013-4410921', 'Bertugas'],
            ['hvac', 'Unit HVAC & Penyaman Udara', 'En. Zulkifli Bin Ahmad', 'En. Zulkifli (Unit HVAC/Aircond)', '017-8821045', 'Bertugas'],
            ['ict', 'Unit ICT, Rangkaian & AV', 'Pn. Farah Binti Salleh', 'Pn. Farah (Unit ICT & AV)', '012-9034118', 'Bertugas'],
            ['sivil', 'Unit Sivil, Paip & Perabot', 'En. Rosdi Bin Ismail', 'En. Rosdi (Unit Sivil & Paip)', '019-3120984', 'On-Call Kolej'],
        ];

        foreach ($units as [$slug, $name, $tech, $label, $phone, $status]) {
            Unit::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'technician_name' => $tech, 'technician_label' => $label,
                'technician_phone' => $phone, 'duty_status' => $status,
            ]);
        }
    }

    private function seedLocations(): void
    {
        $faculties = [
            'Kolej Pengajian Pengkomputeran, Informatik & Matematik (KPPIM / FSKM)',
            'Fakulti Pengurusan dan Perniagaan (FPP)',
            'Fakulti Kejuruteraan Elektrik (FKE)',
            'Fakulti Kejuruteraan Mekanikal (FKM)',
            'Fakulti Senibina, Perancangan dan Ukur (FSPU)',
            'Fakulti Komunikasi dan Pengajian Media (FKPM)',
            'Fakulti Sains Gunaan (FSG)',
            'Perpustakaan Tun Abdul Razak (PTAR)',
        ];
        $colleges = [
            'Kolej Kediaman Melati', 'Kolej Kediaman Perindu', 'Kolej Kediaman Seroja', 'Kolej Kediaman Mawar',
            'Kolej Kediaman Delima', 'Kolej Kediaman Anggerik', 'Kolej Kediaman Teratai', 'Kolej Kediaman Cempaka',
        ];

        foreach ($faculties as $name) {
            Location::updateOrCreate(['name' => $name], ['scope' => 'Fakulti']);
        }
        foreach ($colleges as $name) {
            Location::updateOrCreate(['name' => $name], ['scope' => 'Kolej Kediaman']);
        }
    }

    private function seedCategories(): void
    {
        $map = [
            'Elektrik & Lampu' => 'elektrik',
            'Penyaman Udara (Aircond)' => 'hvac',
            'ICT & Wi-Fi Kampus' => 'ict',
            'Paip & Sivil' => 'sivil',
            'Perabot & Pintu' => 'sivil',
        ];

        foreach ($map as $name => $slug) {
            Category::updateOrCreate(['name' => $name], ['unit_id' => Unit::where('slug', $slug)->value('id')]);
        }
    }

    private function seedUsers(): void
    {
        // [matric, password, role, name, faculty, email, phone, unit slug]
        $users = [
            ['2024881920', 'uitm123', 'student', 'Ahmad Syafiq Bin Roslan', 'Kolej Pengajian Pengkomputeran, Informatik & Matematik (KPPIM / FSKM)', '2024881920@student.uitm.edu.my', '012-3456789', null],
            ['STF90412', 'uitm123', 'staff', 'Dr. Nurul Huda Binti Karim', 'Fakulti Pengurusan dan Perniagaan (FPP)', 'nurulhuda@uitm.edu.my', '019-7728190', null],
            ['ADM001', 'admin123', 'admin', 'En. Mohd Faizal (Ketua Fasiliti)', 'Bahagian Pengurusan Fasiliti & Kolej UiTM', 'fasiliti@uitm.edu.my', '03-55442000', null],
            ['ELK001', 'admin123', 'admin', 'En. Hafiz Bin Omar (Unit Elektrik)', 'Unit Elektrik & Pencahayaan UiTM', 'hafiz.elektrik@uitm.edu.my', '013-4410921', 'elektrik'],
            ['HVC001', 'admin123', 'admin', 'En. Zulkifli Bin Ahmad (Unit HVAC)', 'Unit HVAC & Penyaman Udara UiTM', 'zulkifli.hvac@uitm.edu.my', '017-8821045', 'hvac'],
            ['ICT001', 'admin123', 'admin', 'Pn. Farah Binti Salleh (Unit ICT)', 'Unit ICT, Rangkaian & AV UiTM', 'farah.ict@uitm.edu.my', '012-9034118', 'ict'],
            ['SVL001', 'admin123', 'admin', 'En. Rosdi Bin Ismail (Unit Sivil)', 'Unit Sivil, Paip & Perabot UiTM', 'rosdi.sivil@uitm.edu.my', '019-3120984', 'sivil'],
        ];

        foreach ($users as [$matric, $password, $role, $name, $faculty, $email, $phone, $unit]) {
            User::updateOrCreate(['matric_no' => $matric], [
                'name' => $name, 'email' => $email, 'phone' => $phone, 'faculty' => $faculty, 'role' => $role,
                'unit_id' => $unit ? Unit::where('slug', $unit)->value('id') : null,
                'password' => $password, // hashed by the model cast
            ]);
        }
    }

    private function seedComplaints(): void
    {
        if (Complaint::exists()) {
            return; // do not duplicate sample data when seeding twice
        }

        $head = User::where('matric_no', 'ADM001')->first();

        $rows = [
            ['ref' => 'ADU-2026-101', 'matric' => '2024881920', 'location' => 'Kolej Pengajian Pengkomputeran, Informatik & Matematik (KPPIM / FSKM)', 'room' => 'Blok A, Makmal Komputer MK-04', 'category' => 'Penyaman Udara (Aircond)', 'priority' => 'Segera', 'title' => 'Aircond utama makmal tidak berfungsi dan panas', 'description' => 'Dua unit penyaman udara di bahagian hadapan Makmal MK-04 hanya mengeluarkan angin panas sejak pagi tadi.', 'phone' => '012-3456789', 'photo' => 'aircond_mk04.jpg', 'unit' => 'hvac', 'status' => 'In Progress', 'note' => 'Juruteknik HVAC telah ditugaskan untuk pemeriksaan gas pemampat.', 'date' => '2026-12-07 10:15:00'],
            ['ref' => 'ADU-2026-102', 'matric' => '2024881920', 'location' => 'Kolej Kediaman Perindu', 'room' => 'Blok P2, Aras 2, Bilik 208', 'category' => 'Elektrik & Lampu', 'priority' => 'Biasa', 'title' => 'Lampu kalimantang bilik berkelip-kelip', 'description' => 'Lampu siling utama di bilik 208 berkelip dengan kuat dan kadang-kadang terpadam sendiri.', 'phone' => '012-3456789', 'photo' => 'lampu_perindu_208.jpg', 'unit' => null, 'status' => 'Pending', 'note' => 'Menunggu semakan pihak pengurusan kolej.', 'date' => '2026-12-08 08:40:00'],
            ['ref' => 'ADU-2026-103', 'matric' => 'STF90412', 'location' => 'Fakulti Pengurusan dan Perniagaan (FPP)', 'room' => 'Dewan Kuliah 2 (DK2)', 'category' => 'ICT & Wi-Fi Kampus', 'priority' => 'Kritikal', 'title' => 'Kabel HDMI projektor rosak & paparan tiada isyarat', 'description' => 'Projektor di Dewan Kuliah 2 tidak dapat mengesan paparan komputer riba pensyarah semasa kuliah berlangsung.', 'phone' => '019-7728190', 'photo' => 'projektor_dk2.jpg', 'unit' => 'ict', 'status' => 'Resolved', 'note' => 'Unit AV & ICT telah menggantikan kabel HDMI baharu dan menguji paparan.', 'date' => '2026-12-06 14:20:00'],
            ['ref' => 'ADU-2026-104', 'matric' => '2024881920', 'location' => 'Kolej Kediaman Melati', 'room' => 'Blok M1, Aras 1, Bilik Air', 'category' => 'Paip & Sivil', 'priority' => 'Kritikal', 'title' => 'Paip singki bocor dan air bertakung', 'description' => 'Saluran paip di bawah singki tercabut dan menyebabkan air melimpah ke lantai.', 'phone' => '012-3456789', 'photo' => 'paip_melati.jpg', 'unit' => 'sivil', 'status' => 'In Progress', 'note' => 'En. Rosdi sedang dalam perjalanan dengan alat ganti.', 'date' => '2026-12-08 09:10:00'],
        ];

        foreach ($rows as $r) {
            $category = Category::where('name', $r['category'])->firstOrFail();

            $complaint = new Complaint([
                'reference_no' => $r['ref'],
                'user_id'      => User::where('matric_no', $r['matric'])->value('id'),
                'location_id'  => Location::where('name', $r['location'])->firstOrFail()->id,
                'category_id'  => $category->id,
                'unit_id'      => $r['unit'] ? Unit::where('slug', $r['unit'])->value('id') : null,
                'room'         => $r['room'],
                'priority'     => $r['priority'],
                'title'        => $r['title'],
                'description'  => $r['description'],
                'phone'        => $r['phone'],
                'attachment'   => $r['photo'] ? 'attachments/' . $r['photo'] : null,
                'status'       => $r['status'],
            ]);
            $complaint->created_at = $r['date'];
            $complaint->updated_at = $r['date'];
            $complaint->save();

            ComplaintResponse::create([
                'complaint_id' => $complaint->id,
                'admin_id'     => $head->id,
                'remarks'      => $r['note'],
            ]);
        }
    }
}
