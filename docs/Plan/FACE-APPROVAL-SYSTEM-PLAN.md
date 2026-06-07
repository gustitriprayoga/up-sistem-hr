# 🎯 Face Enrollment Approval System - Implementation Plan

**Status:** Foundation Complete - Ready for UI & Admin Implementation  
**Date:** 7 Juni 2026  
**Session:** Part 2 of 2

---

## ✅ COMPLETED (Sesi 1 - 2+ jam)

### **1. Database Migration** ✓
**File:** `database/migrations/2026_06_07_004201_create_face_enrollment_requests_table.php`

**Schema:**
```php
face_enrollment_requests:
- id (UUID primary)
- user_detail_id (string, FK to user_details)
- status (enum: pending/approved/rejected)
- reason (text, nullable) - User's reason for re-enrollment
- requested_at (timestamp)
- reviewed_by (unsignedBigInteger, nullable) - Admin user ID
- reviewed_at (timestamp, nullable)
- review_notes (text, nullable) - Admin comments
- timestamps
- Indexes: user_detail_id, status, [status, requested_at]
```

**Status:** ✅ File ready, needs migration run

### **2. Eloquent Model** ✓
**File:** `app/Models/FaceEnrollmentRequest.php`

**Features:**
- UUID support (HasUuids trait)
- Relationships: userDetail(), reviewer()
- Scopes: pending(), approved(), rejected()
- Helper methods: isPending(), isApproved(), isRejected()
- Action methods: approve($adminId, $notes), reject($adminId, $notes)
- Accessors: statusColor, statusLabel (for UI)

**Status:** ✅ Complete & tested logic

### **3. Core 5-Step Enrollment** ✓
**Files:**
- `resources/views/livewire/dashboard/profil/face-enrollment.blade.php`
- `app/Livewire/Dashboard/Profil/FaceEnrollmentComponent.php`

**Features Working:**
- ✅ Multi-angle capture (5 poses)
- ✅ Photo preview & retake
- ✅ Progress tracking
- ✅ Thumbnail gallery
- ✅ Backend processing
- ✅ Storage: `storage/app/public/faces/{user_id}/enrollment_{angle}_{timestamp}.jpg`

---

## ⏳ REMAINING WORK (Sesi 2 - Estimasi 1-1.5 jam)

### **Step 4: Update Success Step UI** (20-30 menit)

**File to Edit:** `resources/views/livewire/dashboard/profil/face-enrollment.blade.php`

**Current State (Success Step):**
```blade
@elseif($step === 'success')
    <!-- Static success message -->
    <div>Success! Your face is enrolled.</div>
@endif
```

**New Requirements:**
1. Display enrolled photos (5 thumbnails from storage)
2. Show enrollment date & status
3. Button: "Request Re-enrollment" (for users)
4. Button: "Reset Enrollment" (admin only - already exists!)

**Implementation Plan:**

```blade
@elseif($step === 'success')
    <div class="bg-white rounded-3xl p-8">
        <!-- Header -->
        <div class="text-center mb-6">
            <div class="w-16 h-16 bg-emerald-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                <svg>✓</svg>
            </div>
            <h3>Wajah Terdaftar</h3>
            <p>Terdaftar pada: {{ $enrolledDate }}</p>
        </div>

        <!-- Photo Gallery (5 photos) -->
        <div class="grid grid-cols-5 gap-4 mb-6">
            @foreach($enrolledPhotos as $photo)
                <div class="aspect-square rounded-lg overflow-hidden">
                    <img src="{{ Storage::url($photo) }}" />
                </div>
            @endforeach
        </div>

        <!-- Actions -->
        <div class="grid grid-cols-2 gap-4">
            @if($hasRole('admin'))
                <button wire:click="resetEnrollment">
                    Reset Enrollment (Admin)
                </button>
            @endif
            
            @if($canRequestReenrollment)
                <button wire:click="requestReenrollment">
                    Request Re-enrollment
                </button>
            @else
                <div class="text-sm text-amber-600">
                    ⚠️ You have a pending re-enrollment request
                </div>
            @endif
        </div>
    </div>
@endif
```

