<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Reservation;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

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

        $lots = self::lots();
        $myReservations = [];
        $favoriteIds = [];
        $defaultVehicle = null;

        try {
            if (Schema::hasTable('reservations')) {
                $activeCounts = Reservation::where('status', 'active')
                    ->selectRaw('parking_lot_id, COUNT(*) as total')
                    ->groupBy('parking_lot_id')
                    ->pluck('total', 'parking_lot_id')
                    ->toArray();

                foreach ($lots as &$lot) {
                    $taken = $activeCounts[$lot['id']] ?? 0;
                    $lot['slots'] = max(0, $lot['slots'] - $taken);
                }
                unset($lot);

                $myReservations = $this->fetchUserReservations();
            }

            if (Auth::check()) {
                if (Schema::hasTable('favorites')) {
                    $favoriteIds = Favorite::where('user_id', Auth::id())
                        ->pluck('parking_lot_id')
                        ->map(fn ($id) => (int) $id)
                        ->all();
                }
                if (Schema::hasTable('vehicles')) {
                    $v = Vehicle::where('user_id', Auth::id())
                        ->orderByDesc('is_default')
                        ->first();
                    if ($v) {
                        $defaultVehicle = ['plate' => $v->plate_number, 'type' => $v->vehicle_type];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Gracefully ignore if database/migration isn't ready yet
        }

        return view('parking.search', [
            'query'          => $query ?: 'Tunjungan Plaza 1-6',
            'mode'           => $mode,
            'masuk'          => $masuk,
            'keluar'         => $keluar,
            'lat'            => is_numeric($lat) ? (float) $lat : null,
            'lng'            => is_numeric($lng) ? (float) $lng : null,
            'googleMapsKey'  => trim((string) config('services.google_maps.api_key', '')),
            'lots'           => $lots,
            'myReservations' => $myReservations,
            'favoriteIds'    => $favoriteIds,
            'defaultVehicle' => $defaultVehicle,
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

        $dbSlots = [];
        $isFavorited = false;
        $defaultVehicle = null;
        try {
            if (Schema::hasTable('reservations')) {
                $userId = Auth::id();
                $rows = Reservation::where('parking_lot_id', $lot['id'])
                    ->where('status', 'active')
                    ->whereNotNull('slot_code')
                    ->latest()
                    ->get();

                foreach ($rows as $row) {
                    if (isset($dbSlots[$row->slot_code])) {
                        continue;
                    }
                    $isMine = ($userId !== null && $row->user_id === $userId)
                        || ($userId === null && $row->user_id === null);

                    $dbSlots[$row->slot_code] = [
                        'id'       => $row->id,
                        'code'     => $row->booking_code,
                        'slot'     => $row->slot_code,
                        'area'     => $row->area,
                        'lotId'    => $row->parking_lot_id,
                        'lotName'  => $row->parking_lot_name,
                        'entrance' => $row->entrance,
                        'plate'    => $row->plate_number,
                        'vehicle'  => $row->vehicle_type,
                        'pay'      => $row->payment_method,
                        'total'    => $row->total_price,
                        'time'     => $row->duration_label ?: ($row->booking_type === 'bulanan' ? 'Paket 30 Hari' : 'Reservasi'),
                        'isMine'   => $isMine,
                    ];
                }
            }

            if (Auth::check()) {
                if (Schema::hasTable('favorites')) {
                    $isFavorited = Favorite::where('user_id', Auth::id())
                        ->where('parking_lot_id', $lot['id'])
                        ->exists();
                }
                if (Schema::hasTable('vehicles')) {
                    $v = Vehicle::where('user_id', Auth::id())
                        ->orderByDesc('is_default')
                        ->first();
                    if ($v) {
                        $defaultVehicle = ['plate' => $v->plate_number, 'type' => $v->vehicle_type];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Gracefully fallback if migration hasn't run yet
        }

        return view('parking.detail', [
            'lot'            => $lot,
            'query'          => $query ?: $lot['name'],
            'mode'           => $mode,
            'masuk'          => $masuk,
            'keluar'         => $keluar,
            'dbSlots'        => $dbSlots,
            'demoOccupied'   => self::demoOccupiedSlots($lot['id']),
            'isFavorited'    => $isFavorited,
            'defaultVehicle' => $defaultVehicle,
        ]);
    }

    public function myReservations(): JsonResponse
    {
        if (! Schema::hasTable('reservations')) {
            return response()->json(['reservations' => []]);
        }

        return response()->json([
            'reservations' => $this->fetchUserReservations(),
        ]);
    }

    public function storeReservation(Request $request): JsonResponse
    {
        if (! Schema::hasTable('reservations')) {
            return response()->json([
                'message' => 'Tabel reservations belum dibuat. Jalankan "php artisan migrate" terlebih dahulu.',
            ], 500);
        }

        $validated = $request->validate([
            'parking_lot_id' => 'required|integer',
            'slot_code'      => 'nullable|string|max:16',
            'area'           => 'nullable|string|max:60',
            'booking_type'   => 'nullable|in:reservasi,bulanan',
            'plate_number'   => 'required|string|max:30',
            'vehicle_type'   => 'required|string|max:30',
            'payment_method' => 'required|string|max:40',
            'check_in'       => 'nullable|string',
            'check_out'      => 'nullable|string',
        ]);

        $lots = self::lots();
        $lot  = collect($lots)->firstWhere('id', (int) $validated['parking_lot_id']);
        if (! $lot) {
            return response()->json(['message' => 'Lokasi parkir tidak ditemukan.'], 404);
        }

        $bookingType = $validated['booking_type'] ?? 'reservasi';
        $slotCode    = isset($validated['slot_code']) && trim($validated['slot_code']) !== ''
            ? strtoupper(trim($validated['slot_code']))
            : null;
        $area = $validated['area'] ?? null;

        // Check slot collision or auto-assign free slot
        $activeSlots = Reservation::where('parking_lot_id', $lot['id'])
            ->where('status', 'active')
            ->whereNotNull('slot_code')
            ->pluck('slot_code')
            ->all();

        if ($slotCode !== null) {
            if (in_array($slotCode, $activeSlots, true)) {
                return response()->json([
                    'message' => "Slot {$slotCode} sudah terisi. Silakan pilih slot lain.",
                ], 409);
            }
            if (! $area) {
                $area = str_starts_with($slotCode, 'S-') ? 'Area Parkir Selatan' : 'Area Parkir Utara';
            }
        } else {
            // Auto-assign first free slot for quick bookings from the map page
            $demoOccupied = self::demoOccupiedSlots($lot['id']);
            $taken = array_unique(array_merge($activeSlots, $demoOccupied));
            $candidates = [];
            for ($i = 1; $i <= 20; $i++) {
                $candidates[] = 'U-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            }
            for ($i = 1; $i <= 20; $i++) {
                $candidates[] = 'S-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            }
            foreach ($candidates as $cand) {
                if (! in_array($cand, $taken, true)) {
                    $slotCode = $cand;
                    $area = str_starts_with($cand, 'S-') ? 'Area Parkir Selatan' : 'Area Parkir Utara';
                    break;
                }
            }
        }

        // Parse check-in & check-out timestamps
        $checkIn  = now();
        $checkOut = now()->addHours(2);
        try {
            if (! empty($validated['check_in'])) {
                $checkIn = Carbon::parse($validated['check_in']);
            }
            if (! empty($validated['check_out'])) {
                $checkOut = Carbon::parse($validated['check_out']);
            }
        } catch (\Throwable $e) {
            // keep defaults
        }

        // Server-authoritative tariff calculation
        if ($bookingType === 'bulanan') {
            $parkingFee    = (int) $lot['monthly'];
            $durationLabel = 'Paket 30 Hari';
            $checkOut      = $checkIn->copy()->addDays(30);
        } else {
            $diffMinutes   = $checkIn->diffInMinutes($checkOut, false);
            $hours         = $diffMinutes > 0 ? max(1, (int) ceil($diffMinutes / 60)) : 2;
            $parkingFee    = (int) $lot['hourly'] * $hours;
            $durationLabel = "Untuk {$hours} jam";
        }
        $serviceFee = 2000;
        $totalPrice = $parkingFee + $serviceFee;

        // Generate unique booking code
        do {
            $bookingCode = 'SP-' . random_int(100000, 999999);
        } while (Reservation::where('booking_code', $bookingCode)->exists());

        $reservation = Reservation::create([
            'booking_code'     => $bookingCode,
            'user_id'          => Auth::id(),
            'parking_lot_id'   => $lot['id'],
            'parking_lot_name' => $lot['name'],
            'entrance'         => $lot['entrance'],
            'area'             => $area,
            'slot_code'        => $slotCode,
            'booking_type'     => $bookingType,
            'plate_number'     => strtoupper(trim($validated['plate_number'])),
            'vehicle_type'     => trim($validated['vehicle_type']),
            'payment_method'   => trim($validated['payment_method']),
            'check_in'         => $checkIn,
            'check_out'        => $checkOut,
            'duration_label'   => $durationLabel,
            'parking_fee'      => $parkingFee,
            'service_fee'      => $serviceFee,
            'total_price'      => $totalPrice,
            'status'           => 'active',
        ]);

        return response()->json([
            'ok'          => true,
            'reservation' => [
                'id'       => $reservation->id,
                'code'     => $reservation->booking_code,
                'slot'     => $reservation->slot_code,
                'area'     => $reservation->area,
                'lotId'    => $reservation->parking_lot_id,
                'lotName'  => $reservation->parking_lot_name,
                'entrance' => $reservation->entrance,
                'plate'    => $reservation->plate_number,
                'vehicle'  => $reservation->vehicle_type,
                'pay'      => $reservation->payment_method,
                'total'    => $reservation->total_price,
                'time'     => $reservation->duration_label,
                'status'   => $reservation->status,
                'isMine'   => true,
            ],
        ], 201);
    }

    public function cancelReservation(string $code): JsonResponse
    {
        if (! Schema::hasTable('reservations')) {
            return response()->json(['message' => 'Tabel reservations tidak ditemukan.'], 500);
        }

        $reservation = Reservation::where('booking_code', $code)->first();
        if (! $reservation) {
            return response()->json(['message' => 'Reservasi tidak ditemukan.'], 404);
        }

        if ($reservation->user_id !== null && $reservation->user_id !== Auth::id()) {
            return response()->json(['message' => 'Anda tidak memiliki akses untuk membatalkan reservasi ini.'], 403);
        }

        $reservation->update(['status' => 'cancelled']);

        return response()->json(['ok' => true, 'code' => $code]);
    }

    private function fetchUserReservations(): array
    {
        $query = Reservation::where('status', 'active')->latest()->limit(20);
        if (Auth::check()) {
            $query->where('user_id', Auth::id());
        } else {
            $query->whereNull('user_id');
        }

        return $query->get()->map(fn (Reservation $r) => [
            'id'       => $r->id,
            'code'     => $r->booking_code,
            'slot'     => $r->slot_code,
            'area'     => $r->area,
            'lotId'    => $r->parking_lot_id,
            'lotName'  => $r->parking_lot_name,
            'entrance' => $r->entrance,
            'plate'    => $r->plate_number,
            'vehicle'  => $r->vehicle_type,
            'pay'      => $r->payment_method,
            'total'    => $r->total_price,
            'time'     => $r->duration_label ?: ($r->booking_type === 'bulanan' ? 'Paket 30 Hari' : 'Reservasi'),
            'status'   => $r->status,
        ])->all();
    }

    private static function demoOccupiedSlots(int $lotId): array
    {
        $occupied = [];

        // Distinct deterministic counts per building (Utara: 3..15, Selatan: 2..15)
        $northCount = 3 + ((int) sprintf('%u', crc32("sp-north-count-{$lotId}")) % 13);
        $southCount = 2 + ((int) sprintf('%u', crc32("sp-south-count-{$lotId}")) % 14);

        // Unique scattered positions for Area Utara (U-01..U-20)
        $northNums = range(1, 20);
        usort($northNums, fn (int $a, int $b) =>
            ((int) sprintf('%u', crc32("sp-u-{$lotId}-{$a}")))
            <=> ((int) sprintf('%u', crc32("sp-u-{$lotId}-{$b}")))
        );
        foreach (array_slice($northNums, 0, $northCount) as $num) {
            $occupied[] = 'U-' . str_pad((string) $num, 2, '0', STR_PAD_LEFT);
        }

        // Unique scattered positions for Area Selatan (S-01..S-20)
        $southNums = range(1, 20);
        usort($southNums, fn (int $a, int $b) =>
            ((int) sprintf('%u', crc32("sp-s-{$lotId}-{$a}")))
            <=> ((int) sprintf('%u', crc32("sp-s-{$lotId}-{$b}")))
        );
        foreach (array_slice($southNums, 0, $southCount) as $num) {
            $occupied[] = 'S-' . str_pad((string) $num, 2, '0', STR_PAD_LEFT);
        }

        return $occupied;
    }
}
