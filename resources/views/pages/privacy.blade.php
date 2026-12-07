<x-layouts.app>
    <x-slot:title>
        Kebijakan Privasi | UPA Perpustakaan Universitas Siliwangi
    </x-slot:title>

    <x-slot:meta_description>
        Kebijakan Privasi Website UPA Perpustakaan Universitas Siliwangi mengenai pengelolaan informasi, penggunaan layanan, dan perlindungan data pengguna.
    </x-slot:meta_description>

    <x-slot:canonical>
        {{ url('/kebijakan-privasi') }}
    </x-slot:canonical>

    <x-layouts.three-column>
        <div id="privacy-content-wrapper" class="flex flex-col gap-6 md:gap-8">
            
            <!-- Hero Banner -->
            <x-ui.hero 
                title="Kebijakan Privasi" 
                subtitle="Komitmen kami dalam melindungi privasi, data pribadi, dan kenyamanan pengunjung website resmi UPA Perpustakaan Universitas Siliwangi."
                image="assets/tentang/hero.png"
                eyebrow="Ketentuan & Privasi"
            />

            <!-- Kebijakan Privasi -->
            <section aria-labelledby="privacy-heading">
                <x-ui.section-header title="Kebijakan Privasi Pengunjung" />
                <div class="bg-neutral-0 border border-neutral-200 rounded-lg p-6 md:p-8 shadow-sm">
                    <article class="prose prose-neutral max-w-none text-neutral-700 text-sm md:text-base leading-relaxed">
                        <p class="text-xs text-neutral-500 font-semibold mb-6">Terakhir diperbarui: 7 Juli 2026</p>
                        
                        <p>UPA Perpustakaan Universitas Siliwangi ("kami") berkomitmen untuk melindungi privasi seluruh pengunjung website. Dokumen Kebijakan Privasi ini menjelaskan bagaimana informasi dikumpulkan, digunakan, disimpan, dan dilindungi selama Anda menggunakan website resmi UPA Perpustakaan Universitas Siliwangi.</p>
                        <p class="mb-6">Dengan mengakses atau menggunakan website ini, Anda dianggap telah memahami dan menyetujui kebijakan yang dijelaskan pada halaman ini.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">1. Informasi yang Kami Kumpulkan</h3>
                        <p>Website ini tidak mewajibkan pengguna membuat akun untuk mengakses sebagian besar layanan publik.</p>
                        <p>Informasi yang dapat kami kumpulkan meliputi:</p>
                        
                        <h4 class="text-sm md:text-base font-semibold text-neutral-800 mt-4 mb-2">a. Informasi Teknis</h4>
                        <p>Secara otomatis sistem dapat mencatat informasi teknis seperti:</p>
                        <ul class="list-disc pl-5 space-y-1 my-2">
                            <li>alamat IP (Internet Protocol)</li>
                            <li>jenis browser</li>
                            <li>sistem operasi</li>
                            <li>jenis perangkat</li>
                            <li>halaman yang dikunjungi</li>
                            <li>waktu akses</li>
                            <li>sumber rujukan (referrer)</li>
                        </ul>
                        <p class="mb-4">Informasi tersebut digunakan hanya untuk keperluan statistik, keamanan, analisis performa website, dan peningkatan kualitas layanan.</p>

                        <h4 class="text-sm md:text-base font-semibold text-neutral-800 mt-4 mb-2">b. Informasi yang Anda Berikan</h4>
                        <p>Beberapa layanan mungkin meminta informasi tertentu secara sukarela, misalnya:</p>
                        <ul class="list-disc pl-5 space-y-1 my-2">
                            <li>pengisian survei kepuasan</li>
                            <li>formulir kontak</li>
                            <li>formulir layanan tertentu</li>
                            <li>komunikasi melalui email</li>
                        </ul>
                        <p class="mb-6">Jenis data yang diberikan sepenuhnya bergantung pada layanan yang digunakan.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">2. Penggunaan Informasi</h3>
                        <p>Informasi yang dikumpulkan digunakan untuk:</p>
                        <ul class="list-disc pl-5 space-y-1 my-2">
                            <li>menyediakan layanan perpustakaan secara optimal</li>
                            <li>meningkatkan kualitas website</li>
                            <li>melakukan analisis penggunaan website</li>
                            <li>mengembangkan fitur baru</li>
                            <li>menjaga keamanan sistem</li>
                            <li>menangani laporan kesalahan</li>
                            <li>menghasilkan statistik penggunaan secara agregat</li>
                        </ul>
                        <p class="mb-6">Kami tidak menjual ataupun memperdagangkan data pribadi pengguna kepada pihak mana pun.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">3. Cookies</h3>
                        <p>Website ini dapat menggunakan cookies untuk meningkatkan pengalaman pengguna.</p>
                        <p>Cookies digunakan untuk:</p>
                        <ul class="list-disc pl-5 space-y-1 my-2">
                            <li>mengingat preferensi pengguna</li>
                            <li>menjaga sesi administrator</li>
                            <li>meningkatkan performa website</li>
                            <li>membantu analisis penggunaan website</li>
                        </ul>
                        <p class="mb-6">Pengguna dapat menghapus atau menonaktifkan cookies melalui pengaturan browser masing-masing. Namun beberapa fungsi website mungkin tidak berjalan secara optimal apabila cookies dinonaktifkan.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">4. Statistik Pengunjung</h3>
                        <p>Website ini mencatat statistik kunjungan secara anonim untuk keperluan analisis penggunaan website.</p>
                        <p>Statistik tersebut dapat meliputi:</p>
                        <ul class="list-disc pl-5 space-y-1 my-2">
                            <li>jumlah pengunjung</li>
                            <li>halaman yang paling sering dikunjungi</li>
                            <li>waktu kunjungan</li>
                            <li>perangkat yang digunakan</li>
                        </ul>
                        <p class="mb-6">Data statistik tidak digunakan untuk mengidentifikasi identitas pribadi pengunjung.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">5. Integrasi dengan Sistem Lain</h3>
                        <p>Website ini terhubung dengan beberapa layanan dan sistem eksternal, di antaranya:</p>
                        <ul class="list-disc pl-5 space-y-1 my-2">
                            <li>Digilib SLiMS Universitas Siliwangi</li>
                            <li>Repository Universitas Siliwangi</li>
                            <li>SIGITA</li>
                            <li>Database Jurnal Internasional</li>
                            <li>YouTube</li>
                            <li>Instagram</li>
                            <li>TikTok</li>
                        </ul>
                        <p class="mb-6">Saat Anda mengakses layanan tersebut, Anda akan tunduk pada kebijakan privasi masing-masing penyedia layanan.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">6. Pencarian Katalog Buku</h3>
                        <p>Fitur pencarian katalog buku menggunakan data yang berasal dari sistem Digilib Universitas Siliwangi melalui REST API.</p>
                        <p class="mb-6">Website ini hanya menampilkan informasi bibliografi buku dan tidak menyimpan riwayat pencarian pengguna sebagai data pribadi.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">7. Unsil Library Publisher</h3>
                        <p>Halaman Unsil Library Publisher menampilkan koleksi buku yang diterbitkan oleh UNSIL LIBRARY PUBLISHER berdasarkan data yang berasal dari sistem Digilib Universitas Siliwangi.</p>
                        <p class="mb-6">Seluruh informasi bibliografi yang ditampilkan mengikuti data yang tersedia pada sistem sumber.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">8. Teras Unsil</h3>
                        <p>Halaman Teras Unsil menampilkan tulisan dan publikasi civitas akademika Universitas Siliwangi yang telah dipublikasikan pada media massa.</p>
                        <p class="mb-6">Seluruh dokumen, gambar koran, dan tulisan yang dipublikasikan merupakan materi yang telah memperoleh izin untuk ditampilkan melalui website UPA Perpustakaan Universitas Siliwangi.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">9. Tautan ke Website Lain</h3>
                        <p>Website ini dapat memuat tautan menuju website lain.</p>
                        <p>Kami tidak bertanggung jawab terhadap isi maupun kebijakan privasi website pihak ketiga tersebut.</p>
                        <p class="mb-6">Pengguna disarankan membaca kebijakan privasi masing-masing website tujuan sebelum memberikan informasi pribadi.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">10. Keamanan Informasi</h3>
                        <p>Kami berupaya menerapkan langkah-langkah teknis dan administratif yang wajar untuk melindungi data dari:</p>
                        <ul class="list-disc pl-5 space-y-1 my-2">
                            <li>akses tanpa izin</li>
                            <li>perubahan data</li>
                            <li>penyalahgunaan</li>
                            <li>kehilangan data</li>
                        </ul>
                        <p class="mb-6">Meskipun demikian, tidak ada sistem elektronik yang dapat menjamin keamanan secara mutlak.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">11. Penyimpanan Data</h3>
                        <p>Informasi yang dikumpulkan disimpan hanya selama diperlukan untuk:</p>
                        <ul class="list-disc pl-5 space-y-1 my-2">
                            <li>menjalankan layanan</li>
                            <li>memenuhi kebutuhan operasional</li>
                            <li>memenuhi ketentuan hukum yang berlaku</li>
                        </ul>
                        <p class="mb-6">Setelah tidak lagi diperlukan, data akan dihapus atau dianonimkan sesuai kebutuhan.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">12. Hak Pengguna</h3>
                        <p>Pengguna berhak untuk:</p>
                        <ul class="list-disc pl-5 space-y-1 my-2">
                            <li>memperoleh informasi mengenai penggunaan data yang diberikan</li>
                            <li>meminta perbaikan apabila terdapat informasi yang tidak akurat</li>
                            <li>menghubungi kami apabila memiliki pertanyaan mengenai pengelolaan data</li>
                        </ul>
                        <p class="mb-6">Permintaan akan diproses sesuai dengan ketentuan yang berlaku.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">13. Perubahan Kebijakan Privasi</h3>
                        <p>Kebijakan Privasi ini dapat diperbarui sewaktu-waktu apabila terdapat perubahan layanan, fitur, maupun ketentuan hukum.</p>
                        <p>Tanggal pembaruan terakhir selalu dicantumkan pada bagian atas halaman ini.</p>
                        <p class="mb-6">Pengguna disarankan untuk meninjau halaman ini secara berkala.</p>

                        <hr class="my-6 border-neutral-200" />

                        <h3 class="text-base md:text-lg font-bold text-neutral-800 mt-6 mb-3">14. Hubungi Kami</h3>
                        <p>Apabila Anda memiliki pertanyaan mengenai Kebijakan Privasi ini, silakan menghubungi:</p>
                        
                        <p class="font-bold text-[#01483A] mt-4">UPA Perpustakaan Universitas Siliwangi</p>
                        <p class="mt-2">
                            <strong>Alamat:</strong><br>
                            {{ $websiteSettings->address ?? 'Jl. Siliwangi No. 24, Kahuripan, Kecamatan Tawang, Kota Tasikmalaya, Jawa Barat, Indonesia' }}
                        </p>
                        <p class="mt-2">
                            <strong>Email:</strong><br>
                            <a href="mailto:{{ $websiteSettings->email ?? 'perpus@unsil.ac.id' }}" class="text-primary-600 hover:underline">{{ $websiteSettings->email ?? 'perpus@unsil.ac.id' }}</a>
                        </p>
                        <p class="mt-2">
                            <strong>Telepon:</strong><br>
                            {{ $websiteSettings->phone ?? '(0265) 320942' }}
                        </p>
                        <p class="mt-2 mb-4">
                            <strong>Jam Layanan:</strong><br>
                            Mengikuti jam operasional UPA Perpustakaan Universitas Siliwangi sebagaimana tercantum pada website resmi.
                        </p>
                    </article>
                </div>
            </section>
        </div>
    </x-layouts.three-column>
</x-layouts.app>