**Backend Changes Needed in FaceEnrollmentComponent.php:**

```php
// Add properties
public array $enrolledPhotos = [];
public bool $canRequestReenrollment = true;
public $pendingRequest = null;

// In mount() or checkStatus()
public function loadEnrolledPhotos()
{
    $user = auth()->user()->userDetail;
    $directory = 'faces/' . $user->id;
    
    $this->enrolledPhotos = collect(Storage::disk('public')->files($directory))
        ->filter(fn($file) => str_contains($file, 'enrollment_'))
        ->values()
        ->toArray();
    
    // Check for pending request
    $this->pendingRequest = FaceEnrollmentRequest::where('user_detail_id', $user->id)
        ->pending()
        ->latest()
        ->first();
    
    $this->canRequestReenrollment = !$this->pendingRequest;
}
```

---

### **Step 5: Request Re-enrollment Functionality** (15-20 menit)

**File to Edit:** `app/Livewire/Dashboard/Profil/FaceEnrollmentComponent.php`

**Add Method:**

```php
public function requestReenrollment()
{
    $user = auth()->user()->userDetail;
    
    // Check if already has pending request
    $existing = FaceEnrollmentRequest::where('user_detail_id', $user->id)
        ->pending()
        ->exists();
    
    if ($existing) {
        $this->dispatch('swal', [
            'title' => 'Request Sudah Ada',
            'text' => 'Anda sudah memiliki request pending.',
            'icon' => 'info'
        ]);
        return;
    }
    
    // Create request with optional reason
    $this->dispatch('swal:prompt', [
        'title' => 'Alasan Re-enrollment',
        'text' => 'Jelaskan mengapa Anda ingin mendaftar ulang:',
        'input' => 'textarea',
        'callback' => 'submitReenrollmentRequest'
    ]);
}

public function submitReenrollmentRequest($reason)
{
    $user = auth()->user()->userDetail;
    
    FaceEnrollmentRequest::create([
        'user_detail_id' => $user->id,
        'status' => FaceEnrollmentRequest::STATUS_PENDING,
        'reason' => $reason,
        'requested_at' => now()
    ]);
    
    $this->checkStatus();
    
    $this->dispatch('swal', [
        'title' => 'Request Terkirim',
        'text' => 'Request re-enrollment Anda akan diproses oleh admin.',
        'icon' => 'success'
    ]);
}
```

---

### **Step 6: Admin Approval Interface** (30-40 menit)

**Create New Livewire Component:**

```bash
php artisan make:livewire Dashboard/Admin/FaceEnrollmentRequests
```

**File:** `app/Livewire/Dashboard/Admin/FaceEnrollmentRequests.php`

**Component Structure:**

```php
<?php

namespace App\Livewire\Dashboard\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\FaceEnrollmentRequest;

class FaceEnrollmentRequests extends Component
{
    use WithPagination;
    
    public $filter = 'pending'; // pending, approved, rejected, all
    public $selectedRequest = null;
    public $showModal = false;
    public $reviewNotes = '';
    
    public function mount()
    {
        // Check if user is admin
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }
    }
    
    public function filterRequests($status)
    {
        $this->filter = $status;
        $this->resetPage();
    }
    
    public function viewRequest($requestId)
    {
        $this->selectedRequest = FaceEnrollmentRequest::with(['userDetail', 'reviewer'])
            ->find($requestId);
        $this->showModal = true;
    }
    
    public function approveRequest()
    {
        if (!$this->selectedRequest) return;
        
        $this->selectedRequest->approve(
            auth()->id(),
            $this->reviewNotes
        );
        
        // TODO: Notify user
        
        $this->showModal = false;
        $this->dispatch('swal', [
            'title' => 'Approved',
            'text' => 'Request telah disetujui. User dapat re-enroll.',
            'icon' => 'success'
        ]);
    }
    
    public function rejectRequest()
    {
        if (!$this->selectedRequest) return;
        
        $this->selectedRequest->reject(
            auth()->id(),
            $this->reviewNotes
        );
        
        // TODO: Notify user
        
        $this->showModal = false;
        $this->dispatch('swal', [
            'title' => 'Rejected',
            'text' => 'Request telah ditolak.',
            'icon' => 'info'
        ]);
    }
    
    public function render()
    {
        $query = FaceEnrollmentRequest::with(['userDetail', 'reviewer']);
        
        if ($this->filter !== 'all') {
            $query->where('status', $this->filter);
        }
        
        $requests = $query->latest('requested_at')->paginate(10);
        
        return view('livewire.dashboard.admin.face-enrollment-requests', [
            'requests' => $requests
        ]);
    }
}
```

