<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\AlatInput;
use App\Models\Cuaca;
use App\Models\KeteranganOptional;
use App\Models\KonsultanPengawas;
use App\Models\LapHarian;
use App\Models\Owner;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ScopeWork;
use App\Models\TenagaKerja;
use App\Models\TypeWork;
use App\Models\Material;
use App\Models\MaterialInput;
use App\Models\SowInput;
use App\Models\TenagaKerjaInput;
use App\Models\TworkInput;
use App\Models\Unit;
use App\Models\Dokumentasi;
use App\Models\Prefix;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Format;
use Barryvdh\DomPDF\Facade\Pdf;
// use SebastianBergmann\CodeCoverage\Report\Xml\Project;


class DashboardController extends Controller
{


    public function dashboard()
    {
        // Statistik laporan
        $totalLaporan = LapHarian::count();

        $laporanDraft = LapHarian::where('status', 1)->count();

        $laporanFoto = LapHarian::where('status', 2)->count();

        $totalManpower = LapHarian::sum('jumlah_man_power');

        // Grafik laporan per bulan pada tahun berjalan
        $dataBulanan = LapHarian::selectRaw('MONTH(tanggal) as bulan, COUNT(*) as total')
            ->whereYear('tanggal', now()->year)
            ->groupByRaw('MONTH(tanggal)')
            ->pluck('total', 'bulan');

        $bulan = [
            'Jan',
            'Feb',
            'Mar',
            'Apr',
            'Mei',
            'Jun',
            'Jul',
            'Agu',
            'Sep',
            'Okt',
            'Nov',
            'Des'
        ];

        $grafikLaporan = [];

        for ($i = 1; $i <= 12; $i++) {
            $grafikLaporan[] = $dataBulanan[$i] ?? 0;
        }

        // Laporan terbaru
        $laporanTerbaru = LapHarian::with('pembuat')
            ->latest('tanggal')
            ->take(5)
            ->get();


        $totalCuacaHujan = Cuaca::where('pagi', 2)
            ->orWhere('siang', 2)
            ->orWhere('sore', 2)
            ->count();

        return view('pages.dashboard', compact(
            'totalLaporan',
            'laporanDraft',
            'laporanFoto',
            'totalManpower',
            'bulan',
            'grafikLaporan',
            'totalCuacaHujan',
            'laporanTerbaru'
        ));
    }

    // loginlogout
    public function halamanlogin()
    {

        return view('layouts.login');
    }
    // public function login(Request $request)
    // {
    //     // dd($request->all());
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required|min:6',
    //     ], [
    //         'email.required' => 'Email wajib diisi',
    //         'email.email' => 'Format email tidak valid',
    //         'password.required' => 'Password wajib diisi',
    //         'password.min' => 'Password minimal 6 karakter',
    //     ]);
    //     $credentials = $request->only('email', 'password');
    //     $remember = $request->has('remember');
    //     if (Auth::attempt($credentials, $remember)) {
    //         $request->session()->regenerate();
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Login berhasil',
    //             'redirect' => url('/dashboard') // sesuaikan route tujuan
    //         ]);
    //     }
    //     // Password salah
    //     return response()->json([
    //         'success' => false,
    //         'message' => 'Password salah! Silakan coba lagi.'
    //     ], 401);
    // }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect berdasarkan role
            $redirect = $user->role == 'Admin'
                ? url('/dashboard')
                : url('/admin_lapharian/1');

