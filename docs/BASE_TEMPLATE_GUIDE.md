# SIAKAD Base Template - Complete Guide

Template dasar lengkap untuk pengembangan SIAKAD (Sistem Informasi Akademik) menggunakan Laravel 12.

## 📦 Komponen yang Sudah Dibuat

### 1. Backend Foundation

#### Base Controller
**File:** `app/Http/Controllers/Controller.php`

Helper methods untuk response yang konsisten:

```php
// JSON Response
$this->success($data, $message, $code);
$this->error($message, $code, $errors);
$this->created($data, $message);
$this->updated($data, $message);
$this->deleted($message);
$this->notFound($message);
$this->unauthorized($message);
$this->forbidden($message);
$this->validationError($errors, $message);

// Redirect Response
$this->redirectSuccess($url, $message);
$this->redirectError($url, $message);
$this->backSuccess($message);
$this->backError($message);
```

**Contoh Penggunaan:**
```php
public function store(StoreUserRequest $request)
{
    $user = User::create($request->validated());
    return $this->created($user, 'User berhasil ditambahkan');
}

public function destroy(User $user)
{
    $user->delete();
    return $this->deleted('User berhasil dihapus');
}
```

#### Form Request Classes
**File:** `app/Http/Requests/BaseFormRequest.php`

Base class untuk semua form request dengan:
- Custom validation messages (Bahasa Indonesia)
- Custom attributes
- Auto-trim string inputs
- JSON response untuk AJAX

**Contoh:**
```php
class StoreUserRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'alpha_spaces'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    protected function customAttributes(): array
    {
        return [
            'name' => 'Nama',
            'email' => 'Email',
            'password' => 'Password',
        ];
    }
}
```

#### Custom Validation Rules
**File:** `app/Providers/AppServiceProvider.php`

Validasi custom yang sudah ditambahkan:
- `alpha_spaces` - Hanya huruf dan spasi
- `alpha_dash_only` - Huruf, dash, underscore
- `alpha_specified_symbols` - Huruf, spasi, dan simbol tertentu
- `alpha_num_spaces` - Huruf, angka, dan spasi
- `alpha_num_spaces_with_alphabet` - Harus ada minimal 1 huruf
- `alpha_num_spaces_with_number` - Harus ada minimal 1 angka
- `number_no_minus` - Angka positif saja
- `alpha_space_comma_dot` - Huruf, spasi, koma, titik
- `alpha_num_space_comma_dot` - Huruf, angka, spasi, koma, titik

### 2. Blade Components

#### Form Components

**Input Component**
```blade
<x-input name="email" type="email" label="Email" required />
<x-input name="harga" label="Harga" prepend="Rp" append=",-" />
```

**Select Component**
```blade
<x-select name="status" label="Status" :options="['active' => 'Aktif', 'inactive' => 'Nonaktif']" />
<x-select name="kategori" label="Kategori" :options="$categories" use-select2 />
```

**Textarea Component**
```blade
<x-textarea name="alamat" label="Alamat" rows="4" required />
```

**Form Component**
```blade
<x-form action="/users" method="POST" files>
    <x-input name="foto" type="file" label="Foto" />
    <x-input name="nama" label="Nama" required />
</x-form>
```

**Modal Component**
```blade
<x-modal id="modalUser" title="Tambah User" size="lg" form-action="/users" form-method="POST">
    <x-input name="nama" label="Nama" required />
</x-modal>
```

#### Display Components

**Alert Component**
```blade
<x-alert type="success" title="Berhasil" message="Data berhasil disimpan" />
<x-alert type="error" :message="$error" />
```

**Toast Component**
```blade
<x-toast type="success" title="Berhasil" message="Data berhasil disimpan" :duration="5000" />
```

**Breadcrumb Component**
```blade
<x-breadcrumb :items="[
    ['label' => 'Users', 'url' => '/users'],
    ['label' => 'Create']
]" />
```

