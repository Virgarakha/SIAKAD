# Yajra DataTable Template untuk SIAKAD

Template DataTable yang reusable dan konsisten untuk seluruh modul SIAKAD.

## Struktur File

```
app/
├── DataTables/
│   ├── BaseDataTable.php              # Base class untuk semua DataTable
│   └── Admin/
│       └── Master/
│           └── UserDataTable.php      # Contoh implementasi

resources/views/
├── components/
│   ├── table-actions.blade.php        # Component untuk tombol aksi
│   └── table-timestamp.blade.php      # Component untuk format timestamp
└── admin/
    └── master/
        └── users/
            └── action.blade.php       # Contoh penggunaan table-actions

public/assets/js/
├── helpers.js                         # Helper functions (overlay, error handling, dll)
└── dataTable/
    ├── actions.js                     # Handler untuk delete, edit, detail, dll
    └── drawCallback.js                # Callback setelah DataTable di-render
```

## Cara Penggunaan

### 1. Buat DataTable Class

Buat class baru yang extend `BaseDataTable`:

```php
<?php

namespace App\DataTables\Admin\Master;

use App\Models\User;
use App\DataTables\BaseDataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class UserDataTable extends BaseDataTable
{
    protected string $tableId = 'user-table';
    protected string $view = 'admin.master.users';

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function ($user) {
                return view($this->view . '.action', ['user' => $user]);
            })
            ->editColumn('status', function ($user) {
                return $user->status === 'active'
                    ? '<span class="badge badge-success">Aktif</span>'
                    : '<span class="badge badge-danger">Nonaktif</span>';
            })
            ->editColumn('updated_at', function ($row) {
                return view('components.table-timestamp', [
                    'date' => formatDateFromDatabase($row->updated_at)
                ]);
            })
            ->rawColumns(['status', 'updated_at', 'action'])
            ->setRowId('id');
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
            Column::make('username')->title('Username'),
            Column::make('status')->title('Status'),
            $this->getTimestampColumn(),
        ];
    }

    protected function filename(): string
    {
        return 'Users_' . date('YmdHis');
    }
}
```

### 2. Buat Controller

```php
<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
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

    public function store(Request $request)
    {
        // Validasi dan simpan data
        // Return JSON response
    }

    public function update(Request $request, User $user)
    {
        // Validasi dan update data
        // Return JSON response
    }

    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'message' => [
                'title' => 'Berhasil',
                'body' => 'Data berhasil dihapus'
            ]
        ]);
    }
}
```

### 3. Buat View untuk Action Buttons

Buat file `resources/views/admin/master/users/action.blade.php`:

```blade
<x-table-actions
    :id="$user->id"
    :name="$user->name"
    :edit-url="route('admin.master.users.edit', $user->id)"
    :delete-url="route('admin.master.users.destroy', $user->id)"
    :detail-url="route('admin.master.users.show', $user->id)"
    table-id="user-table"
    modal-target="#modalUser"
    title="User"
    :show-detail="true"
/>
```

### 4. Buat View Index

Buat file `resources/views/admin/master/users/index.blade.php`:

```blade
<x-layouts.app title="Manajemen User">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar User</h3>
            <div class="card-toolbar">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUser">
                    <i class="mdi mdi-plus"></i> Tambah User
                </button>
            </div>
        </div>
        <div class="card-body">
            <!-- Search dan Filter -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <input type="text"
                           class="form-control"
                           placeholder="Cari user..."
                           data-action="search"
                           data-table-id="user-table">
                </div>
                <div class="col-md-3">
                    <select class="form-control"
                            data-action="filter"
                            data-table-id="user-table"
                            data-param="status">
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
            </div>

            <!-- DataTable -->
            {{ $dataTable->table() }}
        </div>
    </div>

    <!-- Modal Form -->
    <div class="modal fade" id="modalUser" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.master.users.store') }}"
                      method="POST"
                      data-action="{{ route('admin.master.users.update', '{id}') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>

@push('scripts')
    <script src="{{ asset('assets/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/dataTable/actions.js') }}"></script>
@endpush
```

### 5. Daftarkan Routes

```php
// routes/web.php
Route::middleware(['auth', 'role:admin_sekolah|super_admin'])->prefix('admin/master')->group(function () {
    Route::resource('users', UserController::class);
});
```

## Fitur Action Buttons

