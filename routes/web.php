<?php

use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\AtributMarsController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\Admin\kataSambutanController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\KontakController;
use App\Http\Controllers\Admin\PemimpinPKKController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\PengurusPKKController;
use App\Http\Controllers\Admin\pokja1\Anggota1Controller;
use App\Http\Controllers\Admin\pokja1\Konten1Controller;
use App\Http\Controllers\Admin\pokja2\Anggota2Controller;
use App\Http\Controllers\Admin\pokja2\Konten2Controller;
use App\Http\Controllers\Admin\pokja3\Anggota3Controller;
use App\Http\Controllers\Admin\pokja3\Konten3Controller;
use App\Http\Controllers\Admin\pokja4\Anggota4Controller;
use App\Http\Controllers\Admin\pokja4\Konten4Controller;
use App\Http\Controllers\Admin\PoksusController;
use App\Http\Controllers\Admin\ProfilPembinaController;
use App\Http\Controllers\Admin\SekretariatController;
use App\Http\Controllers\Admin\VisiMisiController;
use App\Http\Controllers\Admin\TentangController;
use App\Http\Controllers\Admin\SejarahController;
use App\Http\Controllers\AgendaUmumController;
use App\Http\Controllers\AtributMarsPKKController;
use App\Http\Controllers\BeritaUmumController;
use App\Http\Controllers\DownloadPublicController;
use App\Http\Controllers\KontakPublicController;
use App\Http\Controllers\PembinaController;
use App\Http\Controllers\PemimpinPengurusController;
use App\Http\Controllers\pokja1Controller;
use App\Http\Controllers\pokja2Controller;
use App\Http\Controllers\pokja3Controller;
use App\Http\Controllers\pokja4Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| HALAMAN UMUM
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'home'])->name('umum.index');


//tentang pkk
Route::get('/tentangPKK', [HomeController::class, 'tentang'])->name('tentangPKK');

//sejarah singkat
Route::get('/sejarahSingkat', [HomeController::class, 'sejarahSingkat'])->name('sejarahSingkat');

//sekretariat
Route::get('/sekretariat', [\App\Http\Controllers\SekretariatController::class, 'index'])->name('sekretariat');

//poksus
Route::get('/poksus', [\App\Http\Controllers\PoksusController::class, 'index'])->name('poksus');

//pengurus dan pemimpin
Route::get('/profilKetuaPengurus', [PemimpinPengurusController::class, 'index'])->name('profilKetuaPengurus');
Route::get('/profilKetuaPengurus', [PemimpinPengurusController::class, 'index'])->name('profilKetuaPengurus');

//pembina
Route::get('/profilKetuaPembina', [PembinaController::class, 'pembina'])->name('profilKetuaPembina');

//pokja I
Route::get('/pokja1', [pokja1Controller::class, 'index'])->name('pokja1');

//pokja II
Route::get('/pokja2', [pokja2Controller::class, 'index'])->name('pokja2');

//pokja III
Route::get('/pokja3', [pokja3Controller::class, 'index'])->name('pokja3');

//pokja IV
Route::get('/pokja4', [pokja4Controller::class, 'index'])->name('pokja4');

Route::get('/atributMars', [AtributMarsPKKController::class, 'index'])->name('atributMars');

//visi misi
Route::get('/visi-misi', [HomeController::class, 'visiMisi'])->name('visi-misi');

//berita
Route::get('/berita', [BeritaUmumController::class, 'index'])->name('berita');

//detail berita
Route::get('/berita/detail/{id}', [BeritaUmumController::class, 'show'])->name('berita.show');

//pengumuman
Route::get('/pengumuman', [\App\Http\Controllers\PengumumanController::class, 'pengumuman'])->name('pengumuman');
Route::get('/pengumuman/{prioritas}/{id}', [\App\Http\Controllers\PengumumanController::class, 'detail'])->name('pengumuman.detail');

//Agenda
Route::get('/agenda', [AgendaUmumController::class, 'index'])->name('agendaUmum');

//download
Route::get('/unduh', [DownloadPublicController::class, 'index'])->name('download');

//kontak
Route::get('/kontak', [KontakPublicController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakPublicController::class, 'store'])->name('kontak.store');

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/kata-sambutan', [HomeController::class, 'detailSambutan'])
    ->name('sambutan.detail');

