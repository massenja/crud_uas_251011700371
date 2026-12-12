<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Menu;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class FilmController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'films' => Film::orderBy('judul')->get(),
        ]);
    }

    public function catalog(): View
    {
        return view('catalog', [
            'films' => Film::orderBy('judul')->get(),
        ]);
    }

    public function snackCatalog(): View
    {
        return view('snacks', [
            'menus' => Menu::orderBy('nama_menu')->get(),
        ]);
    }

    public function show(Film $film): View
    {
        return view('films.show', compact('film'));
    }

    public function orderFilm(int $id): View
    {
        $film = Film::findOrFail($id);

        $cinemas = [
            'Jakarta Pusat' => ['Cine man Grand Indonesia'],
            'Jakarta Selatan' => ['Cine man Blok M', 'Cine man Pondok Indah'],
            'Jakarta Barat' => ['Cine man Central Park', 'Cine man Puri Indah'],
            'Jakarta Timur' => ['Cine man AEON Jakarta Garden City'],
            'Jakarta Utara' => ['Cine man Kelapa Gading'],
            'Bogor' => ['Cine man Botani Square'],
            'Depok' => ['Cine man Margo City'],
            'Tangerang' => ['Cine man Tangcity Mall'],
            'Tangerang Selatan' => ['Cine man Bintaro Jaya Xchange'],
            'Bekasi' => ['Cine man Summarecon Mall Bekasi'],
        ];

        return view('order.film', compact('film', 'cinemas'));
    }

    public function orderMenu(int $id): View
    {
        $menu = Menu::findOrFail($id);

        return view('order.menu', compact('menu'));
    }

    public function login(): View
    {
        return view('login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', $credentials['username'])->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['username' => 'Username atau password tidak sesuai.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();
        $request->session()->put('admin_login', true);
        $request->session()->put('admin_username', $user->username);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function dashboard(): View|RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        return view('admin.dashboard', [
            'filmCount' => Film::count(),
            'menuCount' => Menu::count(),
        ]);
    }

    public function index(): View|RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        return view('admin.catalog.index', [
            'items' => Film::orderByDesc('id_film')->get(),
            'kind' => 'film',
            'title' => 'Data Film',
        ]);
    }

    public function create(): View|RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        return view('admin.catalog.form', [
            'item' => null,
            'kind' => 'film',
            'title' => 'Tambah Film',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        $data = $request->validate([
            'gambar' => ['required', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:2048'],
            'judul' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:100'],
            'sutradara' => ['required', 'string', 'max:255'],
            'tahun_rilis' => ['required', 'integer', 'min:1888', 'max:'.now()->year],
        ]);

        $file = $request->file('gambar');
        $namaFile = time().'_'.$file->getClientOriginalName();
        $folder = public_path('uploads/films');
        $this->ensureUploadDirectory($folder);
        $file->move($folder, $namaFile);
        $data['gambar'] = $namaFile;

        Film::create($data);

        return redirect()->route('admin.films.index')->with('success', 'Film berhasil ditambahkan.');
    }

    public function edit(Film $film): View|RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        return view('admin.catalog.form', [
            'item' => $film,
            'kind' => 'film',
            'title' => 'Edit Film',
        ]);
    }

    public function update(Request $request, Film $film): RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        $data = $request->validate([
            'gambar' => ['nullable', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:2048'],
            'judul' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:100'],
            'sutradara' => ['required', 'string', 'max:255'],
            'tahun_rilis' => ['required', 'integer', 'min:1888', 'max:'.now()->year],
        ]);

        unset($data['gambar']);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time().'_'.$file->getClientOriginalName();
            $folder = public_path('uploads/films');
            $this->ensureUploadDirectory($folder);
            $file->move($folder, $namaFile);
            if ($namaFile !== $film->gambar) {
                $this->deleteImage($folder.DIRECTORY_SEPARATOR.$film->gambar);
            }
            $data['gambar'] = $namaFile;
        }

        $film->update($data);

        return redirect()->route('admin.films.index')->with('success', 'Data film berhasil diperbarui.');
    }

    public function destroy(Film $film): RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        $this->deleteImage(public_path('uploads/films'.DIRECTORY_SEPARATOR.$film->gambar));
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', 'Film berhasil dihapus.');
    }

    public function menuIndex(): View|RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        return view('admin.catalog.index', [
            'items' => Menu::orderByDesc('id_menu')->get(),
            'kind' => 'menu',
            'title' => 'Data Makanan & Minuman',
        ]);
    }

    public function menuCreate(): View|RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        return view('admin.catalog.form', [
            'item' => null,
            'kind' => 'menu',
            'title' => 'Tambah Makanan & Minuman',
        ]);
    }

    public function menuStore(Request $request): RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        $data = $request->validate([
            'gambar' => ['required', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:2048'],
            'nama_menu' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Makanan,Minuman,Combo'],
            'harga' => ['required', 'integer', 'min:1'],
        ]);

        $file = $request->file('gambar');
        $namaFile = time().'_'.$file->getClientOriginalName();
        $folder = public_path('uploads/menus');
        $this->ensureUploadDirectory($folder);
        $file->move($folder, $namaFile);
        $data['gambar'] = $namaFile;

        Menu::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function menuEdit(Menu $menu): View|RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        return view('admin.catalog.form', [
            'item' => $menu,
            'kind' => 'menu',
            'title' => 'Edit Makanan & Minuman',
        ]);
    }

    public function menuUpdate(Request $request, Menu $menu): RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        $data = $request->validate([
            'gambar' => ['nullable', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:2048'],
            'nama_menu' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Makanan,Minuman,Combo'],
            'harga' => ['required', 'integer', 'min:1'],
        ]);

        unset($data['gambar']);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time().'_'.$file->getClientOriginalName();
            $folder = public_path('uploads/menus');
            $this->ensureUploadDirectory($folder);
            $file->move($folder, $namaFile);
            if ($namaFile !== $menu->gambar) {
                $this->deleteImage($folder.DIRECTORY_SEPARATOR.$menu->gambar);
            }
            $data['gambar'] = $namaFile;
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Data menu berhasil diperbarui.');
    }

    public function menuDestroy(Menu $menu): RedirectResponse
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        $this->deleteImage(public_path('uploads/menus'.DIRECTORY_SEPARATOR.$menu->gambar));
        $menu->delete();

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus.');
    }

    public function storageCheck(): Response
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        $directories = [
            'Film uploads' => public_path('uploads/films'),
            'Menu uploads' => public_path('uploads/menus'),
        ];
        $results = [];
        $allPassed = true;

        foreach ($directories as $label => $directory) {
            $this->ensureUploadDirectory($directory);

            if (! is_dir($directory) || ! is_writable($directory)) {
                $results[] = $label.': not writable';
                $allPassed = false;

                continue;
            }

            $testPath = $directory.DIRECTORY_SEPARATOR.'.storage-check-'.bin2hex(random_bytes(8));
            $contents = bin2hex(random_bytes(16));
            $written = false;
            $readable = false;
            $deleted = false;

            try {
                $written = file_put_contents($testPath, $contents, LOCK_EX) === strlen($contents);
                $readable = $written && file_get_contents($testPath) === $contents;
            } finally {
                $deleted = ! file_exists($testPath) || unlink($testPath);
            }

            $passed = $written && $readable && $deleted;
            $results[] = $label.': '.($passed ? 'OK (write/read/delete)' : 'FAILED');
            $allPassed = $allPassed && $passed;
        }

        return response(implode(PHP_EOL, $results), $allPassed ? 200 : 500)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function exportPdf(): Response
    {
        if ($redirect = $this->adminGuard()) {
            return $redirect;
        }

        $films = Film::orderBy('judul')->get();
        $menus = Menu::orderBy('nama_menu')->get();

        return Pdf::loadView('admin.export-pdf', compact('films', 'menus'))
            ->setOption('dpi', 72)
            ->setPaper('a4', 'portrait')
            ->stream('laporan-bioskop.pdf');
    }

    private function adminGuard(): ?RedirectResponse
    {
        if (! session('admin_login')) {
            return redirect()->route('login');
        }

        return null;
    }

    private function ensureUploadDirectory(string $folder): void
    {
        if (! is_dir($folder)) {
            mkdir($folder, 0755, true);
        }
    }

    private function deleteImage(string $path): void
    {
        if (file_exists($path)) {
            unlink($path);
        }
    }
}