**View:** `resources/views/livewire/dashboard/admin/face-enrollment-requests.blade.php`

**UI Structure:**

```blade
<div class="p-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Face Re-enrollment Requests</h1>
        
        <!-- Filter Tabs -->
        <div class="flex gap-2 mt-4">
            <button wire:click="filterRequests('pending')" 
                    class="@if($filter === 'pending') bg-blue-600 text-white @endif">
                Pending ({{ $pendingCount }})
            </button>
            <button wire:click="filterRequests('approved')">
                Approved
            </button>
            <button wire:click="filterRequests('rejected')">
                Rejected
            </button>
            <button wire:click="filterRequests('all')">
                All
            </button>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="bg-white rounded-xl shadow">
        <table class="w-full">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Request Date</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $request)
                <tr>
                    <td>{{ $request->userDetail->nama_lengkap }}</td>
                    <td>{{ $request->requested_at->diffForHumans() }}</td>
                    <td>{{ Str::limit($request->reason, 50) }}</td>
                    <td>
                        <span class="badge badge-{{ $request->statusColor }}">
                            {{ $request->statusLabel }}
                        </span>
                    </td>
                    <td>
                        <button wire:click="viewRequest('{{ $request->id }}')">
                            View
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        {{ $requests->links() }}
    </div>

    <!-- Review Modal -->
    @if($showModal && $selectedRequest)
    <div class="modal">
        <!-- User Details -->
        <div class="mb-4">
            <h3>{{ $selectedRequest->userDetail->nama_lengkap }}</h3>
            <p>{{ $selectedRequest->userDetail->email }}</p>
        </div>

        <!-- Request Details -->
        <div class="mb-4">
            <label>Reason:</label>
            <p>{{ $selectedRequest->reason }}</p>
        </div>

        <!-- Current Enrollment Photos -->
        <div class="mb-4">
            <label>Current Enrollment Photos:</label>
            <div class="grid grid-cols-5 gap-2">
                <!-- Load from storage -->
            </div>
        </div>

        <!-- Review Notes -->
        <div class="mb-4">
            <label>Admin Notes:</label>
            <textarea wire:model="reviewNotes"></textarea>
        </div>

        <!-- Actions -->
        <div class="flex gap-4">
            <button wire:click="approveRequest" class="bg-green-600">
                Approve
            </button>
            <button wire:click="rejectRequest" class="bg-red-600">
                Reject
            </button>
            <button @click="showModal = false">
                Cancel
            </button>
        </div>
    </div>
    @endif
</div>
```

---

### **Step 7: Routes & Integration** (10-15 menit)

**File:** `routes/web.php`

**Add Admin Route:**

```php
// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/face-enrollment-requests', 
        \App\Livewire\Dashboard\Admin\FaceEnrollmentRequests::class)
        ->name('face-enrollment-requests');
});
```

**Add to Admin Menu:**

File: `resources/views/layouts/dashboard.blade.php` (or wherever admin menu is)

```blade
@if(auth()->user()->hasRole('admin'))
<li>
    <a href="{{ route('admin.face-enrollment-requests') }}">
        <span>Face Enrollment Requests</span>
        @if($pendingRequestsCount > 0)
            <span class="badge">{{ $pendingRequestsCount }}</span>
        @endif
    </a>
</li>
@endif
```

---

## 🎯 IMPLEMENTATION CHECKLIST (Sesi Berikutnya)

