<?php

namespace App\Livewire\Dashboard\Payroll;

use App\Models\KomponenGaji;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class KomponenGajiComponent extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editMode = false;
    public $komponenId;

    // Form fields
    public $kode, $nama, $jenis = 'pendapatan', $tipe = 'tetap', $nilai_default = 0, $kena_pajak = false, $kena_bpjs = false, $urutan = 0, $aktif = true;

    protected $rules = [
        'kode' => 'required|max:20',
        'nama' => 'required|max:100',
        'jenis' => 'required|in:pendapatan,potongan',
        'tipe' => 'required|in:tetap,variabel,persentase',
        'nilai_default' => 'required|numeric|min:0',
        'kena_pajak' => 'boolean',
        'kena_bpjs' => 'boolean',
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];

    #[Layout('layouts.dashboard')]
    public function render()
    {
        $komponens = KomponenGaji::where('nama', 'like', '%' . $this->search . '%')
            ->orWhere('kode', 'like', '%' . $this->search . '%')
            ->orderBy('urutan')
            ->paginate(10);

        return view('livewire.dashboard.payroll.komponen-gaji', [
            'komponens' => $komponens
        ]);
    }

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function resetForm()
    {
        $this->reset(['kode', 'nama', 'jenis', 'tipe', 'nilai_default', 'kena_pajak', 'kena_bpjs', 'urutan', 'aktif', 'editMode', 'komponenId']);
        $this->jenis = 'pendapatan';
        $this->tipe = 'tetap';
        $this->nilai_default = 0;
        $this->aktif = true;
    }

    public function edit($id)
    {
        $komponen = KomponenGaji::findOrFail($id);
        $this->komponenId = $id;
        $this->kode = $komponen->kode;
        $this->nama = $komponen->nama;
        $this->jenis = $komponen->jenis;
        $this->tipe = $komponen->tipe;
        $this->nilai_default = $komponen->nilai_default;
        $this->kena_pajak = $komponen->kena_pajak;
        $this->kena_bpjs = $komponen->kena_bpjs;
        $this->urutan = $komponen->urutan;
        $this->aktif = $komponen->aktif;

        $this->editMode = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'kode' => $this->kode,
            'nama' => $this->nama,
            'jenis' => $this->jenis,
            'tipe' => $this->tipe,
            'nilai_default' => $this->nilai_default,
            'kena_pajak' => $this->kena_pajak,
            'kena_bpjs' => $this->kena_bpjs,
            'urutan' => $this->urutan,
            'aktif' => $this->aktif,
        ];

        if ($this->editMode) {
            KomponenGaji::find($this->komponenId)->update($data);
            $this->dispatch('swal', ['title' => 'Berhasil!', 'text' => 'Komponen gaji diperbarui.', 'icon' => 'success']);
        } else {
            if (KomponenGaji::where('kode', $this->kode)->exists()) {
                $this->addError('kode', 'Kode sudah digunakan.');
                return;
            }
            KomponenGaji::create($data);
            $this->dispatch('swal', ['title' => 'Berhasil!', 'text' => 'Komponen gaji ditambahkan.', 'icon' => 'success']);
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete($id)
    {
        KomponenGaji::find($id)->delete();
        $this->dispatch('swal', ['title' => 'Dihapus!', 'text' => 'Komponen gaji telah dihapus.', 'icon' => 'success']);
    }
}