Component `<x-table-actions>` mendukung:

| Prop | Tipe | Default | Deskripsi |
|------|------|---------|-----------|
| `id` | mixed | null | ID data |
| `name` | string | '' | Nama untuk konfirmasi delete |
| `editUrl` | string | null | URL untuk edit |
| `deleteUrl` | string | null | URL untuk delete |
| `detailUrl` | string | null | URL untuk detail |
| `previewUrl` | string | null | URL untuk preview |
| `restoreUrl` | string | null | URL untuk restore (soft delete) |
| `uploadUrl` | string | null | URL untuk upload |
| `tableId` | string | 'data-table' | ID DataTable |
| `modalTarget` | string | '#modalForm' | Selector modal |
| `title` | string | '' | Judul untuk modal |
| `showEdit` | bool | true | Tampilkan tombol edit |
| `showDelete` | bool | true | Tampilkan tombol delete |
| `showDetail` | bool | false | Tampilkan tombol detail |
| `showPreview` | bool | false | Tampilkan tombol preview |
| `showRestore` | bool | false | Tampilkan tombol restore |
| `showUpload` | bool | false | Tampilkan tombol upload |

## Helper Functions

### JavaScript (public/assets/js/helpers.js)

```javascript
// Show loading overlay
showPageOverlay();

// Hide loading overlay
hidePageOverlay();

// Handle AJAX error
handleAjaxError(response);

// Fill form with data
fillForm(form, data, exceptFields);

// Debounce function
debounce(func, wait);

// Format date from database
formatDateFromDatabase(dateString);

// Format date to database
formatDateToDatabase(dateString);

// Format currency (Indonesian)
formatCurrency(amount);

// Format number
formatNumber(number);
```

### PHP (app/helpers.php)

```php
// Format date from database
formatDateFromDatabase($date, 'd F Y H:i');

// Format date to database
formatDateToDatabase($date);

// Format currency
formatCurrency(1000000); // Rp 1.000.000

// Format number
formatNumber(1000000); // 1.000.000
```

## Custom Column Types

### Action Column

```php
$this->getActionColumn()
```

### Timestamp Column

```php
$this->getTimestampColumn('Terakhir Diupdate')
```

### Custom Column dengan Badge

```php
->editColumn('status', function ($row) {
    return $row->status === 'active'
        ? '<span class="badge badge-success">Aktif</span>'
        : '<span class="badge badge-danger">Nonaktif</span>';
})
->rawColumns(['status'])
```

### Custom Column dengan Link

```php
->addColumn('nama_link', function ($row) {
    return '<a href="' . route('users.show', $row->id) . '">' . $row->name . '</a>';
})
->rawColumns(['nama_link'])
```

## Search dan Filter

### Search Input

```html
<input type="text"
       class="form-control"
       placeholder="Cari..."
       data-action="search"
       data-table-id="user-table">
```

### Filter Dropdown

```html
<select class="form-control"
        data-action="filter"
        data-table-id="user-table"
        data-param="status">
    <option value="">Semua Status</option>
    <option value="active">Aktif</option>
    <option value="inactive">Nonaktif</option>
</select>
```

## Export Buttons

DataTable otomatis menyertakan tombol export:
- Excel
- CSV
- PDF
- Print
- Reset
- Reload

## Tips

1. **Konsistensi**: Gunakan `BaseDataTable` untuk semua DataTable baru
2. **Reusable Components**: Gunakan `<x-table-actions>` untuk action buttons
3. **Helper Functions**: Gunakan helper functions untuk format data
4. **Modal Form**: Satu modal bisa digunakan untuk create dan edit
5. **Validation**: Selalu validasi data di controller
6. **Error Handling**: Gunakan `handleAjaxError()` untuk konsistensi

## Troubleshooting

### DataTable tidak muncul

Pastikan:
- jQuery sudah di-load sebelum DataTable
- CSS DataTable sudah di-include
- JavaScript DataTable sudah di-include

### Action buttons tidak berfungsi

Pastikan:
- `actions.js` sudah di-load setelah DataTable
- CSRF token ada di meta tag
- SweetAlert2 sudah di-load

### Modal tidak muncul saat edit

Pastikan:
- Modal target sesuai dengan `modal-target` di action button
- Form di dalam modal memiliki `data-action` attribute
- Helper functions sudah di-load
