<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParkingController extends Controller
{
    public static function lots(): array
    {
        $photos = [
            'https://images.unsplash.com/photo-1506521781263-d8422e82f27a?w=400&q=75',
            'https://images.unsplash.com/photo-1573348722427-f1d6819fdf98?w=400&q=75',
            'https://images.unsplash.com/photo-1590674899484-d5640e854abe?w=400&q=75',
            'https://images.unsplash.com/photo-1545179605-1296651e9d43?w=400&q=75',
            'https://images.unsplash.com/photo-1470224114660-3f6686c562eb?w=400&q=75',
        ];

        return [
            // ── SURABAYA PUSAT / TUNJUNGAN ──
            [
                'id' => 1, 'name' => 'GEDUNG PARKIR TP 1–3 (BASUKI RAHMAT)',
                'entrance' => 'Pintu Masuk: Jl. Jend. Basuki Rachmat No. 8–12',
                'lat' => -7.2633, 'lng' => 112.7393, 'hourly' => 7000, 'monthly' => 550000,
                'slots' => 64, 'capacity' => 320, 'hours' => '07:00 – 23:00', 'height' => '2.1 m',
                'tags' => ['tertutup', 'valet', 'reservable'],
                'features' => ['Parkir Bertingkat Tertutup', 'Akses Langsung TP 1–3', 'CCTV 24 Jam', 'Layanan Valet'],
                'driveUp' => false, 'photo' => $photos[0],
            ],
            [
                'id' => 2, 'name' => 'BASEMENT PARKIR TP 4–5 (EMBONG MALANG)',
                'entrance' => 'Pintu Masuk: Jl. Embong Malang No. 1–5',
                'lat' => -7.2618, 'lng' => 112.7381, 'hourly' => 8000, 'monthly' => 600000,
                'slots' => 42, 'capacity' => 250, 'hours' => '08:00 – 23:00', 'height' => '2.0 m',
                'tags' => ['tertutup', 'ev', 'valet', 'reservable'],
                'features' => ['Basement Sejuk', 'SPKLU / EV Charger', 'Akses Lift Sogo & TP 5', 'Pembayaran Cashless'],
                'driveUp' => false, 'photo' => $photos[2],
            ],
            [
                'id' => 3, 'name' => 'GEDUNG PARKIR TP 6 & PAKUWON TOWER',
                'entrance' => 'Pintu Masuk: Jl. Embong Malang No. 32–36',
                'lat' => -7.2609, 'lng' => 112.7397, 'hourly' => 9000, 'monthly' => 650000,
                'slots' => 88, 'capacity' => 400, 'hours' => '24 Jam', 'height' => '2.2 m',
                'tags' => ['tertutup', '24jam', 'ev', 'valet', 'reservable'],
                'features' => ['Buka 24 Jam', 'EV Fast Charging', 'CCTV & Security', 'Sensor Slot Digital'],
                'driveUp' => false, 'photo' => $photos[1],
            ],
            [
                'id' => 4, 'name' => 'PARKIR SHERATON SURABAYA & FOUR POINTS',
                'entrance' => 'Pintu Masuk: Jl. Embong Malang No. 25–31',
                'lat' => -7.2623, 'lng' => 112.7369, 'hourly' => 10000, 'monthly' => 700000,
                'slots' => 29, 'capacity' => 150, 'hours' => '24 Jam', 'height' => '2.1 m',
                'tags' => ['tertutup', '24jam', 'valet', 'reservable'],
                'features' => ['Buka 24 Jam', 'Valet Premium', 'Akses Koneksi Tunjungan Plaza', 'Keamanan Hotel'],
                'driveUp' => false, 'photo' => $photos[3],
            ],
            [
                'id' => 5, 'name' => 'PARKIR TUNJUNGAN CENTER',
                'entrance' => 'Pintu Masuk: Jl. Tunjungan No. 53, Genteng',
                'lat' => -7.2601, 'lng' => 112.7382, 'hourly' => 5000, 'monthly' => 350000,
                'slots' => 18, 'capacity' => 90, 'hours' => '07:00 – 22:00', 'height' => '2.0 m',
                'tags' => ['tertutup'],
                'features' => ['Parkir Langsung (Drive-up)', 'Dekat Koridor Jl. Tunjungan', 'Tarif Terjangkau'],
                'driveUp' => true, 'photo' => $photos[4],
            ],
            [
                'id' => 6, 'name' => 'GEDUNG PARKIR SIOLA (KORIDOR TUNJUNGAN)',
                'entrance' => 'Pintu Masuk: Jl. Tunjungan No. 1–3, Genteng',
                'lat' => -7.2564, 'lng' => 112.7376, 'hourly' => 5000, 'monthly' => 300000,
                'slots' => 53, 'capacity' => 200, 'hours' => '06:00 – 23:00', 'height' => '2.1 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Tarif Ekonomis', 'Dekat Wisata Jl. Tunjungan', 'Parkir Mobil & Motor'],
                'driveUp' => false, 'photo' => $photos[0],
            ],
            [
                'id' => 7, 'name' => 'PARKIR HOTEL MAJAPAHIT & TUNJUNGAN',
                'entrance' => 'Pintu Masuk: Jl. Tunjungan No. 65, Genteng',
                'lat' => -7.2591, 'lng' => 112.7393, 'hourly' => 8000, 'monthly' => 520000,
                'slots' => 24, 'capacity' => 80, 'hours' => '24 Jam', 'height' => '2.3 m',
                'tags' => ['24jam', 'valet', 'reservable'],
                'features' => ['Buka 24 Jam', 'Area Terjaga', 'Valet Tersedia'],
                'driveUp' => false, 'photo' => $photos[2],
            ],
            [
                'id' => 8, 'name' => 'PARKIR HOTEL JW MARRIOTT SURABAYA',
                'entrance' => 'Pintu Masuk: Jl. Embong Malang No. 85–89',
                'lat' => -7.2615, 'lng' => 112.7351, 'hourly' => 12000, 'monthly' => 750000,
                'slots' => 37, 'capacity' => 160, 'hours' => '24 Jam', 'height' => '2.2 m',
                'tags' => ['tertutup', '24jam', 'ev', 'valet', 'reservable'],
                'features' => ['Buka 24 Jam', 'EV Charger', 'Valet VIP', 'CCTV 24 Jam'],
                'driveUp' => false, 'photo' => $photos[3],
            ],
            [
                'id' => 9, 'name' => 'PARKIR GEDUNG BRI & BASUKI RAHMAT',
                'entrance' => 'Pintu Masuk: Jl. Jend. Basuki Rachmat No. 122',
                'lat' => -7.2654, 'lng' => 112.7410, 'hourly' => 6000, 'monthly' => 420000,
                'slots' => 31, 'capacity' => 140, 'hours' => '06:00 – 22:00', 'height' => '2.1 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Gedung Parkir Tertutup', 'Dekat Kantor & Bank', 'Akses Cepat'],
                'driveUp' => false, 'photo' => $photos[1],
            ],
            [
                'id' => 10, 'name' => 'PARKIR BALAI PEMUDA & ALUN-ALUN SURABAYA',
                'entrance' => 'Pintu Masuk: Jl. Gubernur Suryo No. 15',
                'lat' => -7.2638, 'lng' => 112.7453, 'hourly' => 5000, 'monthly' => 320000,
                'slots' => 45, 'capacity' => 180, 'hours' => '06:00 – 23:00', 'height' => '2.2 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Basement Alun-Alun', 'Tarif Murah', 'Dekat Jl. Pemuda'],
                'driveUp' => false, 'photo' => $photos[4],
            ],
            [
                'id' => 11, 'name' => 'PARKIR WTC E-MALL SURABAYA',
                'entrance' => 'Pintu Masuk: Jl. Pemuda No. 27–31, Embong Kaliasin',
                'lat' => -7.2647, 'lng' => 112.7463, 'hourly' => 6000, 'monthly' => 400000,
                'slots' => 72, 'capacity' => 280, 'hours' => '08:00 – 22:00', 'height' => '2.1 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Parkir Bertingkat Luas', 'CCTV 24 Jam', 'Akses Galeria & WTC'],
                'driveUp' => false, 'photo' => $photos[0],
            ],
            [
                'id' => 12, 'name' => 'PARKIR PLAZA SURABAYA (DELTA PLAZA)',
                'entrance' => 'Pintu Masuk: Jl. Pemuda No. 33–37',
                'lat' => -7.2649, 'lng' => 112.7484, 'hourly' => 6000, 'monthly' => 420000,
                'slots' => 58, 'capacity' => 260, 'hours' => '08:00 – 22:30', 'height' => '2.1 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Parkir Gedung & Outdoor', 'Dekat Monkasel & Stasiun Gubeng', 'Pembayaran QRIS'],
                'driveUp' => false, 'photo' => $photos[2],
            ],
            [
                'id' => 13, 'name' => 'GEDUNG PARKIR GRAND CITY MALL',
                'entrance' => 'Pintu Masuk: Jl. Walikota Mustajab No. 1',
                'lat' => -7.2618, 'lng' => 112.7486, 'hourly' => 7000, 'monthly' => 480000,
                'slots' => 94, 'capacity' => 380, 'hours' => '08:00 – 23:00', 'height' => '2.2 m',
                'tags' => ['tertutup', 'ev', 'valet', 'reservable'],
                'features' => ['Gedung Parkir Modern', 'EV Charging Bay', 'Akses Exhibition Hall'],
                'driveUp' => false, 'photo' => $photos[1],
            ],
            [
                'id' => 14, 'name' => 'GEDUNG PARKIR BG JUNCTION MALL',
                'entrance' => 'Pintu Masuk: Jl. Bubutan No. 1–7',
                'lat' => -7.2535, 'lng' => 112.7347, 'hourly' => 6000, 'monthly' => 380000,
                'slots' => 67, 'capacity' => 300, 'hours' => '09:00 – 22:00', 'height' => '2.1 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Parkir Bertingkat Luas', 'Dekat Pusat Grosir & Tugu Pahlawan', 'CCTV'],
                'driveUp' => false, 'photo' => $photos[3],
            ],
            [
                'id' => 15, 'name' => 'PARKIR STASIUN SURABAYA GUBENG BARU',
                'entrance' => 'Pintu Masuk: Jl. Gubeng Masjid / Stasiun Timur',
                'lat' => -7.2654, 'lng' => 112.7520, 'hourly' => 5000, 'monthly' => 350000,
                'slots' => 81, 'capacity' => 350, 'hours' => '24 Jam', 'height' => '2.5 m',
                'tags' => ['24jam', 'reservable'],
                'features' => ['Buka 24 Jam', 'Bisa Parkir Inap', 'Akses Langsung Peron Stasiun'],
                'driveUp' => false, 'photo' => $photos[4],
            ],
            [
                'id' => 16, 'name' => 'PARKIR RSUD DR. SOETOMO (GEDUNG PARKIR TIMUR)',
                'entrance' => 'Pintu Masuk: Jl. Mayjen Prof. Dr. Moestopo No. 6–8',
                'lat' => -7.2683, 'lng' => 112.7582, 'hourly' => 4000, 'monthly' => 280000,
                'slots' => 49, 'capacity' => 240, 'hours' => '24 Jam', 'height' => '2.2 m',
                'tags' => ['tertutup', '24jam', 'reservable'],
                'features' => ['Buka 24 Jam', 'Dekat IGD & Rawat Jalan', 'Tarif Rumah Sakit'],
                'driveUp' => false, 'photo' => $photos[0],
            ],

            // ── SURABAYA BARAT ──
            [
                'id' => 17, 'name' => 'GEDUNG PARKIR PAKUWON MALL WEST WING',
                'entrance' => 'Pintu Masuk: Jl. Mayjen Jonosewojo No. 2',
                'lat' => -7.2896, 'lng' => 112.6746, 'hourly' => 8000, 'monthly' => 550000,
                'slots' => 120, 'capacity' => 500, 'hours' => '08:00 – 23:00', 'height' => '2.2 m',
                'tags' => ['tertutup', 'ev', 'valet', 'reservable'],
                'features' => ['Kapasitas Besar', 'EV Charger', 'Valet & VIP Parking', 'Sensor Slot LED'],
                'driveUp' => false, 'photo' => $photos[1],
            ],
            [
                'id' => 18, 'name' => 'PARKIR SUPERMAL PAKUWON INDAH (SPI)',
                'entrance' => 'Pintu Masuk: Jl. Puncak Indah Lontar No. 2',
                'lat' => -7.2889, 'lng' => 112.6763, 'hourly' => 7000, 'monthly' => 500000,
                'slots' => 85, 'capacity' => 420, 'hours' => '08:00 – 23:00', 'height' => '2.1 m',
                'tags' => ['tertutup', 'valet', 'reservable'],
                'features' => ['Parkir Basement & Bertingkat', 'Akses Langsung Atrium', 'CCTV 24 Jam'],
                'driveUp' => false, 'photo' => $photos[2],
            ],
            [
                'id' => 19, 'name' => 'PARKIR PAKUWON TRADE CENTER (PTC)',
                'entrance' => 'Pintu Masuk: Jl. Raya Lontar, Babatan',
                'lat' => -7.2882, 'lng' => 112.6775, 'hourly' => 6000, 'monthly' => 400000,
                'slots' => 62, 'capacity' => 310, 'hours' => '08:00 – 22:00', 'height' => '2.1 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Parkir Luas', 'Tarif Hemat', 'Terhubung Pakuwon Mall'],
                'driveUp' => false, 'photo' => $photos[0],
            ],
            [
                'id' => 20, 'name' => 'BASEMENT PARKIR LENMARC MALL',
                'entrance' => 'Pintu Masuk: Jl. Mayjen Yono Suwoyo No. 9',
                'lat' => -7.2868, 'lng' => 112.6795, 'hourly' => 7000, 'monthly' => 480000,
                'slots' => 54, 'capacity' => 220, 'hours' => '09:00 – 23:00', 'height' => '2.2 m',
                'tags' => ['tertutup', 'valet', 'reservable'],
                'features' => ['Basement Nyaman', 'Valet Tersedia', 'Akses Langsung Lift Mall'],
                'driveUp' => false, 'photo' => $photos[3],
            ],
            [
                'id' => 21, 'name' => 'PARKIR SPAZIO BUILDING SURABAYA',
                'entrance' => 'Pintu Masuk: Jl. Mayjen Yono Suwoyo Kav. 3',
                'lat' => -7.2856, 'lng' => 112.6815, 'hourly' => 6000, 'monthly' => 450000,
                'slots' => 33, 'capacity' => 130, 'hours' => '06:00 – 23:00', 'height' => '2.1 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Area Perkantoran & Kafe', 'Keamanan 24 Jam', 'Cashless'],
                'driveUp' => false, 'photo' => $photos[4],
            ],

            // ── SURABAYA TIMUR ──
            [
                'id' => 22, 'name' => 'GEDUNG PARKIR GALAXY MALL 1 & 2',
                'entrance' => 'Pintu Masuk: Jl. Dharmahusada Indah Timur No. 35–37',
                'lat' => -7.2756, 'lng' => 112.7805, 'hourly' => 7000, 'monthly' => 520000,
                'slots' => 76, 'capacity' => 340, 'hours' => '08:00 – 23:00', 'height' => '2.1 m',
                'tags' => ['tertutup', 'valet', 'reservable'],
                'features' => ['Gedung Parkir Bertingkat', 'Akses Langsung GM 1 & 2', 'Valet Parking'],
                'driveUp' => false, 'photo' => $photos[0],
            ],
            [
                'id' => 23, 'name' => 'GEDUNG PARKIR GALAXY MALL 3 (NEW WING)',
                'entrance' => 'Pintu Masuk: Jl. Dr. Ir. H. Soekarno (MERR)',
                'lat' => -7.2762, 'lng' => 112.7819, 'hourly' => 8000, 'monthly' => 560000,
                'slots' => 91, 'capacity' => 360, 'hours' => '08:00 – 23:00', 'height' => '2.2 m',
                'tags' => ['tertutup', 'ev', 'valet', 'reservable'],
                'features' => ['EV Charging Station', 'Jalur MERR Langsung', 'Sensor Slot Digital'],
                'driveUp' => false, 'photo' => $photos[1],
            ],
            [
                'id' => 24, 'name' => 'PARKIR PAKUWON CITY MALL (EAST COAST)',
                'entrance' => 'Pintu Masuk: Jl. Raya Laguna KJW Putih Tambak No. 2',
                'lat' => -7.2768, 'lng' => 112.8065, 'hourly' => 7000, 'monthly' => 480000,
                'slots' => 105, 'capacity' => 420, 'hours' => '08:00 – 23:00', 'height' => '2.2 m',
                'tags' => ['tertutup', 'ev', 'reservable'],
                'features' => ['Parkir Luas & Modern', 'EV Charger', 'Akses Food Festival'],
                'driveUp' => false, 'photo' => $photos[2],
            ],
            [
                'id' => 25, 'name' => 'PARKIR EASTCOAST CENTER & FOOD FESTIVAL',
                'entrance' => 'Pintu Masuk: Jl. Kejawan Putih Mutiara',
                'lat' => -7.2758, 'lng' => 112.8054, 'hourly' => 5000, 'monthly' => 350000,
                'slots' => 47, 'capacity' => 200, 'hours' => '08:00 – 23:00', 'height' => '2.5 m',
                'tags' => ['reservable'],
                'features' => ['Parkir Terbuka Luas', 'Dekat Area Kuliner', 'Tarif Hemat'],
                'driveUp' => false, 'photo' => $photos[4],
            ],

            // ── SURABAYA SELATAN ──
            [
                'id' => 26, 'name' => 'GEDUNG PARKIR CIPUTRA WORLD SURABAYA',
                'entrance' => 'Pintu Masuk: Jl. Mayjen Sungkono No. 89',
                'lat' => -7.2932, 'lng' => 112.7204, 'hourly' => 8000, 'monthly' => 580000,
                'slots' => 98, 'capacity' => 450, 'hours' => '08:00 – 23:00', 'height' => '2.2 m',
                'tags' => ['tertutup', 'ev', 'valet', 'reservable'],
                'features' => ['Gedung Parkir Premium', 'SPKLU EV Charger', 'Valet & VIP Lot'],
                'driveUp' => false, 'photo' => $photos[1],
            ],
            [
                'id' => 27, 'name' => 'PARKIR SURABAYA TOWN SQUARE (SUTOS)',
                'entrance' => 'Pintu Masuk: Jl. Hayam Wuruk No. 6, Sawunggaling',
                'lat' => -7.2958, 'lng' => 112.7310, 'hourly' => 7000, 'monthly' => 460000,
                'slots' => 44, 'capacity' => 210, 'hours' => '24 Jam', 'height' => '2.1 m',
                'tags' => ['tertutup', '24jam', 'valet', 'reservable'],
                'features' => ['Buka 24 Jam', 'Basement & Outdoor', 'Dekat Area Kuliner Malam'],
                'driveUp' => false, 'photo' => $photos[3],
            ],
            [
                'id' => 28, 'name' => 'GEDUNG PARKIR ROYAL PLAZA SURABAYA',
                'entrance' => 'Pintu Masuk: Jl. Ahmad Yani No. 16–18, Wonokromo',
                'lat' => -7.3089, 'lng' => 112.7343, 'hourly' => 6000, 'monthly' => 390000,
                'slots' => 79, 'capacity' => 380, 'hours' => '08:00 – 22:30', 'height' => '2.1 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Parkir Bertingkat 7 Lantai', 'Akses Langsung Jl. A. Yani', 'CCTV 24 Jam'],
                'driveUp' => false, 'photo' => $photos[0],
            ],
            [
                'id' => 29, 'name' => 'PARKIR DARMO TRADE CENTER (DTC WONOKROMO)',
                'entrance' => 'Pintu Masuk: Jl. Wonokromo Raya No. 1',
                'lat' => -7.3055, 'lng' => 112.7376, 'hourly' => 5000, 'monthly' => 300000,
                'slots' => 52, 'capacity' => 260, 'hours' => '07:00 – 21:00', 'height' => '2.1 m',
                'tags' => ['tertutup'],
                'features' => ['Parkir Drive-up', 'Tarif Ekonomis', 'Dekat Stasiun Wonokromo'],
                'driveUp' => true, 'photo' => $photos[4],
            ],

            // ── SURABAYA UTARA ──
            [
                'id' => 30, 'name' => 'GEDUNG PARKIR JEMBATAN MERAH PLAZA (JMP)',
                'entrance' => 'Pintu Masuk: Jl. Taman Jayengrono No. 2–4',
                'lat' => -7.2359, 'lng' => 112.7375, 'hourly' => 5000, 'monthly' => 340000,
                'slots' => 61, 'capacity' => 290, 'hours' => '08:00 – 21:30', 'height' => '2.1 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Parkir Gedung Aman', 'Dekat Kota Lama Surabaya', 'CCTV'],
                'driveUp' => false, 'photo' => $photos[2],
            ],
            [
                'id' => 31, 'name' => 'PARKIR STASIUN SURABAYA PASAR TURI',
                'entrance' => 'Pintu Masuk: Jl. Semarang No. 1, Tembok Dukuh',
                'lat' => -7.2485, 'lng' => 112.7312, 'hourly' => 5000, 'monthly' => 350000,
                'slots' => 74, 'capacity' => 320, 'hours' => '24 Jam', 'height' => '2.5 m',
                'tags' => ['24jam', 'reservable'],
                'features' => ['Buka 24 Jam', 'Parkir Inap Tersedia', 'Akses Langsung Stasiun'],
                'driveUp' => false, 'photo' => $photos[4],
            ],

            // ── BANDARA JUANDA ──
            [
                'id' => 32, 'name' => 'GEDUNG PARKIR BERTINGKAT TERMINAL 1 JUANDA',
                'entrance' => 'Pintu Masuk: Jl. Ir. H. Juanda, Sedati (Terminal 1)',
                'lat' => -7.3765, 'lng' => 112.7878, 'hourly' => 10000, 'monthly' => 850000,
                'slots' => 140, 'capacity' => 600, 'hours' => '24 Jam', 'height' => '2.2 m',
                'tags' => ['tertutup', '24jam', 'ev', 'reservable'],
                'features' => ['Buka 24 Jam', 'Parkir Inap Aman', 'Terhubung Skybridge T1'],
                'driveUp' => false, 'photo' => $photos[1],
            ],
            [
                'id' => 33, 'name' => 'PARKIR TERMINAL 2 INTERNASIONAL JUANDA',
                'entrance' => 'Pintu Masuk: Jl. Raya Bandara Juanda (Terminal 2)',
                'lat' => -7.3834, 'lng' => 112.7905, 'hourly' => 10000, 'monthly' => 850000,
                'slots' => 89, 'capacity' => 380, 'hours' => '24 Jam', 'height' => '2.3 m',
                'tags' => ['24jam', 'valet', 'reservable'],
                'features' => ['Buka 24 Jam', 'Akses Keberangkatan T2', 'Valet & Parkir Inap'],
                'driveUp' => false, 'photo' => $photos[3],
            ],

            // ── SIDOARJO ──
            [
                'id' => 34, 'name' => 'GEDUNG PARKIR LIPPO PLAZA SIDOARJO',
                'entrance' => 'Pintu Masuk: Jl. Jati Raya No. 1, Pagerwojo',
                'lat' => -7.4488, 'lng' => 112.7037, 'hourly' => 5000, 'monthly' => 350000,
                'slots' => 84, 'capacity' => 350, 'hours' => '08:00 – 22:30', 'height' => '2.2 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Akses Exit Tol Sidoarjo', 'Parkir Gedung & Terbuka', 'CCTV 24 Jam'],
                'driveUp' => false, 'photo' => $photos[0],
            ],
            [
                'id' => 35, 'name' => 'PARKIR SUN CITY MALL & WATERPARK SIDOARJO',
                'entrance' => 'Pintu Masuk: Jl. Pahlawan No. 1, Sidokumpul',
                'lat' => -7.4482, 'lng' => 112.7115, 'hourly' => 5000, 'monthly' => 330000,
                'slots' => 92, 'capacity' => 400, 'hours' => '08:00 – 22:30', 'height' => '2.3 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Area Luas & Nyaman', 'Dekat Hotel Sun City', 'Pembayaran Cashless'],
                'driveUp' => false, 'photo' => $photos[2],
            ],
            [
                'id' => 36, 'name' => 'PARKIR TRANSMART CARREFOUR SIDOARJO',
                'entrance' => 'Pintu Masuk: Jl. Raya Taman Tiara No. 35',
                'lat' => -7.4501, 'lng' => 112.7145, 'hourly' => 4000, 'monthly' => 280000,
                'slots' => 63, 'capacity' => 250, 'hours' => '09:00 – 22:00', 'height' => '2.2 m',
                'tags' => ['tertutup', 'reservable'],
                'features' => ['Basement Sejuk', 'Akses Lift Belanja', 'Tarif Ekonomis'],
                'driveUp' => false, 'photo' => $photos[1],
            ],
            [
                'id' => 37, 'name' => 'PARKIR ALUN-ALUN KOTA SIDOARJO',
                'entrance' => 'Pintu Masuk: Jl. Ahmad Yani, Sidokumpul',
                'lat' => -7.4465, 'lng' => 112.7180, 'hourly' => 3000, 'monthly' => 220000,
                'slots' => 38, 'capacity' => 160, 'hours' => '06:00 – 23:00', 'height' => '3.0 m',
                'tags' => ['reservable'],
                'features' => ['Pusat Kota Sidoarjo', 'Tarif Sangat Hemat', 'Dekat Masjid Agung'],
                'driveUp' => false, 'photo' => $photos[4],
            ],
            [
                'id' => 38, 'name' => 'PARKIR STASIUN SIDOARJO',
                'entrance' => 'Pintu Masuk: Jl. Diponegoro No. 1, Lemahputro',
                'lat' => -7.4483, 'lng' => 112.7195, 'hourly' => 4000, 'monthly' => 260000,
                'slots' => 46, 'capacity' => 180, 'hours' => '24 Jam', 'height' => '2.5 m',
                'tags' => ['24jam', 'reservable'],
                'features' => ['Buka 24 Jam', 'Parkir Inap Komuter', 'CCTV'],
                'driveUp' => false, 'photo' => $photos[3],
            ],
            [
                'id' => 39, 'name' => 'PARKIR SIDOARJO TOWN SQUARE (SITOS)',
                'entrance' => 'Pintu Masuk: Jl. Pahlawan, Lemahputro',
                'lat' => -7.4494, 'lng' => 112.7068, 'hourly' => 5000, 'monthly' => 320000,
                'slots' => 55, 'capacity' => 220, 'hours' => '08:00 – 22:00', 'height' => '2.2 m',
                'tags' => ['tertutup'],
                'features' => ['Parkir Drive-up', 'Dekat Tol Sidoarjo', 'Akses Cepat'],
                'driveUp' => true, 'photo' => $photos[0],
            ],
            [
                'id' => 40, 'name' => 'PARKIR RSUD R.T. NOTOPURO SIDOARJO',
                'entrance' => 'Pintu Masuk: Jl. Mojopahit No. 667, Sidowayah',
                'lat' => -7.4655, 'lng' => 112.7160, 'hourly' => 3000, 'monthly' => 220000,
                'slots' => 51, 'capacity' => 230, 'hours' => '24 Jam', 'height' => '2.3 m',
                'tags' => ['tertutup', '24jam', 'reservable'],
                'features' => ['Buka 24 Jam', 'Dekat Poliklinik & IGD', 'Parkir Aman'],
                'driveUp' => false, 'photo' => $photos[2],
            ],
            [
                'id' => 41, 'name' => 'PARKIR WARU BUSINESS CENTER & BUNGURASIH',
                'entrance' => 'Pintu Masuk: Jl. Letjend Sutoyo No. 140, Waru',
                'lat' => -7.3526, 'lng' => 112.7252, 'hourly' => 5000, 'monthly' => 340000,
                'slots' => 69, 'capacity' => 280, 'hours' => '24 Jam', 'height' => '2.4 m',
                'tags' => ['24jam', 'reservable'],
                'features' => ['Buka 24 Jam', 'Dekat Terminal Purabaya', 'Akses Tol Waru'],
                'driveUp' => false, 'photo' => $photos[4],
            ],
        ];
    }

    public function search(Request $request)
    {
        $query  = trim($request->query('q', 'Tunjungan Plaza 1-6'));
        $mode   = $request->query('mode', 'reservasi') === 'bulanan' ? 'bulanan' : 'reservasi';
        $masuk  = $request->query('masuk', now()->format('Y-m-d\TH:i'));
        $keluar = $request->query('keluar', now()->addHours(2)->format('Y-m-d\TH:i'));
        $lat    = $request->query('lat');
        $lng    = $request->query('lng');

        return view('parking.search', [
            'query'         => $query ?: 'Tunjungan Plaza 1-6',
            'mode'          => $mode,
            'masuk'         => $masuk,
            'keluar'        => $keluar,
            'lat'           => is_numeric($lat) ? (float) $lat : null,
            'lng'           => is_numeric($lng) ? (float) $lng : null,
            'googleMapsKey' => trim((string) config('services.google_maps.api_key', '')),
            'lots'          => self::lots(),
        ]);
    }

    public function detail(int $id, Request $request)
    {
        $lots = self::lots();
        $lot  = collect($lots)->firstWhere('id', $id) ?? $lots[0];

        $query  = trim($request->query('q', $lot['name']));
        $mode   = $request->query('mode', 'reservasi') === 'bulanan' ? 'bulanan' : 'reservasi';
        $masuk  = $request->query('masuk', now()->format('Y-m-d\TH:i'));
        $keluar = $request->query('keluar', now()->addHours(2)->format('Y-m-d\TH:i'));

        return view('parking.detail', [
            'lot'    => $lot,
            'query'  => $query ?: $lot['name'],
            'mode'   => $mode,
            'masuk'  => $masuk,
            'keluar' => $keluar,
        ]);
    }
}
