<?php

namespace App\Livewire\Dashboard\Pelatihan;

use Livewire\Component;
use App\Models\Pelatihan;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class KatalogComponent extends Component
{
    use WithPagination;

    public $search = '';
    public $kategoriFilter = 'all';

    // Form
    public $showModal = false;
    public $nama_pelatihan;
    public $kategori = 'teknis';
    public $penyelenggara;
    public $tanggal_mulai;
    public $tanggal_selesai;
    public $durasi_jam;
    public $kuota;
    public $lokasi;

    public function create()
    {
        $this->reset(['nama_pelatihan', 'penyelenggara', 'tanggal_mulai', 'tanggal_selesai', 'durasi_jam', 'kuota', 'lokasi']);
        $this->showModal = true;
    }

    public function store()
    {
        $this->validate([
            'nama_pelatihan' => 'required|min:5',
            'penyelenggara' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'durasi_jam' => 'required|numeric',
        ]);

        Pelatihan::create([
            'nama_pelatihan' => $this->nama_pelatihan,
            'kategori' => $this->kategori,
            'penyelenggara' => $this->penyelenggara,
            'tanggal_mulai' => $this->tanggal_mulai,
            'tanggal_selesai' => $this->tanggal_selesai,
            'durasi_jam' => $this->durasi_jam,
            'kuota' => $this->kuota ?? 0,
            'lokasi' => $this->lokasi,
            'status' => 'rencana'
        ]);

        $this->dispatch('swal', ['title' => 'Berhasil!', 'text' => 'Program pelatihan telah ditambahkan ke katalog.', 'icon' => 'success']);
        $this->showModal = false;
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $programs = Pelatihan::when($this->kategoriFilter != 'all', function($q) {
                $q->where('kategori', $this->kategoriFilter);
            })
            ->when($this->search, function($q) {
                $q->where('nama_pelatihan', 'like', '%' . $this->search . '%');
            })
            ->orderBy('tanggal_mulai', 'asc')
            ->paginate(9);

        return view('livewire.dashboard.pelatihan.katalog-component', [
            'programs' => $programs
        ]);
    }
}
