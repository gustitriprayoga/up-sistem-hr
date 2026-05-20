<?php

namespace App\Livewire\Dashboard\MasterData\UnitKerja;

use App\Models\UnitKerja;
use App\Models\UserDetail;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Validation\Rule;

#[Layout('layouts.dashboard')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $jenis_filter = '';
    public $parent_filter = '';
    
    // Form properties
    public $unit_kerja_id = null;
    public $kode = '';
    public $nama = '';
    public $jenis = 'biro';
    public $parent_id = null;
    public $kepala_unit_id = null;
    public $telepon = '';
    public $email = '';
    public $alamat = '';
    public $aktif = true;

    public $isModalOpen = false;
    public $modalMode = 'create';

    // View mode: 'list' or 'tree'
    public $viewMode = 'list';

    protected function rules()
    {
        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique('unit_kerja', 'kode')->ignore($this->unit_kerja_id)],
            'nama' => ['required', 'string', 'max:150'],
            'jenis' => ['required', 'string', 'in:rektorat,fakultas,jurusan,lembaga,upt,biro'],
            'parent_id' => ['nullable', 'uuid', 'exists:unit_kerja,id'],
            'kepala_unit_id' => ['nullable', 'uuid', 'exists:user_details,id'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'aktif' => ['boolean'],
        ];
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingJenisFilter()
    {
        $this->resetPage();
    }

    public function updatingParentFilter()
    {
        $this->resetPage();
    }

    public function openModal($mode = 'create')
    {
        $this->resetValidation();
        $this->modalMode = $mode;
        if ($mode === 'create') {
            $this->reset(['unit_kerja_id', 'kode', 'nama', 'parent_id', 'kepala_unit_id', 'telepon', 'email', 'alamat']);
            $this->jenis = 'biro';
            $this->aktif = true;
        }
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    public function edit($id)
    {
        $unitKerja = UnitKerja::findOrFail($id);
        $this->unit_kerja_id = $unitKerja->id;
        $this->kode = $unitKerja->kode;
        $this->nama = $unitKerja->nama;
        $this->jenis = $unitKerja->jenis;
        $this->parent_id = $unitKerja->parent_id;
        $this->kepala_unit_id = $unitKerja->kepala_unit_id;
        $this->telepon = $unitKerja->telepon;
        $this->email = $unitKerja->email;
        $this->alamat = $unitKerja->alamat;
        $this->aktif = (bool) $unitKerja->aktif;
        
        $this->openModal('edit');
    }

    public function save()
    {
        $validatedData = $this->validate();

        // Prevent circular reference
        if ($this->modalMode === 'edit' && $this->parent_id) {
            $unit = UnitKerja::find($this->unit_kerja_id);
            if ($unit) {
                $descendants = $unit->getAllDescendants()->pluck('id')->toArray();
                if (in_array($this->parent_id, $descendants)) {
                    $this->dispatch('alert', ['type' => 'error', 'message' => 'Tidak dapat memilih unit turunan sebagai parent!']);
                    return;
                }
            }
        }

        if ($this->modalMode === 'create') {
            UnitKerja::create($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Data unit kerja berhasil ditambahkan.']);
        } else {
            $unitKerja = UnitKerja::findOrFail($this->unit_kerja_id);
            $unitKerja->update($validatedData);
            $this->dispatch('alert', ['type' => 'success', 'message' => 'Data unit kerja berhasil diperbarui.']);
        }

        $this->closeModal();
    }

    public function toggleAktif($id)
    {
        $unitKerja = UnitKerja::findOrFail($id);
        $unitKerja->aktif = !$unitKerja->aktif;
        $unitKerja->save();
        
        $status = $unitKerja->aktif ? 'diaktifkan' : 'dinonaktifkan';
        $this->dispatch('alert', ['type' => 'success', 'message' => "Unit kerja berhasil {$status}."]);
    }

    public function delete($id)
    {
        $unitKerja = UnitKerja::findOrFail($id);
        
        // Check if has children
        if ($unitKerja->children()->count() > 0) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Tidak dapat menghapus unit kerja yang memiliki sub-unit!']);
            return;
        }

        $unitKerja->delete();
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Data unit kerja berhasil dihapus.']);
    }

    public function toggleViewMode()
    {
        $this->viewMode = $this->viewMode === 'list' ? 'tree' : 'list';
    }

    public function render()
    {
        $query = UnitKerja::query()->with(['parent', 'kepalaUnit', 'children']);

        if ($this->viewMode === 'list') {
            $query->where(function($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('kode', 'like', '%' . $this->search . '%');
            });

            if ($this->jenis_filter) {
                $query->where('jenis', $this->jenis_filter);
            }

            if ($this->parent_filter) {
                $query->where('parent_id', $this->parent_filter);
            }

            $unitKerjaList = $query->latest()->paginate(15);
        } else {
            // Tree view: only get root units
            $unitKerjaList = $query->root()->orderBy('nama')->get();
        }
        
        $jenisList = ['rektorat', 'fakultas', 'jurusan', 'lembaga', 'upt', 'biro'];
        $parentList = UnitKerja::aktif()->orderBy('nama')->get();
        $kepalaUnitList = UserDetail::whereHas('user', function($q) {
            $q->where('aktif', true);
        })->orderBy('nama_lengkap')->get();

        return view('livewire.dashboard.master-data.unit-kerja.index', [
            'unitKerjaList' => $unitKerjaList,
            'jenisList' => $jenisList,
            'parentList' => $parentList,
            'kepalaUnitList' => $kepalaUnitList,
            'stats' => [
                'total' => UnitKerja::count(),
                'aktif' => UnitKerja::where('aktif', true)->count(),
                'rektorat' => UnitKerja::where('jenis', 'rektorat')->count(),
                'fakultas' => UnitKerja::where('jenis', 'fakultas')->count(),
            ]
        ]);
    }
}