**Card Widget Component**
```blade
<x-card-widget title="Total Siswa" value="1,234" icon="mdi-account" color="blue" />
<x-card-widget title="Total Guru" value="45" icon="mdi-account-tie" color="green" link="/guru" />
```

**Empty State Component**
```blade
<x-empty-state 
    icon="mdi-database-off" 
    title="Belum ada data"
    description="Klik tombol tambah untuk menambahkan data baru"
    action-url="/users/create"
    action-text="Tambah User"
/>
```

**Loading Component**
```blade
<x-loading type="spinner" size="md" text="Memuat..." />
<x-loading type="dots" overlay />
```

**Skeleton Component**
```blade
<x-skeleton type="card" count="3" />
<x-skeleton type="table" />
<x-skeleton type="text" :lines="5" />
```

**Tabs Component**
```blade
<x-tabs :tabs="[
    'profil' => ['label' => 'Profil', 'icon' => 'mdi-account'],
    'settings' => ['label' => 'Pengaturan', 'icon' => 'mdi-cog'],
]" active="profil">
    <x-slot name="profil">Konten profil</x-slot>
    <x-slot name="settings">Konten settings</x-slot>
</x-tabs>
```

**Date Range Picker Component**
```blade
<x-date-range name="periode" label="Rentang Tanggal" :start-date="$start" :end-date="$end" required />
```

**Pagination Component**
```blade
<x-pagination :paginator="$users" />
```

#### DataTable Components

**Table Actions Component**
```blade
<x-table-actions
    :id="$user->id"
    :name="$user->name"
    :edit-url="route('users.edit', $user->id)"
    :delete-url="route('users.destroy', $user->id)"
    :detail-url="route('users.show', $user->id)"
    table-id="user-table"
    modal-target="#modalUser"
    title="User"
    :show-detail="true"
/>
```

**Table Timestamp Component**
```blade
<x-table-timestamp :date="$user->updated_at" />
```

### 3. Services

#### File Upload Service
**File:** `app/Services/FileUploadService.php`

```php
use App\Services\FileUploadService;

protected FileUploadService $fileUploadService;

public function __construct(FileUploadService $fileUploadService)
{
    $this->fileUploadService = $fileUploadService;
}

public function store(Request $request)
{
    // Upload single file
    $path = $this->fileUploadService->uploadImage($request->file('foto'), 'users');
    
    // Upload multiple files
    $paths = $this->fileUploadService->uploadMultiple($request->file('dokumen'), 'dokumen');
    
    // Replace file
    $newPath = $this->fileUploadService->replace(
        $request->file('foto'),
        'users',
        $user->foto // old path
    );
    
    // Delete file
    $this->fileUploadService->delete($path);
}
```

#### Export Service
**File:** `app/Services/ExportService.php`

```php
use App\Services\ExportService;

public function export(ExportService $exportService)
{
    $users = User::all();
    $columns = [
        'name' => 'Nama',
        'email' => 'Email',
        'created_at' => 'Tanggal Daftar',
    ];
    
    // Export to CSV
    return $exportService->toCsv($users, $columns, 'users');
    
    // Export to Excel
    return $exportService->toExcel($users, $columns, 'users');
    
    // Export to JSON
    return $exportService->toJson($users, 'users');
}
```

### 4. DataTable Template

#### Base DataTable
**File:** `app/DataTables/BaseDataTable.php`

```php
class UserDataTable extends BaseDataTable
{
    protected string $tableId = 'user-table';
    protected string $view = 'admin.master.users';

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', fn($row) => view($this->view . '.action', ['user' => $row]))
            ->editColumn('status', fn($row) => $row->status === 'active' 
                ? '<span class="badge badge-success">Aktif</span>' 
                : '<span class="badge badge-danger">Nonaktif</span>')
            ->rawColumns(['status', 'action']);
    }

    public function query(User $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function getColumns(): array
    {
        return [
            $this->getActionColumn(),
            Column::make('name')->title('Nama'),
            Column::make('email')->title('Email'),
            Column::make('status')->title('Status'),
            $this->getTimestampColumn(),
        ];
    }
}
```