// ADMIN
Route::middleware(['admin.auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    //visi misi
    Route::get('/visi-misi', [VisiMisiController::class, 'index'])->name('admin.visimisi');
    Route::post('/visi-misi', [VisiMisiController::class, 'store'])->name('admin.visimisi.store');
    Route::put('/visi-misi/{id}', [VisiMisiController::class, 'update'])->name('visimisi.update');
    Route::delete('/visi-misi/{id}', [VisiMisiController::class, 'destroy'])->name('visimisi.destroy');

    //tentang pkk
    Route::get('/tentang', [TentangController::class, 'index'])->name('admin.tentang');
    Route::post('/tentang', [TentangController::class, 'store'])->name('admin.tentang.store');
    Route::put('/tentang/{id}', [TentangController::class, 'update'])->name('admin.tentang.update');
    Route::delete('/tentang/{id}', [TentangController::class, 'destroy'])->name('admin.tentang.destroy');

    //sejarah pkk
    Route::get('/sejarah', [SejarahController::class, 'index'])->name('admin.sejarah');
    Route::post('/sejarah', [SejarahController::class, 'store'])->name('admin.sejarah.store');
    Route::put('/sejarah/{id}', [SejarahController::class, 'update'])->name('admin.sejarah.update');
    Route::delete('/sejarah/{id}', [SejarahController::class, 'destroy'])->name('admin.sejarah.destroy');

    //pemimpin pkk
    Route::get('/pemimpin', [PemimpinPKKController::class, 'index'])->name('admin.pemimpin');
    Route::post('/pemimpin', [PemimpinPKKController::class, 'store'])->name('admin.pemimpin.store');

    //pengurus pkk
    Route::get('/pengurus', [PengurusPKKController::class, 'index'])->name('admin.pengurus');
    Route::post('/pengurus', [PengurusPKKController::class, 'store'])->name('admin.pengurus.store');
    Route::put('/pengurus/{id}', [PengurusPKKController::class, 'update'])->name('admin.pengurus.update');
    Route::delete('/pengurus/{id}', [PengurusPKKController::class, 'destroy'])->name('admin.pengurus.destroy');

    //profil pembina pkk
    Route::get('/pembina', [ProfilPembinaController::class, 'index'])->name('admin.pembina');
    Route::post('/pembina', [ProfilPembinaController::class, 'store'])->name('admin.pembina.store');
    Route::put('/pembina/{id}', [ProfilPembinaController::class, 'update'])->name('admin.pembina.update');
    Route::delete('/pembina/{id}', [ProfilPembinaController::class, 'destroy'])->name('admin.pembina.destroy');

    //atribut Mars
    Route::get('/atributMars', [AtributMarsController::class, 'index'])->name('admin.atributMars');
    Route::post('/atributMars', [AtributMarsController::class, 'store'])->name('admin.atributMars.store');
    Route::put('/atributMars/{id}', [AtributMarsController::class, 'update'])->name('admin.atributMars.update');
    Route::delete('/atributMars/{id}', [AtributMarsController::class, 'destroy'])->name('admin.atributMars.destroy');


    //pokja I
    Route::get('/pokja1', [Konten1Controller::class, 'index'])->name('admin.pokja1.konten');
    Route::post('/pokja1', [Konten1Controller::class, 'store'])->name('admin.kontenpokja1.store');
    Route::put('/kontenpokja1/{id}', [Konten1Controller::class, 'update'])->name('admin.kontenpokja1.update');
    Route::delete('/kontenpokja1/{id}', [Konten1Controller::class, 'destroy'])->name('admin.kontenpokja1.destroy');

    Route::get('/pokja1/anggota', [Anggota1Controller::class, 'index'])->name('admin.pokja1.anggota');
    Route::post('/pokja1/anggotapokja1', [Anggota1Controller::class, 'store'])->name('admin.anggotapokja1.store');
    Route::put('/pokja1/anggotapokja1/{id}', [Anggota1Controller::class, 'update'])->name('admin.anggotapokja1.update');
    Route::delete('/pokja1/anggotapokja1/{id}', [Anggota1Controller::class, 'destroy'])->name('admin.anggotapokja1.destroy');

    //pokja II
    Route::get('/pokja2/anggota', [Anggota2Controller::class, 'index'])->name('admin.pokja2.anggota');
    Route::post('/pokja2/anggotapokja2', [Anggota2Controller::class, 'store'])->name('admin.anggotapokja2.store');
    Route::put('/pokja2/anggotapokja2/{id}', [Anggota2Controller::class, 'update'])->name('admin.anggotapokja2.update');
    Route::delete('/pokja2/anggotapokja2/{id}', [Anggota2Controller::class, 'destroy'])->name('admin.anggotapokja2.destroy');

    Route::get('/pokja2', [Konten2Controller::class, 'index'])->name('admin.pokja2.konten');
    Route::post('/pokja2', [Konten2Controller::class, 'store'])->name('admin.kontenpokja2.store');
    Route::put('/kontenpokja2/{id}', [Konten2Controller::class, 'update'])->name('admin.kontenpokja2.update');
    Route::delete('/kontenpokja2/{id}', [Konten2Controller::class, 'destroy'])->name('admin.kontenpokja2.destroy');

    //pokja III
    Route::get('/pokja3', [Konten3Controller::class, 'index'])->name('admin.pokja3.konten');
    Route::post('/pokja3', [Konten3Controller::class, 'store'])->name('admin.kontenpokja3.store');
    Route::put('/kontenpokja3/{id}', [Konten3Controller::class, 'update'])->name('admin.kontenpokja3.update');
    Route::delete('/kontenpokja3/{id}', [Konten3Controller::class, 'destroy'])->name('admin.kontenpokja3.destroy');

    Route::get('/pokja3/anggota', [Anggota3Controller::class, 'index'])->name('admin.pokja3.anggota');
    Route::post('/pokja3/anggotapokja3', [Anggota3Controller::class, 'store'])->name('admin.anggotapokja3.store');
    Route::put('/pokja3/anggotapokja3/{id}', [Anggota3Controller::class, 'update'])->name('admin.anggotapokja3.update');
    Route::delete('/pokja3/anggotapokja3/{id}', [Anggota3Controller::class, 'destroy'])->name('admin.anggotapokja3.destroy');

    //pokja IV
    Route::get('/pokja4', [Konten4Controller::class, 'index'])->name('admin.pokja4.konten');
    Route::post('/pokja4', [Konten4Controller::class, 'store'])->name('admin.kontenpokja4.store');
    Route::put('/kontenpokja4/{id}', [Konten4Controller::class, 'update'])->name('admin.kontenpokja4.update');
    Route::delete('/kontenpokja4/{id}', [Konten4Controller::class, 'destroy'])->name('admin.kontenpokja4.destroy');

    Route::get('/pokja4/anggota', [Anggota4Controller::class, 'index'])->name('admin.pokja4.anggota');
    Route::post('/pokja4/anggotapokja4', [Anggota4Controller::class, 'store'])->name('admin.anggotapokja4.store');
    Route::put('/pokja4/anggotapokja4/{id}', [Anggota4Controller::class, 'update'])->name('admin.anggotapokja4.update');
    Route::delete('/pokja4/anggotapokja4/{id}', [Anggota4Controller::class, 'destroy'])->name('admin.anggotapokja4.destroy');

    //berita
    Route::get('/berita', [BeritaController::class, 'index'])->name('admin.berita');
    Route::post('/berita', [BeritaController::class, 'store'])->name('admin.berita.store');
    Route::put('/berita/{id}', [BeritaController::class, 'update'])->name('admin.berita.update');
    Route::delete('/admin/berita/{id}', [BeritaController::class, 'destroy'])->name('admin.berita.destroy');


    //kategori
    Route::post('/kategori', [KategoriController::class, 'store'])->name('admin.kategori.store');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('admin.kategori.destroy');

    //pengumuman
    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('admin.pengumuman');
    Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('admin.pengumuman.store');
    Route::put('/pengumuman/{pengumuman}', [PengumumanController::class, 'update'])->name('admin.pengumuman.update');
    Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->name('admin.pengumuman.destroy');

    // AGENDA (kalender + detail per tanggal)
    Route::get('/agenda', [AgendaController::class, 'index'])->name('admin.agenda');
    Route::post('/agenda/store', [AgendaController::class, 'store'])->name('admin.agenda.store');
    Route::put('/agenda/{agenda}', [AgendaController::class, 'update'])->name('admin.agenda.update');
    Route::delete('/agenda/{agenda}', [AgendaController::class, 'destroy'])->name('admin.agenda.destroy');

    //sekretariat
    Route::get('/sekretariat', [SekretariatController::class, 'index'])->name('admin.sekretariat');
    Route::post('/sekretariat', [SekretariatController::class, 'store'])->name('admin.sekretariat.store');
    Route::put('/sekretariat/{id}', [SekretariatController::class, 'update'])->name('admin.sekretariat.update');
    Route::delete('/sekretariat/{id}', [SekretariatController::class, 'destroy'])->name('admin.sekretariat.destroy');

    //unduh
    Route::get('/download', [DownloadController::class, 'index'])->name('admin.download');
    Route::post('/download', [DownloadController::class, 'store'])->name('admin.download.store');
    Route::put('/download/{id}', [DownloadController::class, 'update'])->name('admin.download.update');
    Route::delete('/download/{id}', [DownloadController::class, 'destroy'])->name('admin.download.destroy');

    //poksus
    Route::get('/poksus', [PoksusController::class, 'index'])->name('admin.poksus');
    Route::post('/poksus', [PoksusController::class, 'store'])->name('admin.poksus.store');
    Route::put('/poksus/{id}', [PoksusController::class, 'update'])->name('admin.poksus.update');
    Route::delete('/poksus/{id}', [PoksusController::class, 'destroy'])->name('admin.poksus.destroy');

    //kontak
    Route::get('/kontak', [KontakController::class, 'index'])->name('admin.kontak');
    Route::post('/kontak', [KontakController::class, 'store'])->name('admin.kontak.store');
    Route::delete('/kontak/{id}', [KontakController::class, 'destroy'])->name('admin.kontak.destroy');

    //hero section
    Route::get('/hero', [HeroController::class, 'index'])->name('admin.hero');
    Route::post('/hero', [HeroController::class, 'store'])->name('admin.hero.store');
    Route::put('/hero', [HeroController::class, 'update'])->name('admin.hero.update');

    //kata sambutan
    Route::get('/sambutan', [kataSambutanController::class, 'index'])->name('admin.sambutan');
    Route::post('/sambutan', [kataSambutanController::class, 'store'])->name('admin.sambutan.store');
    Route::put('/sambutan', [KataSambutanController::class, 'update'])->name('admin.sambutan.update');
});