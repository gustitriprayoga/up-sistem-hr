<?php

namespace App\Livewire\Dashboard\Pengaturan;

use Livewire\Component;
use App\Models\Pengaturan;
use App\Models\LokasiAbsensi;
use Livewire\Attributes\Layout;

class Presensi extends Component
{
    // Global presensi settings
    public $latitude;
    public $longitude;
    public $radius;
    public $grace_period;

    // Multi-location handling
    public $locations = [];
    public $selectedLocationId = null;
    public $showModal = false;

    // Location form fields for CRUD
    public $loc_name = '';
    public $loc_latitude = '';
    public $loc_longitude = '';
    public $loc_radius = '';
    public $loc_active = true;

    public function mount()
    {
        $this->latitude = (float) Pengaturan::getValue('campus_latitude', 0.334463);
        $this->longitude = (float) Pengaturan::getValue('campus_longitude', 101.025305);
        $this->radius = (int) Pengaturan::getValue('campus_radius', 100);
        $this->grace_period = (int) Pengaturan::getValue('grace_period', 15);
        $this->loadLocations();
    }

    /** Load all locations */
    protected function loadLocations()
    {
        $this->locations = LokasiAbsensi::orderBy('nama')->get();
    }

    /** Reset location form fields */
    public function resetLocationForm()
    {
        $this->reset(['loc_name', 'loc_latitude', 'loc_longitude', 'loc_radius', 'loc_active', 'selectedLocationId']);
        $this->loc_active = true;
    }

    /** Open modal for creating new location */
    public function openCreateModal()
    {
        $this->resetLocationForm();
        $this->showModal = true;
        $this->dispatch('open-location-modal');
    }

    /** Open modal for editing existing location */
    public function openEditModal($locationId)
    {
        $loc = LokasiAbsensi::findOrFail($locationId);
        $this->selectedLocationId = $loc->id;
        $this->loc_name = $loc->nama;
        $this->loc_latitude = $loc->latitude;
        $this->loc_longitude = $loc->longitude;
        $this->loc_radius = $loc->radius;
        $this->loc_active = $loc->aktif;
        $this->showModal = true;
        $this->dispatch('open-location-modal');
    }

    /** Save (create or update) location */
    public function saveLocation()
    {
        $this->validate([
            'loc_name' => 'required|string|max:255',
            'loc_latitude' => 'required|numeric',
            'loc_longitude' => 'required|numeric',
            'loc_radius' => 'required|integer|min:1',
            'loc_active' => 'boolean',
        ]);

        if ($this->selectedLocationId) {
            // Update existing location
            $location = LokasiAbsensi::findOrFail($this->selectedLocationId);
            $location->update([
                'nama' => $this->loc_name,
                'latitude' => $this->loc_latitude,
                'longitude' => $this->loc_longitude,
                'radius' => $this->loc_radius,
                'aktif' => $this->loc_active,
            ]);
            $msg = 'Lokasi berhasil diperbarui.';
        } else {
            // Create new location
            LokasiAbsensi::create([
                'nama' => $this->loc_name,
                'latitude' => $this->loc_latitude,
                'longitude' => $this->loc_longitude,
                'radius' => $this->loc_radius,
                'aktif' => $this->loc_active,
                'urutan' => LokasiAbsensi::max('urutan') + 1,
            ]);
            $msg = 'Lokasi baru berhasil ditambahkan.';
        }

        $this->loadLocations();
        $this->showModal = false;
        $this->resetLocationForm();
        
        $this->dispatch('swal', [
            'title' => 'Berhasil!',
            'text' => $msg,
            'icon' => 'success',
        ]);
    }

    /** Delete a location */
    public function deleteLocation($locationId)
    {
        LokasiAbsensi::findOrFail($locationId)->delete();
        $this->loadLocations();
        
        $this->dispatch('swal', [
            'title' => 'Terhapus!',
            'text' => 'Lokasi berhasil dihapus.',
            'icon' => 'success',
        ]);
    }

    /** Save global presensi settings */
    public function save()
    {
        $this->validate([
            'grace_period' => 'required|integer|min:0',
        ]);

        Pengaturan::updateOrCreate(
            ['key' => 'grace_period'],
            ['value' => $this->grace_period, 'grup' => 'presensi']
        );

        $this->dispatch('swal', [
            'title' => 'Berhasil!',
            'text' => 'Pengaturan global berhasil diperbarui.',
            'icon' => 'success',
        ]);
    }

    #[Layout('layouts.dashboard')]
    public function render()
    {
        return view('livewire.dashboard.pengaturan.presensi');
    }
}