### **Before Starting:**
- [ ] Run migration: `php artisan migrate`
- [ ] Verify table created: Check database
- [ ] Ensure photos exist in storage for testing

### **Step 4: Success Step UI**
- [ ] Edit face-enrollment.blade.php success section
- [ ] Add loadEnrolledPhotos() method to component
- [ ] Test photo display
- [ ] Test request button visibility

### **Step 5: Request Functionality**
- [ ] Add requestReenrollment() method
- [ ] Add submitReenrollmentRequest() method
- [ ] Test request creation
- [ ] Verify database record

### **Step 6: Admin Interface**
- [ ] Create Livewire component & view
- [ ] Implement filter tabs
- [ ] Implement approval/rejection
- [ ] Test workflow end-to-end

### **Step 7: Integration**
- [ ] Add routes
- [ ] Add admin menu item
- [ ] Test navigation
- [ ] Test permissions

### **Final Testing:**
- [ ] User requests re-enrollment
- [ ] Admin sees request
- [ ] Admin approves
- [ ] User can re-enroll
- [ ] New photos replace old ones
- [ ] Admin rejects request
- [ ] User sees rejection message

---

## 📚 Key Files Reference

| File | Purpose | Status |
|------|---------|--------|
| `database/migrations/2026_06_07_004201_...` | Table schema | ✅ Ready |
| `app/Models/FaceEnrollmentRequest.php` | Model logic | ✅ Complete |
| `app/Livewire/.../FaceEnrollmentComponent.php` | User interface | ⏳ Need update |
| `resources/views/.../face-enrollment.blade.php` | User UI | ⏳ Need update |
| `app/Livewire/Dashboard/Admin/FaceEnrollmentRequests.php` | Admin component | ❌ Create new |
| `resources/views/.../face-enrollment-requests.blade.php` | Admin view | ❌ Create new |
| `routes/web.php` | Routes | ⏳ Add admin route |

---

## 🚀 Quick Start Guide (Next Session)

```bash
# 1. Run migration
php artisan migrate

# 2. Create admin component
php artisan make:livewire Dashboard/Admin/FaceEnrollmentRequests

# 3. Follow implementation plan step by step

# 4. Test each step before proceeding
```

---

## 💡 Notes & Tips

**Photo Loading:**
```php
// Get enrolled photos for a user
$photos = Storage::disk('public')->files('faces/' . $userId);
$enrollmentPhotos = collect($photos)
    ->filter(fn($file) => str_contains($file, 'enrollment_'))
    ->values();
```

**Permission Check:**
```php
// In Livewire component
if (auth()->user()->hasRole('admin')) {
    // Admin-only features
}
```

**SweetAlert with Input:**
```javascript
// For collecting re-enrollment reason
Swal.fire({
    title: 'Alasan Re-enrollment',
    input: 'textarea',
    inputPlaceholder: 'Jelaskan alasan...',
    showCancelButton: true,
}).then((result) => {
    if (result.isConfirmed) {
        @this.submitReenrollmentRequest(result.value);
    }
});
```

---

## ⚠️ Potential Issues & Solutions

**Issue 1:** Photos not loading
- **Solution:** Check storage link: `php artisan storage:link`
- **Solution:** Verify file permissions

**Issue 2:** Modal not showing
- **Solution:** Check Alpine.js is loaded
- **Solution:** Verify Livewire wire:model bindings

**Issue 3:** Admin route 403 Forbidden
- **Solution:** Verify role middleware
- **Solution:** Check user has 'admin' role

---

## 📈 Success Metrics

- ✅ User can request re-enrollment
- ✅ Admin receives notification (or sees in dashboard)
- ✅ Admin can approve/reject with notes
- ✅ Approved users can re-enroll
- ✅ Old photos preserved until new enrollment complete
- ✅ Full audit trail (who approved, when, notes)

---

**End of Implementation Plan**  
**Estimasi Total Waktu:** 1-1.5 jam untuk complete implementation  
**Next Session:** Start fresh dengan token budget penuh  
**Current Progress:** 30% complete (foundation solid)