            return response()->json([
                'success' => true,
                'message' => 'Login berhasil',
                'redirect' => $redirect
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Email atau password salah! Silakan coba lagi.'
        ], 401);
    }
    public function user_logout(Request $request)
    {

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    }
    // akhir login logout
    // project

    public function admin_project()
    {
        $project = Project::get();
        $konsultan_pengawas = KonsultanPengawas::get();
        $konsultan_pengawas2 = KonsultanPengawas::get();
        $owner = Owner::get();
        $owner2 = Owner::get();
        $kontraktor = KonsultanPengawas::get();
        $kontraktor2 = KonsultanPengawas::get();

        return view('pages.project', compact(
            'project',
            'konsultan_pengawas',
            'konsultan_pengawas2',
            'owner',
            'owner2',
            'kontraktor',
            'kontraktor2'
        ));
    }

    public function tambah_project(Request $request)
    {

        DB::beginTransaction();

        try {
            $prefix = Prefix::where('type', 1)->lockForUpdate()->first();
            if (!$prefix) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Prefix untuk Internal Delivery tidak ditemukan'
                ], 500);
            }
            $kode_project = $prefix->prefix . str_pad($prefix->next_number, 3, '0', STR_PAD_LEFT);
            // dd($request->all());    
            $project = Project::create([
                'kode_project' => $kode_project,
                'nama_project' => $request->nama_project,
                'konsultan_pengawas_id' => $request->konsultan_pengawas_id,
                'owner_id' => $request->owner_id,
                'kontraktor_pelaksana_id' => $request->kontraktor_pelaksana_id,
            ]);
            $prefix->increment('next_number');
            DB::commit();
            return response()->json([
                'status' => 1,
                'message' => 'project berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function edit_project(Request $request, $id)
    {

        $partner = Project::find($id);
        $data = [

            'nama_project' => $request->nama_project,
            'konsultan_pengawas_id' => $request->konsultan_pengawas_id,
            'owner_id' => $request->owner_id,
            'kontraktor_pelaksana_id' => $request->kontraktor_pelaksana_id,

        ];

        Project::where('id', $id)->update($data);
        return response()->json([
            'status'  => 1,
            'message' => 'Data project berhasil diupdate'
        ]);
    }
    public function project_destroy(Project $project)
    {
        DB::beginTransaction();

        try {
            // hapus data
            $project->delete();

            DB::commit();

            return response()->json([
                'status'  => 1,
                'message' => 'Data project berhasil dihapus'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // lapharian
    public function admin_lapharian($id)
    {
        // dd($id);
        $project = Project::findOrFail($id);
        $lapharian = LapHarian::where('project_id', $id)->get();
        return view('pages.lapharian.lapharian', compact('lapharian', 'project'));
    }
    public function haltambah_lapharian($id)
    {
        $scope_work = ScopeWork::get();
        $type_work = TypeWork::get();
        $tenaga_kerja = TenagaKerja::get();
        $alat = Alat::get();
        $material = Material::get();
        $unit = Unit::get();
        $project_id = $id;
        return view('pages.lapharian.tambah', compact(
            'scope_work',
            'type_work',
            'tenaga_kerja',
            'alat',
            'material',
            'project_id',
            'unit'
        ));
    }
    public function haledit_lapharian($id)
    {
        $scope_work = ScopeWork::get();
        $type_work = TypeWork::get();
        $tenaga_kerja = TenagaKerja::get();
        $alat = Alat::get();
        $material = Material::get();
        $unit = Unit::get();

        $lap_harian = LapHarian::findOrFail($id);

        $alat_input = AlatInput::where('lap_harian_id', $id)->get();
        $material_input = MaterialInput::where('lap_harian_id', $id)->get();
        $cuaca = Cuaca::where('lap_harian_id', $id)->first();
        $project_id = $lap_harian->project_id;

        return view('pages.lapharian.edit', compact(
            'scope_work',
            'type_work',
            'tenaga_kerja',
            'alat',
            'material',
            'material_input',
            'cuaca',
            'alat_input',
            'lap_harian',
            'project_id',
            'unit'
        ));
    }
    public function getDataEdit($id)
    {
        return response()->json([
            'alat' => Alat::select('id', 'nama')->get(),
            'material' => Material::select('id', 'nama')->get(),
            'unit' => Unit::select('id', 'kode')->get(),
            'alat_input' => AlatInput::where('lap_harian_id', $id)
                ->select('id', 'alat_id', 'unit_id', 'jumlah')
                ->get(),

            'material_input' => MaterialInput::where('lap_harian_id', $id)
                ->select('id', 'material_id', 'unit_id', 'jumlah')
                ->get(),
        ]);
    }
    public function tambah_lapharian(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();

        try {
            // dd($request->all());
            $prefix = Prefix::where('type', 2)->lockForUpdate()->first();
            if (!$prefix) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Prefix untuk Internal Delivery tidak ditemukan'
                ], 500);
            }
            $kode_lap_harian = $prefix->prefix . str_pad($prefix->next_number, 3, '0', STR_PAD_LEFT);
            $lapharian = LapHarian::create([
                'project_id' => $request->project_id,
                'nomor' => $kode_lap_harian,
                'tanggal' => $request->tanggal,
                'jumlah_man_power' => $request->jumlah_man_power,
                'kendala' => $request->kendala,
                'konsultan_pengawas_id' => $request->konsultan_pengawas_id,
                'keterangan' => $request->input('keta'),
                'instruksi_catatan' => $request->input('ic'),
                'status' => 1,
                'created_by' => Auth::id(),
            ]);
            $lapharian_id =  $lapharian->id;
            // sow

            foreach ($request->alat_id as $key => $itemId) {
                AlatInput::create([
                    'lap_harian_id' =>  $lapharian_id,
                    'alat_id'     => $itemId,
                    'unit_id'     => $request->unit_id_alat[$key],
                    'jumlah'     => $request->jumlah_alat[$key]
                ]);
            }
            foreach ($request->material_id as $key => $itemId) {
                MaterialInput::create([
                    'lap_harian_id' =>  $lapharian_id,
                    'material_id'     => $itemId,
                    'unit_id'     => $request->unit_id_material[$key],
                    'jumlah'     => $request->jumlah_material[$key]
                ]);
            }
            $prefix->increment('next_number');
            Cuaca::create([
                'lap_harian_id' =>  $lapharian_id,
                'pagi' => $request->cuaca_pagi,
                'siang' => $request->cuaca_siang,
                'sore' => $request->cuaca_sore
            ]);
            DB::commit();

            return response()->json([
                'status' => 1,
                'message' => 'Laporan harian berhasil ditambahkan',
                'redirect' => route('HalamanAdminlapharian', [
                    'id' => $request->project_id
                ])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    // foto
    public function halfoto_lapharian($id)
    {
        $lap_harian = LapHarian::findorFail($id);
        $foto = Dokumentasi::where('lap_harian_id', $id)->get();
        return view('pages.lapharian.foto', compact('lap_harian', 'foto'));
    }

    // upload foto
    public function upload_foto(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'lap_harian_id' => 'required|exists:lap_harian,id',
            'foto'          => 'required|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $thumbnail = $request->file('foto');
        $thumbnailPath = null;

        try {
            // Ambil nama asli foto
            $originalName = pathinfo(
                $thumbnail->getClientOriginalName(),
                PATHINFO_FILENAME
            );

            // Bersihkan nama file
            $originalName = preg_replace(
                '/[^A-Za-z0-9_-]/',
                '-',
                $originalName
            );

            // Buat nama file unik
            $thumbnailName = uniqid() . '_foto_' . $originalName . '.webp';

            // Folder penyimpanan foto dokumentasi
            $destination = public_path('inputan/dokumentasi/');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            // Inisialisasi Intervention Image
            $manager = new ImageManager(new Driver());

            $image = $manager->decode($thumbnail->getPathname());

            // Resize maksimal 1920 x 1920 px
            $image->scaleDown(
                width: 1920,
                height: 1920
            );

            // Konversi ke WebP kualitas 80
            $encoded = $image->encode(
                new WebpEncoder(quality: 80)
            );

            // Simpan gambar
            $encoded->save($destination . $thumbnailName);

            // Path relatif yang disimpan ke database
            $thumbnailPath = 'inputan/dokumentasi/' . $thumbnailName;

            // Simpan data dokumentasi
            $dokumentasi = Dokumentasi::create([
                'lap_harian_id' => $request->lap_harian_id,
                'foto'          => $thumbnailPath,
            ]);

            $lapharian = LapHarian::where('id', $request->lap_harian_id)->update([
                'status' => 2
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Foto dokumentasi berhasil diunggah.',
                'data' => [
                    'id'            => $dokumentasi->id,
                    'lap_harian_id' => $dokumentasi->lap_harian_id,
                    'foto'          => $dokumentasi->foto,
                    'url'           => asset($dokumentasi->foto),
                ],
            ], 201);
        } catch (\Throwable $e) {
            // Hapus file jika proses penyimpanan gagal
            if ($thumbnailPath && file_exists(public_path($thumbnailPath))) {
                unlink(public_path($thumbnailPath));
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses atau menyimpan foto dokumentasi.',
            ], 500);
        }
    }
    // form upload foto
    public function uploadFotoMandiri(Request $request)
    {
        $request->validate([

            'foto' => 'required|array',
            'foto.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $uploadedFiles = [];

        $destination = public_path('inputan/dokumentasi/');

        // Buat folder jika belum tersedia
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        // Inisialisasi Intervention Image
        $manager = new ImageManager(new Driver());

        DB::beginTransaction();

        try {

            foreach ($request->file('foto') as $file) {

                // Ambil nama asli foto
                $originalName = pathinfo(
                    $file->getClientOriginalName(),
                    PATHINFO_FILENAME
                );

                // Bersihkan nama file
                $originalName = preg_replace(
                    '/[^A-Za-z0-9_-]/',
                    '-',
                    $originalName
                );

                // Buat nama file unik
                $thumbnailName = uniqid() . '_foto_' . $originalName . '.webp';

                // Decode gambar
                $image = $manager->decode($file->getPathname());

                // Resize maksimal 1920 x 1920 px
                $image->scaleDown(
                    width: 1920,
                    height: 1920
                );

                // Konversi ke WebP kualitas 80
                $encoded = $image->encode(
                    new WebpEncoder(quality: 80)
                );

                // Simpan gambar WebP
                $encoded->save($destination . $thumbnailName);

                // Path relatif
                $thumbnailPath = 'inputan/dokumentasi/' . $thumbnailName;

                // Simpan ke database
                $dokumentasi = Dokumentasi::create([
                    'lap_harian_id' => $request->lap_harian_idmnd,
                    'foto' => $thumbnailPath,
                ]);

                $uploadedFiles[] = $dokumentasi;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Foto dokumentasi berhasil diupload!',
                'data' => $uploadedFiles,
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            // Hapus file yang sudah terlanjur tersimpan jika database gagal
            foreach ($uploadedFiles as $item) {
                $path = public_path($item->foto);

                if (file_exists($path)) {
                    unlink($path);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload foto dokumentasi.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function hapus_foto(Dokumentasi $dokumentasi)
    {
        DB::beginTransaction();

        try {
            // hapus data
            $dokumentasi->delete();

            DB::commit();

            return response()->json([
                'status'  => 1,
                'message' => 'Data dokumentasi berhasil dihapus'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function lapharian_destroy(LapHarian $lapharian)
    {
        try {
            DB::transaction(function () use ($lapharian) {

                // Pastikan record utama ditemukan
                if (!$lapharian->exists) {
                    throw new \RuntimeException('Data laporan harian tidak ditemukan.');
                }

                // Hapus data relasi
                $lapharian->alatInputs()->delete();
                $lapharian->materialInputs()->delete();
                $lapharian->cuaca()->delete();

                // Hapus marker dan dokumentasi
                $lapharian->dokumentasi()->get()->each(function ($item) {
                    $item->delete();
                });

                // Hapus data utama
                $deleted = $lapharian->delete();

                if (!$deleted) {
                    throw new \RuntimeException(
                        'Data laporan harian gagal dihapus.'
                    );
                }
            });

            return response()->json([
                'status' => 1,
                'message' => 'Data laporan harian berhasil dihapus.'
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'status' => 0,
                'message' => 'Gagal menghapus data laporan harian.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
    // public function cetak_pdf($id)
    // {
    //     $lap_harian = LapHarian::findOrFail($id);

    //     $alat_input = AlatInput::with(['alat', 'unit'])
    //         ->where('lap_harian_id', $id)
    //         ->get();

    //     $material_input = MaterialInput::with(['material', 'unit'])
    //         ->where('lap_harian_id', $id)
    //         ->get();

    //     $cuaca = Cuaca::where('lap_harian_id', $id)->first();

    //     // Minimal 10 baris atau mengikuti data terbanyak
    //     $totalRows = max(
    //         6,
    //         $alat_input->count(),
    //         $material_input->count()
    //     );

    //     $dokumentasi = Dokumentasi::where('lap_harian_id', $id)->get();

    //     $fotoPerHalaman = $dokumentasi->chunk(2);

    //     $pdf = Pdf::loadView('pdf.laporan-harian-statis', compact(
    //         'lap_harian',
    //         'alat_input',
    //         'material_input',
    //         'cuaca',
    //         'totalRows',
    //         'fotoPerHalaman'
    //     ))->setPaper('a4', 'landscape');

    //     return $pdf->stream('laporan-harian.pdf');
    // }

    // compress


    public function cetak_pdf($id)
    {
        set_time_limit(300);
        ini_set('memory_limit', '512M');

        // 1. Ambil data laporan
        $lap_harian = LapHarian::findOrFail($id);

        $alat_input = AlatInput::with(['alat', 'unit'])
            ->where('lap_harian_id', $id)
            ->get();

        $material_input = MaterialInput::with(['material', 'unit'])
            ->where('lap_harian_id', $id)
            ->get();

        $cuaca = Cuaca::where('lap_harian_id', $id)->first();

        $totalRows = max(
            6,
            $alat_input->count(),
            $material_input->count()
        );

        // 2. Ambil dokumentasi
        $dokumentasi = Dokumentasi::where('lap_harian_id', $id)->get();

        // 3. Kompres foto dan deteksi orientasi
        $dokumentasi = $dokumentasi->map(function ($foto) {

            $path = public_path($foto->foto);

            if (!file_exists($path)) {
                $foto->foto_pdf = null;
                return $foto;
            }

            // Baca gambar satu kali
            $imageData = file_get_contents($path);
            $image = @imagecreatefromstring($imageData);

            if (!$image) {
                $foto->foto_pdf = null;
                return $foto;
            }

            // Deteksi orientasi gambar asli
            $width = imagesx($image);
            $height = imagesy($image);

            $foto->orientasi = ($height > $width)
                ? 'portrait'
                : 'landscape';

            // Resize maksimal 1600 pixel
            $maxWidth = 1600;

            if ($width > $maxWidth) {

                $newWidth = $maxWidth;
                $newHeight = (int) (($height / $width) * $newWidth);

                $resized = imagecreatetruecolor(
                    $newWidth,
                    $newHeight
                );

                $white = imagecolorallocate($resized, 255, 255, 255);
                imagefill($resized, 0, 0, $white);

                imagecopyresampled(
                    $resized,
                    $image,
                    0,
                    0,
                    0,
                    0,
                    $newWidth,
                    $newHeight,
                    $width,
                    $height
                );

                imagedestroy($image);
                $image = $resized;
            }

            // Kompres JPEG kualitas 75
            ob_start();
            imagejpeg($image, null, 75);
            $compressedImage = ob_get_clean();

            imagedestroy($image);

            $foto->foto_pdf = 'data:image/jpeg;base64,' .
                base64_encode($compressedImage);

            return $foto;
        });

        // 4. Pisahkan foto berdasarkan orientasi
        $fotoLandscape = $dokumentasi
            ->filter(
                fn($foto) =>
                $foto->foto_pdf &&
                    $foto->orientasi === 'landscape'
            )
            ->values();

        $fotoPortrait = $dokumentasi
            ->filter(
                fn($foto) =>
                $foto->foto_pdf &&
                    $foto->orientasi === 'portrait'
            )
            ->values();

        // 5. Kelompokkan foto landscape: 2 foto per halaman
        $fotoPerHalaman = $fotoLandscape->chunk(2);

        // 6. Logo perusahaan
        $logoPemberiTugas = 'data:image/png;base64,' .
            base64_encode(file_get_contents(
                public_path('assets/images/logos/mpn2.png')
            ));

        $logoKonsultan = 'data:image/jpeg;base64,' .
            base64_encode(file_get_contents(
                public_path('assets/images/logos/rpnpfix.jpeg')
            ));

        $logoKontraktor = 'data:image/jpeg;base64,' .
            base64_encode(file_get_contents(
                public_path('assets/images/logos/ura.jpeg')
            ));

        // 7. Generate PDF
        $pdf = Pdf::loadView('pdf.laporan-harian-statis', compact(
            'lap_harian',
            'alat_input',
            'material_input',
            'cuaca',
            'totalRows',
            'fotoPerHalaman',
            'fotoPortrait',
            'logoPemberiTugas',
            'logoKonsultan',
            'logoKontraktor'
        ))
            ->setPaper('a4', 'landscape')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'chroot' => public_path(),
                'defaultFont' => 'Arial',
                'dpi' => 96,
            ]);

        return $pdf->stream('laporan-harian.pdf');
    }


    // public function cetak_pdf($id)
    // {
    //     set_time_limit(300);
    //     ini_set('memory_limit', '512M');

    //     $lap_harian = LapHarian::findOrFail($id);

    //     $alat_input = AlatInput::with(['alat', 'unit'])
    //         ->where('lap_harian_id', $id)
    //         ->get();

    //     $material_input = MaterialInput::with(['material', 'unit'])
    //         ->where('lap_harian_id', $id)
    //         ->get();

    //     $cuaca = Cuaca::where('lap_harian_id', $id)->first();

    //     $totalRows = max(
    //         6,
    //         $alat_input->count(),
    //         $material_input->count()
    //     );

    //     $dokumentasi = Dokumentasi::where('lap_harian_id', $id)->get();

    //     $fotoPerHalaman = $dokumentasi->chunk(2);

    //     $pdf = Pdf::loadView('pdf.laporan-harian-statis', compact(
    //         'lap_harian',
    //         'alat_input',
    //         'material_input',
    //         'cuaca',
    //         'totalRows',
    //         'fotoPerHalaman'
    //     ))
    //         ->setPaper('a4', 'landscape')
    //         ->setOptions([
    //             'isHtml5ParserEnabled' => true,
    //             'isRemoteEnabled' => false,
    //             'defaultFont' => 'Arial',
    //             'dpi' => 96,
    //         ]);

    //     return $pdf->stream('laporan-harian.pdf');
    // }


    // public function cetak_pdf($id)
    // {
    //     // Menaikkan batas waktu dan memori PHP
    //     set_time_limit(300);
    //     ini_set('memory_limit', '512M');

    //     $lap_harian = LapHarian::findOrFail($id);

    //     $alat_input = AlatInput::with(['alat', 'unit'])
    //         ->where('lap_harian_id', $id)
    //         ->get();

    //     $material_input = MaterialInput::with(['material', 'unit'])
    //         ->where('lap_harian_id', $id)
    //         ->get();

    //     $cuaca = Cuaca::where('lap_harian_id', $id)->first();

    //     // Minimal 6 baris atau mengikuti data terbanyak
    //     $totalRows = max(
    //         6,
    //         $alat_input->count(),
    //         $material_input->count()
    //     );

    //     $dokumentasi = Dokumentasi::where('lap_harian_id', $id)
    //         ->get();

    //     // Membagi dokumentasi menjadi 2 foto per halaman
    //     $fotoPerHalaman = $dokumentasi->chunk(2);

    //     // Konfigurasi Dompdf
    //     $pdf = Pdf::loadView('pdf.laporan-harian-statis', compact(
    //         'lap_harian',
    //         'alat_input',
    //         'material_input',
    //         'cuaca',
    //         'totalRows',
    //         'fotoPerHalaman'
    //     ))
    //         ->setPaper('a4', 'landscape')
    //         ->setOptions([
    //             'isHtml5ParserEnabled' => true,
    //             'isRemoteEnabled' => false,
    //             'defaultFont' => 'Arial',
    //             'dpi' => 96,
    //         ]);

    //     return $pdf->stream('laporan-harian.pdf');
    // }


    public function actfoto($id)
    {
        $lap_harian = LapHarian::with('project')->findOrFail($id);

        return view('pages.lapharian.actfoto', compact('lap_harian'));
    }


    // edit
    public function Update_lapharian(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([

            'tanggal' => 'required|date',
            'jumlah_man_power' => 'required|integer|min:0',

            // ALAT
            'ak_id' => 'nullable|array',
            'ak_id.*' => 'nullable|integer',
            'alat_id' => 'nullable|array',
            'alat_id.*' => 'required|exists:alat,id',
            'unit_id_alat' => 'nullable|array',
            'unit_id_alat.*' => 'required|exists:unit,id',
            'jumlah_alat' => 'nullable|array',
            'jumlah_alat.*' => 'required|numeric|min:1',

            // MATERIAL
            'mk_id' => 'nullable|array',
            'mk_id.*' => 'nullable|integer',
            'material_id' => 'nullable|array',
            'material_id.*' => 'required|exists:material,id',
            'unit_id_material' => 'nullable|array',
            'unit_id_material.*' => 'required|exists:unit,id',
            'jumlah_material' => 'nullable|array',
            'jumlah_material.*' => 'required|numeric|min:1',

            // CUACA
            // 'cuaca_pagi' => 'required|in:1,2,3',
            // 'cuaca_siang' => 'required|in:1,2,3',
            // 'cuaca_sore' => 'required|in:1,2,3',


            // QUILL
            'ic' => 'nullable|string',
            'keta' => 'nullable|string',
            'kendala' => 'nullable|string',
        ]);

        try {

            DB::transaction(function () use ($request, $id) {

                // =====================================
                // 1. UPDATE LAPORAN UTAMA
                // =====================================

                $lap = LapHarian::findOrFail($id);


                $lap->tanggal = $request->tanggal;
                $lap->jumlah_man_power = $request->jumlah_man_power;

                $lap->instruksi_catatan = $request->ic;
                $lap->keterangan = $request->keta;
                $lap->kendala = $request->kendala;

                $lap->save();


                // =====================================
                // 2. PROSES ALAT (AK)
                // =====================================

                $akIds = $request->input('ak_id', []);
                $alatIds = $request->input('alat_id', []);
                $unitAlat = $request->input('unit_id_alat', []);
                $jumlahAlat = $request->input('jumlah_alat', []);

                $akTerpakai = [];

                foreach ($alatIds as $index => $alatId) {

                    $data = [
                        'alat_id' => $alatId,
                        'unit_id' => $unitAlat[$index],
                        'jumlah' => $jumlahAlat[$index],
                    ];

                    $detailId = $akIds[$index] ?? null;

                    if (!empty($detailId)) {

                        // UPDATE DATA LAMA
                        $this->updateAK($id, $detailId, $data);

                        $akTerpakai[] = $detailId;
                    } else {

                        // CREATE DATA BARU
                        $alatBaru = $this->addUpdateAK($id, $data);

                        $akTerpakai[] = $alatBaru->id;
                    }
                }


                // Hapus data Alat yang sudah dihapus dari form
                AlatInput::where('lap_harian_id', $id)
                    ->whereNotIn('id', $akTerpakai)
                    ->delete();


                // =====================================
                // 3. PROSES MATERIAL (MK)
                // =====================================

                $mkIds = $request->input('mk_id', []);
                $materialIds = $request->input('material_id', []);
                $unitMaterial = $request->input('unit_id_material', []);
                $jumlahMaterial = $request->input('jumlah_material', []);

                $mkTerpakai = [];

                foreach ($materialIds as $index => $materialId) {

                    $data = [
                        'material_id' => $materialId,
                        'unit_id' => $unitMaterial[$index],
                        'jumlah' => $jumlahMaterial[$index],
                    ];

                    $detailId = $mkIds[$index] ?? null;

                    if (!empty($detailId)) {

                        // UPDATE DATA LAMA
                        $this->updateMK($id, $detailId, $data);

                        $mkTerpakai[] = $detailId;
                    } else {

                        // CREATE DATA BARU
                        $materialBaru = $this->addUpdateMK($id, $data);

                        $mkTerpakai[] = $materialBaru->id;
                    }
                }


                // Hapus data Material yang sudah dihapus dari form
                MaterialInput::where('lap_harian_id', $id)
                    ->whereNotIn('id', $mkTerpakai)
                    ->delete();


                // =====================================
                // 4. UPDATE CUACA
                // =====================================

                Cuaca::updateOrCreate(
                    ['lap_harian_id' => $id],
                    [
                        'pagi' => $request->cuaca_pagi,
                        'siang' => $request->cuaca_siang,
                        'sore' => $request->cuaca_sore


                    ]
                );
            });

            return response()->json([
                'status' => 1,
                'message' => 'Laporan harian berhasil diperbarui.',
                'redirect' => url()->previous(),
            ]);
        } catch (\Throwable $e) {

            return response()->json([
                'status' => 0,
                'message' => 'Gagal memperbarui laporan: ' . $e->getMessage(),
            ], 500);
        }
    }


    // =====================================
    // FUNCTION UPDATE ALAT
    // =====================================

    private function updateAK($lapHarianId, $id, $data)
    {
        $alat = AlatInput::where('id', $id)
            ->where('lap_harian_id', $lapHarianId)
            ->firstOrFail();

        $alat->update($data);

        return $alat;
    }


    // =====================================
    // FUNCTION CREATE ALAT
    // =====================================

    private function addUpdateAK($lapHarianId, $data)
    {
        return AlatInput::create(array_merge(
            $data,
            ['lap_harian_id' => $lapHarianId]
        ));
    }


    // =====================================
    // FUNCTION UPDATE MATERIAL
    // =====================================

    private function updateMK($lapHarianId, $id, $data)
    {
        $material = MaterialInput::where('id', $id)
            ->where('lap_harian_id', $lapHarianId)
            ->firstOrFail();

        $material->update($data);

        return $material;
    }


    // =====================================
    // FUNCTION CREATE MATERIAL
    // =====================================

    private function addUpdateMK($lapHarianId, $data)
    {
        return MaterialInput::create(array_merge(
            $data,
            ['lap_harian_id' => $lapHarianId]
        ));
    }

    public function simpanAlat(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required|string|max:255',
        ]);

        $alat = Alat::create([
            'nama' => $request->nama_alat,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data alat berhasil ditambahkan!',
            'id' => $alat->id,
            'nama' => $alat->nama,
        ]);
    }
    public function simpanMaterial(Request $request)
    {
        $request->validate([
            'nama_material' => 'required|string|max:255',
        ]);

        $material = Material::create([
            'nama' => $request->nama_material,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data material berhasil ditambahkan!',
            'id' => $material->id,
            'nama' => $material->nama,
        ]);
    }
    public function dataAlat()
    {
        $alat = Alat::orderBy('nama', 'asc')->get();

        return response()->json($alat);
    }
}