### 5. JavaScript Helpers

**File:** `public/assets/js/helpers.js`

```javascript
// Show/hide loading overlay
showPageOverlay();
hidePageOverlay();

// Handle AJAX errors
handleAjaxError(response);

// Fill form with data
fillForm(form, data, exceptFields);

// Debounce function
debounce(func, wait);

// Format functions
formatDateFromDatabase(dateString);
formatDateToDatabase(dateString);
formatCurrency(amount);
formatNumber(number);
```

**File:** `public/assets/js/dataTables/actions.js`

Handler untuk action buttons di DataTable:
- Delete dengan konfirmasi
- Edit/Detail/Preview dengan modal
- Search dengan debounce
- Filter
- Restore (soft delete)
- Upload

### 6. Error Pages

Custom error pages sudah dibuat:
- `resources/views/errors/404.blade.php` - Halaman Tidak Ditemukan
- `resources/views/errors/403.blade.php` - Akses Ditolak
- `resources/views/errors/500.blade.php` - Server Error

## 🎨 Helper Functions

**File:** `app/helpers.php`

```php
// Format date
formatDateFromDatabase($date, 'd F Y H:i'); // "17 Juni 2026 10:30"
formatDateToDatabase($date); // "2026-06-17 10:30:00"

// Format number
formatCurrency(1000000); // "Rp 1.000.000"
formatNumber(1000000); // "1.000.000"
```

## 📋 Contoh Implementasi Lengkap

### Controller

```php
<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Master\StoreUserRequest;
use App\Http\Requests\Admin\Master\UpdateUserRequest;
use App\DataTables\Admin\Master\UserDataTable;
use App\Models\User;

class UserController extends Controller
{
    public function index(UserDataTable $dataTable)
    {
        return $dataTable->render('admin.master.users.index');
    }

    public function show(User $user)
    {
        return response()->json($user);
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create($request->validated());
        return $this->created($user, 'User berhasil ditambahkan');
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->validated());
        return $this->updated($user, 'User berhasil diupdate');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return $this->deleted('User berhasil dihapus');
    }
}
```

### View

```blade
<x-layouts.app title="Manajemen User">
    <x-breadcrumb :items="[
        ['label' => 'Users', 'url' => route('users.index')],
        ['label' => 'Daftar']
    ]" />

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar User</h3>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUser">
                <span class="mdi mdi-plus"></span> Tambah User
            </button>
        </div>
        <div class="card-body">
            {{ $dataTable->table() }}
        </div>
    </div>

    <x-modal id="modalUser" title="User" size="lg" form-action="/users" form-method="POST">
        <x-input name="name" label="Nama" required />
        <x-input name="email" type="email" label="Email" required />
        <x-input name="password" type="password" label="Password" required />
    </x-modal>
</x-layouts.app>

@push('scripts')
    <script src="{{ asset('assets/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/dataTables/actions.js') }}"></script>
@endpush
```

## 🚀 Next Steps

Fitur yang bisa ditambahkan:
- [ ] Activity Log
- [ ] Notification System
- [ ] Settings Management
- [ ] API Authentication (Sanctum)
- [ ] Repository Pattern
- [ ] Service Layer
- [ ] Event & Listener
- [ ] Queue Jobs
- [ ] WYSIWYG Editor
- [ ] Chart Component
- [ ] File Manager
- [ ] QR/Barcode Generator
- [ ] Print Functionality
- [ ] Multi-language Support
- [ ] Dark Mode Toggle
- [ ] PWA Support

## 📚 Dokumentasi Lengkap

- [Blade Components Guide](./BLADE_COMPONENTS_GUIDE.md)
- [DataTable Guide](./DATATABLE_GUIDE.md)

---

Template ini siap digunakan untuk pengembangan modul-modul SIAKAD. Semua komponen sudah terintegrasi dan mengikuti best practices Laravel.
