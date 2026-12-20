<?php

namespace Database\Seeders;

use App\Models\GameSession;
use App\Models\GameSetting;
use App\Models\Material;
use App\Models\Question;
use App\Models\Stage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pulaucerita.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
            ]
        );

        GameSession::updateOrCreate(
            ['code' => '5A-PAGI'],
            [
                'name' => 'Kelas 5A - Sesi Pagi',
                'description' => 'Sesi uji coba pembelajaran literasi naratif kelas 5A.',
                'is_active' => true,
            ]
        );

        GameSession::updateOrCreate(
            ['code' => '4B-SIANG'],
            [
                'name' => 'Kelas 4B - Sesi Siang',
                'description' => 'Sesi uji coba pembelajaran literasi naratif kelas 4B.',
                'is_active' => true,
            ]
        );

        // Video stimulus sekarang langsung berada di dalam Stage 1 (prolog terpisah nonaktif secara default)
        GameSetting::setValue('prolog_enabled', '0');

        $defaultMaterial = Material::updateOrCreate(
            ['slug' => 'literasi-naratif-cerita-rakyat'],
            [
                'title' => 'Literasi Naratif Cerita Rakyat',
                'description' => 'Memahami judul, tokoh, alur cerita, permasalahan, dan amanat melalui video stimulus dan teks bacaan.',
                'is_active' => true,
                'is_default' => true,
            ]
        );

        $stagesData = [
            [
                'order_number' => 1,
                'title' => 'Stimulus Video Cerita Rakyat',
                'slug' => 'stimulus-video-cerita-rakyat',
                'location_name' => 'Desa Pembuka',
                'icon_emoji' => '🎬',
                'theme_color' => 'emerald',
                'map_x' => 24,
                'map_y' => 66,
                'description' => 'Tonton 1 video animasi cerita rakyat sebagai stimulus sebelum menjawab kuis pemahaman.',
                'material_content' => "### Petunjuk Stage 1 — Simak Video Cerita!\n\nTonton video animasi cerita rakyat di atas dengan saksama. Sebelum mulai kuis, perhatikan hal-hal berikut:\n- **Judul cerita** yang sesuai dengan isi video\n- **Tokoh utama & pendamping** beserta wataknya\n- **Alur cerita** dari awal hingga akhir\n- **Permasalahan (konflik)** yang terjadi\n- **Amanat / pesan moral** yang dapat dipelajari\n\n*Tips:* Saat mengerjakan kuis, kamu tetap bisa menekan tombol **\"Lihat Lagi Video\"** jika ingin mengingat kembali ceritanya!",
                'video_type' => 'none',
                'video_url' => null,
                'question_count' => 5,
                'star_1_min' => 0,
                'star_2_min' => 60,
                'star_3_min' => 85,
                'is_active' => true,
                'questions' => [
                    [
                        'question_text' => 'Setelah menyimak video cerita rakyat, judul yang paling tepat untuk menggambarkan isi kisah tersebut adalah...',
                        'option_a' => 'Judul yang sesuai tokoh utama dan inti peristiwa dalam video',
                        'option_b' => 'Liburan Seru di Kota Besar',
                        'option_c' => 'Cara Merawat Tanaman di Kebun',
                        'option_d' => 'Bermain Sepak Bola di Lapangan',
                        'correct_option' => 'A',
                        'explanation' => 'Judul cerita selalu mencerminkan tokoh utama serta peristiwa inti yang ditampilkan dalam video.',
                    ],
                    [
                        'question_text' => 'Siapakah tokoh utama dalam video cerita rakyat yang kamu tonton? (Sesuaikan soal ini dengan video yang diunggah guru di Admin)',
                        'option_a' => 'Tokoh yang paling sering muncul dan menjadi pusat cerita',
                        'option_b' => 'Tokoh yang tidak pernah disebut dalam video',
                        'option_c' => 'Penonton di luar cerita',
                        'option_d' => 'Pembaca berita televisi',
                        'correct_option' => 'A',
                        'explanation' => 'Tokoh utama adalah tokoh yang paling banyak berperan dari awal hingga akhir cerita.',
                    ],
                    [
                        'question_text' => 'Bagaimana urutan alur cerita yang tepat pada video yang telah ditonton?',
                        'option_a' => 'Pengenalan → Muncul masalah → Penyelesaian',
                        'option_b' => 'Penyelesaian → Pengenalan → Masalah',
                        'option_c' => 'Masalah → Penyelesaian → Pengenalan',
                        'option_d' => 'Amanat → Judul → Daftar pustaka',
                        'correct_option' => 'A',
                        'explanation' => 'Alur cerita naratif yang runtut dimulai dari orientasi (pengenalan), komplikasi (masalah), lalu resolusi (penyelesaian).',
                    ],
                    [
                        'question_text' => 'Permasalahan (konflik) dalam video tersebut muncul ketika...',
                        'option_a' => 'Tokoh menghadapi rintangan atau kejadian sulit dalam cerita',
                        'option_b' => 'Semua tokoh hidup tenang tanpa peristiwa apa pun',
                        'option_c' => 'Video baru menampilkan layar pembuka',
                        'option_d' => 'Cerita sudah ditutup dengan ucapan terima kasih',
                        'correct_option' => 'A',
                        'explanation' => 'Konflik adalah bagian tengah cerita saat tokoh menghadapi masalah yang perlu diselesaikan.',
                    ],
                    [
                        'question_text' => 'Amanat atau pesan moral yang bisa dipetik dari video cerita rakyat tersebut adalah...',
                        'option_a' => 'Selalu meniru sifat baik dan menghindari sikap buruk tokoh',
                        'option_b' => 'Tidak perlu mendengarkan nasihat orang tua',
                        'option_c' => 'Mudah menyerah saat menghadapi kesulitan',
                        'option_d' => 'Bersikap sombong kepada teman',
                        'correct_option' => 'A',
                        'explanation' => 'Amanat berisi nilai kebaikan dan pelajaran hidup yang disampaikan melalui akibat tindakan tokoh.',
                    ],
                    [
                        'question_text' => 'Bagaimana cara mengetahui watak (sifat) seorang tokoh di dalam video?',
                        'option_a' => 'Melihat dari sikap, ucapan, dan tindakannya sepanjang cerita',
                        'option_b' => 'Melihat dari durasi panjang video saja',
                        'option_c' => 'Menebak tanpa menonton video',
                        'option_d' => 'Melihat warna tombol pada layar',
                        'correct_option' => 'A',
                        'explanation' => 'Watak tokoh digambarkan melalui tindakan, dialog, dan responsnya terhadap masalah.',
                    ],
                ],
            ],
            [
                'order_number' => 2,
                'title' => 'Stimulus Bacaan Literasi Naratif',
                'slug' => 'stimulus-bacaan-literasi-naratif',
                'location_name' => 'Hutan Cerita',
                'icon_emoji' => '📖',
                'theme_color' => 'sky',
                'map_x' => 51,
                'map_y' => 44,
                'description' => 'Bacalah teks cerita rakyat/naratif berikut sebagai stimulus sebelum mengerjakan kuis.',
                'material_content' => "### Kisah Raka dan Jembatan Bambu Desa Pelangi\n\nDahulu kala, di kaki perbukitan yang hijau, ada sebuah desa kecil bernama **Desa Pelangi**. Penduduknya hidup rukun dan saling membantu. Di desa itu tinggallah seorang anak kelas 5 bernama **Raka** yang dikenal ramah, jujur, dan pemberani. Setiap pagi, Raka berjalan melewati **jembatan bambu** di atas sungai jernih bersama sahabatnya, **Dina**, untuk pergi ke sekolah.\n\nSuatu sore, hujan turun sangat deras disertai angin kencang. Keesokan paginya, Raka dan Dina terkejut ketika melihat sebagian jembatan bambu rusak dan hanyut terbawa arus sungai. Warga desa yang hendak ke pasar serta anak-anak yang akan bersekolah pun kebingungan dan cemas karena tidak bisa menyeberang.\n\nMelihat keadaan itu, Raka tidak hanya diam. Ia segera mengusulkan kepada Pak RT dan warga agar bergotong royong memperbaiki jembatan menggunakan bambu kuat dari kebun belakang desa. Dina ikut membantu menyiapkan tali dan membawakan air minum bagi para warga yang bekerja. Setelah bekerja sama sejak pagi hingga siang, jembatan baru yang lebih kokoh akhirnya selesai dibangun.\n\nWarga desa bersorak gembira dan berterima kasih atas kepedulian Raka dan Dina. Sejak hari itu, seluruh penduduk Desa Pelangi semakin sadar bahwa masalah seberat apa pun akan terasa ringan jika dihadapi bersama-sama dengan semangat gotong royong.",
                'video_type' => 'none',
                'video_url' => null,
                'question_count' => 5,
                'star_1_min' => 0,
                'star_2_min' => 60,
                'star_3_min' => 85,
                'is_active' => true,
                'questions' => [
                    [
                        'question_text' => 'Apa judul yang paling tepat untuk teks bacaan naratif yang telah kamu baca?',
                        'option_a' => 'Kisah Raka dan Jembatan Bambu Desa Pelangi',
                        'option_b' => 'Liburan Raka ke Pulau Bali',
                        'option_c' => 'Cara Membuat Layang-layang dari Kertas',
                        'option_d' => 'Pasar Malam di Tengah Kota',
                        'correct_option' => 'A',
                        'explanation' => 'Judul tersebut mencerminkan tokoh utama (Raka) dan peristiwa inti (jembatan bambu di Desa Pelangi).',
                    ],
                    [
                        'question_text' => 'Siapakah tokoh utama beserta wataknya dalam cerita tersebut?',
                        'option_a' => 'Raka yang ramah, jujur, pemberani, dan peduli',
                        'option_b' => 'Pak RT yang pemalas dan egois',
                        'option_c' => 'Dina yang mudah marah',
                        'option_d' => 'Seorang pedagang yang sombong',
                        'correct_option' => 'A',
                        'explanation' => 'Paragraf pertama menyebut Raka ramah, jujur, dan pemberani, serta tindakannya menunjukkan kepedulian tinggi.',
                    ],
                    [
                        'question_text' => 'Permasalahan (konflik) utama yang dihadapi warga Desa Pelangi adalah...',
                        'option_a' => 'Jembatan bambu rusak dan hanyut akibat hujan deras dan angin kencang',
                        'option_b' => 'Raka terlambat bangun pagi karena menonton TV',
                        'option_c' => 'Buku pelajaran Dina tertinggal di rumah',
                        'option_d' => 'Tanaman bunga di sekolah layu karena panas',
                        'correct_option' => 'A',
                        'explanation' => 'Paragraf kedua menjelaskan jembatan bambu rusak terbawa arus sehingga warga kesulitan menyeberang.',
                    ],
                    [
                        'question_text' => 'Bagaimana urutan alur cerita "Desa Pelangi" yang paling tepat?',
                        'option_a' => 'Kehidupan rukun desa → Jembatan rusak karena badai → Gotong royong memperbaiki jembatan → Warga hidup lebih kompak',
                        'option_b' => 'Gotong royong membangun jembatan → Hujan deras → Desa baru didirikan',
                        'option_c' => 'Warga bersorak gembira → Jembatan hanyut → Raka pindah sekolah',
                        'option_d' => 'Hujan deras → Cerita selesai tanpa penyelesaian',
                        'correct_option' => 'A',
                        'explanation' => 'Urutan alur mengikuti orientasi, komplikasi, resolusi, dan penutup yang terdapat dalam teks.',
                    ],
                    [
                        'question_text' => 'Bagaimana cara Raka dan warga menyelesaikan permasalahan tersebut?',
                        'option_a' => 'Bergotong royong membangun kembali jembatan menggunakan bambu kuat',
                        'option_b' => 'Membiarkan jembatan tetap rusak dan tidak bersekolah',
                        'option_c' => 'Menyalahkan cuaca dan berdiam diri di rumah',
                        'option_d' => 'Meminta desa lain saja yang membangunnya',
                        'correct_option' => 'A',
                        'explanation' => 'Raka mengusulkan gotong royong dan semua warga bekerja sama hingga jembatan kokoh selesai.',
                    ],
                    [
                        'question_text' => 'Amanat atau pesan moral yang ingin disampaikan cerita tersebut adalah...',
                        'option_a' => 'Masalah berat akan terasa ringan jika diselesaikan dengan gotong royong',
                        'option_b' => 'Kita sebaiknya bekerja sendiri agar lebih terkenal',
                        'option_c' => 'Anak-anak tidak boleh peduli pada lingkungan desa',
                        'option_d' => 'Hujan selalu membawa kesedihan tanpa solusi',
                        'correct_option' => 'A',
                        'explanation' => 'Paragraf terakhir menegaskan pesan gotong royong dan kerja sama dalam menghadapi masalah.',
                    ],
                ],
            ],
            [
                'order_number' => 3,
                'title' => 'Evaluasi Pemahaman Cerita',
                'slug' => 'evaluasi-pemahaman-cerita',
                'location_name' => 'Puncak Istana',
                'icon_emoji' => '🏆',
                'theme_color' => 'violet',
                'map_x' => 76,
                'map_y' => 29,
                'description' => 'Tantangan akhir berupa soal-soal evaluasi seputar judul, tokoh, alur, permasalahan, dan amanat.',
                'material_content' => "### Siap Evaluasi Akhir?\n\nDi pos terakhir ini, kamu akan mengerjakan soal-soal evaluasi untuk menguji pemahamanmu tentang seluruh unsur teks naratif:\n1. **Judul cerita**\n2. **Tokoh dan watak**\n3. **Alur cerita (awal, tengah, akhir)**\n4. **Permasalahan (konflik)**\n5. **Amanat (pesan moral)**\n\nKerjakan dengan tenang, baca setiap soal dengan teliti, dan raih **3 Bintang** serta **Sertifikat Penjelajah Cerita**!",
                'video_type' => 'none',
                'video_url' => null,
                'question_count' => 5,
                'star_1_min' => 0,
                'star_2_min' => 60,
                'star_3_min' => 85,
                'is_active' => true,
                'questions' => [
                    [
                        'question_text' => 'Bagian teks naratif yang memperkenalkan tokoh, latar tempat, dan latar waktu disebut...',
                        'option_a' => 'Orientasi',
                        'option_b' => 'Komplikasi',
                        'option_c' => 'Resolusi',
                        'option_d' => 'Amanat',
                        'correct_option' => 'A',
                        'explanation' => 'Orientasi berada di awal cerita untuk memperkenalkan tokoh, tempat, dan waktu.',
                    ],
                    [
                        'question_text' => 'Kisah Malin Kundang mengajarkan kita bahwa kita harus selalu hormat kepada orang tua. Pernyataan tersebut merupakan contoh dari...',
                        'option_a' => 'Amanat cerita',
                        'option_b' => 'Latar tempat',
                        'option_c' => 'Judul cerita',
                        'option_d' => 'Permasalahan cerita',
                        'correct_option' => 'A',
                        'explanation' => 'Amanat adalah pesan moral atau pelajaran kebaikan yang diambil dari sebuah cerita.',
                    ],
                    [
                        'question_text' => 'Kata hubung seperti "akhirnya" dan "sejak saat itu" umumnya muncul pada bagian alur...',
                        'option_a' => 'Akhir cerita (resolusi)',
                        'option_b' => 'Pengenalan awal (orientasi)',
                        'option_c' => 'Judul cerita',
                        'option_d' => 'Daftar isi',
                        'correct_option' => 'A',
                        'explanation' => 'Kata tersebut biasanya menandai penyelesaian masalah dan akhir cerita.',
                    ],
                    [
                        'question_text' => 'Mengapa judul cerita perlu dibuat singkat dan sesuai isi?',
                        'option_a' => 'Agar pembaca langsung memahami gambaran inti cerita',
                        'option_b' => 'Agar cerita menjadi lebih panjang dan membingungkan',
                        'option_c' => 'Agar tokoh utama tidak perlu muncul',
                        'option_d' => 'Agar tidak ada amanat dalam cerita',
                        'correct_option' => 'A',
                        'explanation' => 'Judul yang baik menarik perhatian sekaligus mewakili pokok cerita secara ringkas.',
                    ],
                    [
                        'question_text' => 'Perbedaan utama antara komplikasi dan resolusi dalam alur cerita adalah...',
                        'option_a' => 'Komplikasi memunculkan masalah, sedangkan resolusi menyelesaikan masalah',
                        'option_b' => 'Komplikasi berisi judul, sedangkan resolusi berisi nama pengarang',
                        'option_c' => 'Keduanya sama-sama terletak di daftar pustaka',
                        'option_d' => 'Resolusi selalu muncul sebelum tokoh diperkenalkan',
                        'correct_option' => 'A',
                        'explanation' => 'Komplikasi menghadirkan konflik/masalah, lalu resolusi memberikan jalan keluarnya.',
                    ],
                    [
                        'question_text' => 'Dalam cerita rakyat, tokoh yang berwatak jujur, ramah, dan suka menolong biasanya disebut tokoh...',
                        'option_a' => 'Protagonis (tokoh berwatak baik)',
                        'option_b' => 'Antagonis (tokoh penentang/jahat)',
                        'option_c' => 'Latar waktu',
                        'option_d' => 'Alur mundur',
                        'correct_option' => 'A',
                        'explanation' => 'Protagonis adalah tokoh utama yang umumnya memiliki sifat baik dan patut diteladani.',
                    ],
                ],
            ],
        ];

        $newSlugs = array_column($stagesData, 'slug');
        Stage::whereNotIn('slug', $newSlugs)
            ->doesntHave('attempts')
            ->delete();

        foreach ($stagesData as $stageData) {
            $questions = $stageData['questions'];
            unset($stageData['questions']);

            $stage = Stage::updateOrCreate(
                ['slug' => $stageData['slug']],
                array_merge($stageData, ['material_id' => $defaultMaterial->id])
            );

            if ($stage->questions()->count() === 0) {
                foreach ($questions as $q) {
                    Question::create(array_merge($q, [
                        'stage_id' => $stage->id,
                        'video_type' => 'none',
                        'is_active' => true,
                    ]));
                }
            }
        }
    }
}
