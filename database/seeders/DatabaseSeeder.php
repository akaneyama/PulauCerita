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
                'name' => 'Admin Guru PGSD',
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

        // Video stimulus langsung berada di dalam Stage 1 (prolog terpisah nonaktif secara default)
        GameSetting::setValue('prolog_enabled', '0');

        $defaultMaterial = Material::updateOrCreate(
            ['slug' => 'literasi-naratif-cerita-rakyat'],
            [
                'title' => 'Literasi Naratif Cerita Rakyat',
                'description' => 'Memahami cerita rakyat Sangkuriang, Danau Toba, serta struktur teks naratif dan teks informatif.',
                'is_active' => true,
                'is_default' => true,
            ]
        );

        $bacaanA = "Bacaan A: Teks Naratif\n(1) Dodi adalah siswa kelas IV yang tinggal di sebuah desa. Setiap pagi ia bersepeda ke sekolah dengan sepeda biru kesayangannya.\n(2) Suatu pagi, ban sepeda Dodi tiba-tiba bocor di tengah jalan. Bel sekolah hampir berbunyi, sedangkan jalan menuju sekolah masih jauh.\n(3) Untunglah Pak Rahmat, tukang tambal ban, melihatnya dan segera menambal ban itu. Dodi tiba di sekolah tepat waktu dan mengucapkan terima kasih.";

        $bacaanB = "Bacaan B: Teks Informatif — Lebah Madu\n(1) Lebah madu adalah serangga yang dapat menghasilkan madu. Lebah madu hidup berkelompok di dalam sarang yang disebut koloni.\n(2) Dalam satu koloni terdapat lebah ratu, lebah pekerja, dan lebah jantan. Lebah ratu bertugas bertelur, lebah pekerja mencari nektar dan menjaga sarang, sedangkan lebah jantan membuahi ratu. Nektar dari bunga diolah menjadi madu.\n(3) Dengan demikian, lebah madu bermanfaat bagi manusia karena menghasilkan madu dan membantu penyerbukan bunga. Oleh karena itu, kita perlu menjaga kelestarian lebah.";

        $stagesData = [
            [
                'order_number' => 1,
                'title' => 'Video Cerita Rakyat Sangkuriang',
                'slug' => 'stimulus-video-cerita-rakyat',
                'location_name' => 'Desa Pembuka',
                'icon_emoji' => '🎬',
                'theme_color' => 'emerald',
                'map_x' => 24,
                'map_y' => 66,
                'description' => 'Tonton video cerita rakyat Sangkuriang sebagai stimulus sebelum menjawab 5 soal pemahaman.',
                'material_content' => "### Petunjuk Stage 1 — Simak Video Sangkuriang!\n\nTonton video cerita rakyat **Sangkuriang** dengan saksama. Perhatikan:\n- **Sifat dan tindakan tokoh** (Sangkuriang, Dayang Sumbi, dan Si Tumang)\n- **Peristiwa penting** yang mengubah alur cerita\n- **Maksud tokoh** di balik syarat yang diberikan\n- **Asal-usul tempat** yang dijelaskan oleh cerita\n- **Pelajaran atau pesan moral** yang dapat dipetik\n\n*Tips:* Saat mengerjakan kuis, kamu tetap bisa menekan tombol **\"Lihat Lagi Video Stimulus\"** kapan saja!",
                'video_type' => 'none',
                'video_url' => null,
                'question_count' => 5,
                'star_1_min' => 0,
                'star_2_min' => 60,
                'star_3_min' => 85,
                'is_active' => true,
                'questions' => [
                    [
                        'question_text' => 'Sangkuriang membunuh Si Tumang demi memenuhi permintaan ibunya. Sifat Sangkuriang yang paling tepat digambarkan oleh tindakan tersebut adalah ...',
                        'option_a' => 'penakut dan mudah menyerah',
                        'option_b' => 'patuh kepada ibu, tetapi kurang berpikir panjang',
                        'option_c' => 'pemalas dan suka menunda pekerjaan',
                        'option_d' => 'pelupa dan tidak peduli pada ibunya',
                        'correct_option' => 'B',
                        'explanation' => 'Sangkuriang ingin menuruti permintaan ibunya, tetapi ia langsung membunuh Si Tumang tanpa berpikir panjang tentang akibat perbuatannya.',
                    ],
                    [
                        'question_text' => 'Dayang Sumbi mengenali Sangkuriang dewasa dari bekas luka di kepalanya. Dampak peristiwa ini terhadap jalan cerita adalah ...',
                        'option_a' => 'Dayang Sumbi menerima lamaran Sangkuriang dengan gembira',
                        'option_b' => 'Sangkuriang kembali menjadi anak kecil dan tinggal bersama ibunya',
                        'option_c' => 'Dayang Sumbi sadar bahwa lamaran itu tidak boleh diterima dan mencari akal untuk menggagalkannya',
                        'option_d' => 'Sangkuriang memutuskan untuk berburu kembali di hutan',
                        'correct_option' => 'C',
                        'explanation' => 'Setelah tahu pemuda itu adalah anaknya sendiri, Dayang Sumbi menyadari lamaran tidak boleh diterima dan menyusun syarat berat untuk menggagalkannya.',
                    ],
                    [
                        'question_text' => 'Dayang Sumbi meminta Sangkuriang membendung Sungai Citarum dan membuat perahu dalam satu malam. Maksud sebenarnya dari syarat tersebut adalah ...',
                        'option_a' => 'menggagalkan lamaran dengan syarat yang mustahil tanpa menolak secara terang-terangan',
                        'option_b' => 'menguji kekuatan Sangkuriang agar pantas menjadi raja di daerah itu',
                        'option_c' => 'meminta bantuan Sangkuriang untuk menyelesaikan pekerjaan di desa',
                        'option_d' => 'menghukum Sangkuriang karena ia gagal mendapatkan hati rusa',
                        'correct_option' => 'A',
                        'explanation' => 'Syarat yang sangat berat dalam satu malam diberikan agar lamaran Sangkuriang gagal dengan sendirinya tanpa penolakan langsung.',
                    ],
                    [
                        'question_text' => 'Cerita Sangkuriang menjelaskan terbentuknya sebuah tempat. Tempat dan bagian cerita yang menjelaskannya adalah ...',
                        'option_a' => 'Sungai Citarum, ketika Sangkuriang membendung sungai',
                        'option_b' => 'hutan tempat berburu, ketika Si Tumang dibunuh',
                        'option_c' => 'kampung Dayang Sumbi, ketika ia menenun kain',
                        'option_d' => 'Gunung Tangkuban Parahu, ketika perahu yang ditendang Sangkuriang tertelungkup',
                        'correct_option' => 'D',
                        'explanation' => 'Perahu yang ditendang Sangkuriang hingga terbalik (tertelungkup) dipercaya membentuk Gunung Tangkuban Parahu.',
                    ],
                    [
                        'question_text' => 'Pernyataan yang paling kuat didukung oleh isi cerita adalah ...',
                        'option_a' => 'anak yang pandai berburu akan selalu dihormati orang tuanya',
                        'option_b' => 'amarah yang tidak dikendalikan membawa akibat buruk, seperti saat Dayang Sumbi memukul Sangkuriang dan Sangkuriang menendang perahu',
                        'option_c' => 'pekerjaan yang dikerjakan pada malam hari pasti selesai tepat waktu',
                        'option_d' => 'orang yang pergi merantau pasti kembali menjadi orang kaya',
                        'correct_option' => 'B',
                        'explanation' => 'Emosi yang tidak terkendali terlihat menimbulkan masalah besar, baik saat Dayang Sumbi memukul Sangkuriang maupun saat Sangkuriang marah menendang perahu.',
                    ],
                ],
            ],
            [
                'order_number' => 2,
                'title' => 'Cerita Rakyat Danau Toba',
                'slug' => 'stimulus-bacaan-literasi-naratif',
                'location_name' => 'Hutan Cerita',
                'icon_emoji' => '📖',
                'theme_color' => 'sky',
                'map_x' => 51,
                'map_y' => 44,
                'description' => 'Bacalah cerita rakyat Danau Toba dengan saksama sebagai stimulus sebelum menjawab 5 soal.',
                'material_content' => "### Cerita Rakyat: Asal-Usul Danau Toba\n\nDahulu kala di Sumatra Utara, hiduplah seorang petani muda bernama **Toba**. Suatu hari ia memancing di sungai dan mendapatkan seekor ikan mas besar yang berkilau. Sesampainya di rumah, ikan itu berubah menjadi seorang perempuan cantik. Perempuan itu bersedia menikah dengan Toba dengan satu **janji rahasia**: Toba tidak boleh pernah mengungkit asal-usul istrinya sebagai seekor ikan kepada siapa pun.\n\nToba menyetujui janji itu. Mereka hidup bahagia dan dikaruniai seorang anak laki-laki bernama **Samosir**. Namun, Samosir tumbuh menjadi anak yang agak nakal dan gemar bermain.\n\nSuatu siang, ibu Samosir menyuruhnya mengantarkan bekal makan siang untuk ayahnya di ladang. Di tengah jalan, Samosir merasa sangat lapar sehingga ia memakan hampir seluruh bekal ayahnya dan hanya menyisakan sedikit. Setibanya di ladang, Toba yang sudah kelelahan dan lapar sangat marah. **Tanpa berpikir panjang, Toba membentak Samosir** dan menyebutnya sebagai \"anak ikan\"!\n\nSamosir menangis sedih dan pulang mengadu kepada ibunya. Mendengar janji Toba telah dilanggar, sang ibu sangat sedih dan kecewa. Seketika langit berubah gelap, hujan turun sangat deras disertai petir, dan air sungai meluap membanjiri seluruh lembah. Genangan air yang sangat luas itu kini dikenal sebagai **Danau Toba**, sementara pulau kecil di tengahnya disebut **Pulau Samosir**.",
                'video_type' => 'none',
                'video_url' => null,
                'question_count' => 5,
                'star_1_min' => 0,
                'star_2_min' => 60,
                'star_3_min' => 85,
                'is_active' => true,
                'questions' => [
                    [
                        'question_text' => 'Urutan sebab-akibat yang paling tepat sehingga terbentuk Danau Toba adalah ...',
                        'option_a' => 'Samosir memakan bekal ayahnya, Toba membentak “anak ikan”, janji kepada istrinya dilanggar, lalu hujan deras dan banjir terjadi',
                        'option_b' => 'Toba memancing ikan mas, istrinya meminta Samosir pergi, Toba membentak anaknya, lalu hujan deras turun',
                        'option_c' => 'hujan deras turun, Toba membentak Samosir, janji dilanggar, lalu Samosir memakan bekal ayahnya',
                        'option_d' => 'Toba menikahi perempuan itu, Samosir menangis, hujan deras turun, lalu Toba membentak anaknya',
                        'correct_option' => 'A',
                        'explanation' => 'Rangkaian sebab-akibat yang benar: bekal dimakan → Toba marah dan membentak “anak ikan” → janji rahasia dilanggar → turun hujan deras hingga banjir membentuk Danau Toba.',
                    ],
                    [
                        'question_text' => 'Kalimat “Tanpa berpikir panjang, Toba membentak Samosir” menunjukkan bahwa Toba ...',
                        'option_a' => 'sengaja ingin membuat Samosir pergi dari rumah',
                        'option_b' => 'sudah lama berencana melanggar janji kepada istrinya',
                        'option_c' => 'bertindak menuruti emosi tanpa memikirkan akibat dari ucapannya',
                        'option_d' => 'berniat menyembunyikan asal-usul istrinya',
                        'correct_option' => 'C',
                        'explanation' => 'Ungkapan “tanpa berpikir panjang” menandakan Toba dikuasai emosi sesaat hingga lupa memikirkan dampak ucapannya.',
                    ],
                    [
                        'question_text' => 'Toba sangat marah karena makanan yang dibawa Samosir telah habis. Penilaian yang paling tepat terhadap tindakan Toba adalah ...',
                        'option_a' => 'tepat, karena anak memang harus selalu dimarahi',
                        'option_b' => 'tepat, karena janji kepada istri tidak lagi penting',
                        'option_c' => 'salah, karena Samosir tidak melakukan kesalahan apa pun',
                        'option_d' => 'kekesalannya dapat dimengerti, tetapi ucapannya salah karena melanggar janji dan menyakiti hati istri serta anaknya',
                        'correct_option' => 'D',
                        'explanation' => 'Wajar bila Toba kesal saat lapar dan bekalnya habis, namun membentak “anak ikan” tetap keliru karena melanggar janji dan melukai perasaan keluarga.',
                    ],
                    [
                        'question_text' => 'Persamaan cerita Sangkuriang dan Danau Toba adalah ...',
                        'option_a' => 'kedua tokoh utamanya ingin menjadi raja',
                        'option_b' => 'keduanya menunjukkan bahwa kemarahan berakibat besar dan menjelaskan asal-usul sebuah tempat',
                        'option_c' => 'keduanya berlatar di tepi laut dan berakhir bahagia',
                        'option_d' => 'kedua tokoh utamanya berhasil menyelesaikan tugas yang sangat berat',
                        'correct_option' => 'B',
                        'explanation' => 'Baik Sangkuriang maupun Danau Toba memperlihatkan akibat buruk dari kemarahan sekaligus menjelaskan asal-usul tempat (Gunung Tangkuban Parahu dan Danau Toba).',
                    ],
                    [
                        'question_text' => 'Jika kamu menjadi Toba, tindakan paling bijak setelah mengetahui makanannya habis adalah ...',
                        'option_a' => 'meninggalkan keluarga dan tinggal sendirian',
                        'option_b' => 'membiarkan anaknya mengambil makanan tanpa batas',
                        'option_c' => 'menahan amarah, bertanya baik-baik kepada Samosir, dan tetap menjaga janji kepada istrinya',
                        'option_d' => 'menyuruh istrinya kembali menjadi ikan',
                        'correct_option' => 'C',
                        'explanation' => 'Menahan amarah dan berbicara baik-baik sekaligus menepati janji merupakan sikap paling bijak untuk menyelesaikan masalah keluarga.',
                    ],
                ],
            ],
            [
                'order_number' => 3,
                'title' => 'Teks Naratif & Teks Informatif',
                'slug' => 'evaluasi-pemahaman-cerita',
                'location_name' => 'Puncak Istana',
                'icon_emoji' => '🏆',
                'theme_color' => 'violet',
                'map_x' => 76,
                'map_y' => 29,
                'description' => 'Bedakan dan analisis struktur Teks Naratif (Dodi) serta Teks Informatif (Lebah Madu).',
                'material_content' => "### Mengenal Teks Naratif & Teks Informatif\n\n- **Teks Naratif** berisi cerita dengan tokoh, latar, masalah (**komplikasi**), dan penyelesaian (**resolusi**).\n- **Teks Informatif** memberikan **informasi dan fakta** tentang suatu topik, dengan struktur: **pengenalan umum → rincian informasi → penutup/kesimpulan**.\n\nBacalah **Bacaan A** dan **Bacaan B** pada setiap soal dengan teliti!",
                'video_type' => 'none',
                'video_url' => null,
                'question_count' => 5,
                'star_1_min' => 0,
                'star_2_min' => 60,
                'star_3_min' => 85,
                'is_active' => true,
                'questions' => [
                    [
                        'narrative_text' => $bacaanA,
                        'question_text' => 'Bagian komplikasi (masalah) pada cerita tersebut terdapat pada ...',
                        'option_a' => 'paragraf 1, karena memperkenalkan tokoh dan latar',
                        'option_b' => 'paragraf 2, karena memuat masalah yang dihadapi tokoh',
                        'option_c' => 'paragraf 3, karena memuat akhir cerita',
                        'option_d' => 'seluruh paragraf, karena semuanya menceritakan Dodi',
                        'correct_option' => 'B',
                        'explanation' => 'Paragraf 2 menceritakan ban sepeda Dodi yang bocor saat bel sekolah hampir berbunyi — itulah masalah (komplikasi) dalam cerita.',
                    ],
                    [
                        'narrative_text' => $bacaanA,
                        'question_text' => 'Paragraf 3 disebut resolusi karena ...',
                        'option_a' => 'memperkenalkan tokoh dan tempat kejadian',
                        'option_b' => 'menunjukkan masalah mulai muncul',
                        'option_c' => 'menjelaskan perasaan tokoh sebelum berangkat',
                        'option_d' => 'memuat penyelesaian dari masalah yang dialami tokoh',
                        'correct_option' => 'D',
                        'explanation' => 'Resolusi adalah bagian penyelesaian masalah. Di paragraf 3, ban sepeda ditambal Pak Rahmat sehingga Dodi bisa tiba tepat waktu.',
                    ],
                    [
                        'narrative_text' => $bacaanB,
                        'question_text' => 'Teks “Lebah Madu” termasuk teks informatif karena ...',
                        'option_a' => 'berisi tokoh, latar, dan konflik',
                        'option_b' => 'mengajak pembaca untuk membeli madu',
                        'option_c' => 'memberikan informasi dan fakta tentang lebah madu',
                        'option_d' => 'menyampaikan perasaan penulis terhadap lebah',
                        'correct_option' => 'C',
                        'explanation' => 'Teks informatif bertujuan menyampaikan pengetahuan dan fakta nyata, seperti jenis lebah, tugasnya, dan manfaat madu.',
                    ],
                    [
                        'narrative_text' => $bacaanB,
                        'question_text' => 'Paragraf 1 merupakan bagian ...',
                        'option_a' => 'pengenalan, yang memperkenalkan topik secara umum',
                        'option_b' => 'rincian informasi tentang tugas setiap lebah',
                        'option_c' => 'penutup, yang menyimpulkan isi teks',
                        'option_d' => 'judul teks',
                        'correct_option' => 'A',
                        'explanation' => 'Paragraf 1 memperkenalkan topik secara umum: apa itu lebah madu dan bagaimana ia hidup berkelompok (koloni).',
                    ],
                    [
                        'narrative_text' => $bacaanB,
                        'question_text' => 'Susunan struktur teks “Lebah Madu” yang benar adalah ...',
                        'option_a' => 'penutup, rincian informasi, pengenalan',
                        'option_b' => 'pengenalan, rincian informasi, penutup',
                        'option_c' => 'rincian informasi, pengenalan, penutup',
                        'option_d' => 'pengenalan, penutup, rincian informasi',
                        'correct_option' => 'B',
                        'explanation' => 'Paragraf 1 berisi pengenalan umum, paragraf 2 berisi rincian tugas lebah dalam koloni, dan paragraf 3 berisi penutup/kesimpulan.',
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
