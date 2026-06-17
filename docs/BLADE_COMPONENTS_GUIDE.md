# Blade Components untuk SIAKAD

Komponen Blade reusable untuk mempercepat development UI SIAKAD.

## Komponen yang Tersedia

1. **Input** - Text input fields
2. **Select** - Dropdown/select fields
3. **Textarea** - Multi-line text input
4. **Form** - Form wrapper dengan CSRF & method spoofing
5. **Modal** - Modal dialog dengan form integration

---

## 1. Input Component

### Basic Usage

```blade
<x-input name="nama" label="Nama Lengkap" placeholder="Masukkan nama" />
```

### Dengan Validasi

```blade
<x-input
    name="email"
    type="email"
    label="Email"
    :value="$user->email"
    required
/>
```

### Dengan Prepend/Append

```blade
<x-input
    name="harga"
    type="number"
    label="Harga"
    prepend="Rp"
    append=",-"
/>
```

### Properties

| Prop | Tipe | Default | Deskripsi |
|------|------|---------|-----------|
| `label` | string | null | Label field |
| `name` | string | null | Nama field (required) |
| `type` | string | 'text' | Tipe input (text, email, password, number, dll) |
| `value` | mixed | null | Nilai default |
| `placeholder` | string | '' | Placeholder text |
| `required` | bool | false | Field wajib diisi |
| `readonly` | bool | false | Field readonly |
| `disabled` | bool | false | Field disabled |
| `id` | string | null | Custom ID |
| `class` | string | '' | Custom CSS class |
| `hint` | string | null | Hint/help text |
| `error` | string | null | Custom error message |
| `prepend` | string | null | Text/icon di awal input |
| `append` | string | null | Text/icon di akhir input |

### Contoh Lengkap

```blade
<!-- Text input dengan validasi -->
<x-input
    name="username"
    label="Username"
    :value="$user->username"
    required
    hint="Username harus unik, minimal 5 karakter"
/>

<!-- Email input -->
<x-input
    name="email"
    type="email"
    label="Email"
    :value="$user->email"
    required
/>

<!-- Password input -->
<x-input
    name="password"
    type="password"
    label="Password"
    required
    hint="Minimal 8 karakter"
/>

<!-- Number input dengan prepend/append -->
<x-input
    name="telepon"
    type="tel"
    label="Nomor Telepon"
    prepend="<i class='mdi mdi-phone'></i>"
    placeholder="08xxxxxxxxxx"
/>

<!-- Date input -->
<x-input
    name="tanggal_lahir"
    type="date"
    label="Tanggal Lahir"
    :value="$user->tanggal_lahir"
/>

<!-- File input -->
<x-input
    name="foto"
    type="file"
    label="Foto Profil"
    hint="Format: JPG, PNG. Max: 2MB"
/>
```

---

## 2. Select Component

### Basic Usage

```blade
<x-select
    name="status"
    label="Status"
    :options="[
        'active' => 'Aktif',
        'inactive' => 'Nonaktif'
    ]"
/>
```

### Dengan Select2

```blade
<x-select
    name="kelas_id"
    label="Kelas"
    :options="$kelas"
    use-select2
/>
```

### Multiple Select

```blade
<x-select
    name="hobbies[]"
    label="Hobi"
    :options="$hobbies"
    multiple
    use-select2
/>
```

### Dengan Optgroup

```blade
<x-select
    name="kategori"
    label="Kategori"
    :options="[
        'Kelas 10' => [
            'X-A' => 'Kelas X-A',
            'X-B' => 'Kelas X-B',
        ],
        'Kelas 11' => [
            'XI-A' => 'Kelas XI-A',
            'XI-B' => 'Kelas XI-B',
        ]
    ]"
/>
```

### Properties

| Prop | Tipe | Default | Deskripsi |
|------|------|---------|-----------|
| `label` | string | null | Label field |
| `name` | string | null | Nama field (required) |
| `options` | array | [] | Array options (value => label) |
| `value` | mixed | null | Selected value |
| `placeholder` | string | 'Pilih...' | Placeholder text |
| `required` | bool | false | Field wajib diisi |
| `disabled` | bool | false | Field disabled |
| `multiple` | bool | false | Multiple select |
| `id` | string | null | Custom ID |
| `class` | string | '' | Custom CSS class |
| `hint` | string | null | Hint/help text |
| `error` | string | null | Custom error message |
| `useSelect2` | bool | false | Aktifkan Select2 plugin |
| `select2Url` | string | null | URL untuk AJAX Select2 |

### Contoh Lengkap

```blade
<!-- Simple select -->
<x-select
    name="gender"
    label="Jenis Kelamin"
    :options="[
        'L' => 'Laki-laki',
        'P' => 'Perempuan'
    ]"
    :value="$user->gender"
    required
/>

<!-- Select dengan Select2 -->
<x-select
    name="guru_id"
    label="Guru"
    :options="$gurus"
    use-select2
    required
/>

<!-- Multiple select -->
<x-select
    name="mapel_ids[]"
    label="Mata Pelajaran"
    :options="$mapels"
    multiple
    use-select2
    hint="Pilih satu atau lebih mata pelajaran"
/>

<!-- Select dengan AJAX -->
<x-select
    name="siswa_id"
    label="Siswa"
    use-select2
    select2-url="/api/siswa"
    required
/>
```

---

## 3. Textarea Component

### Basic Usage

```blade
<x-textarea name="alamat" label="Alamat" rows="4" />
```

### Properties

| Prop | Tipe | Default | Deskripsi |
|------|------|---------|-----------|
| `label` | string | null | Label field |
| `name` | string | null | Nama field (required) |
| `value` | mixed | null | Nilai default |
| `rows` | int | 3 | Jumlah baris |
| `placeholder` | string | '' | Placeholder text |
| `required` | bool | false | Field wajib diisi |
| `readonly` | bool | false | Field readonly |
| `disabled` | bool | false | Field disabled |
| `id` | string | null | Custom ID |
| `class` | string | '' | Custom CSS class |
| `hint` | string | null | Hint/help text |
| `error` | string | null | Custom error message |

### Contoh

```blade
<x-textarea
    name="deskripsi"
    label="Deskripsi"
    :value="$item->deskripsi"
    rows="5"
    placeholder="Masukkan deskripsi lengkap"
    required
/>
```

---

## 4. Form Component

### Basic Usage

```blade
<x-form action="/users" method="POST">
    <x-input name="nama" label="Nama" required />
    <button type="submit" class="btn btn-primary">Simpan</button>
</x-form>
```

### Dengan File Upload

```blade
<x-form action="/users" method="POST" files>
    <x-input name="foto" type="file" label="Foto" />
    <button type="submit" class="btn btn-primary">Upload</button>
</x-form>
```

### Properties

| Prop | Tipe | Default | Deskripsi |
|------|------|---------|-----------|
| `action` | string | null | Form action URL (required) |
| `method` | string | 'POST' | HTTP method (GET, POST, PUT, PATCH, DELETE) |
| `files` | bool | false | Enable file upload (enctype multipart) |
| `id` | string | null | Custom ID |
| `class` | string | '' | Custom CSS class |

### Contoh Lengkap

```blade
<!-- Form Create -->
<x-form action="{{ route('users.store') }}" method="POST">
    <x-input name="nama" label="Nama" required />
    <x-input name="email" type="email" label="Email" required />
    <button type="submit" class="btn btn-primary">Simpan</button>
</x-form>

<!-- Form Update -->
<x-form action="{{ route('users.update', $user->id) }}" method="PUT">
    <x-input name="nama" label="Nama" :value="$user->nama" required />
    <x-input name="email" type="email" label="Email" :value="$user->email" required />
    <button type="submit" class="btn btn-primary">Update</button>
</x-form>

<!-- Form dengan File Upload -->
<x-form action="{{ route('users.store') }}" method="POST" files>
    <x-input name="foto" type="file" label="Foto" />
    <x-input name="nama" label="Nama" required />
    <button type="submit" class="btn btn-primary">Upload</button>
</x-form>

<!-- Form Delete -->
<x-form action="{{ route('users.destroy', $user->id) }}" method="DELETE">
    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin?')">
        Hapus
    </button>
</x-form>
```

---

## 5. Modal Component

### Basic Usage

```blade
<x-modal id="modalUser" title="Tambah User">
    <x-input name="nama" label="Nama" required />
</x-modal>
```

### Modal dengan Form

```blade
<x-modal
    id="modalUser"
    title="Tambah User"
    form-action="{{ route('users.store') }}"
    form-method="POST"
    submit-text="Simpan"
>
    <x-input name="nama" label="Nama" required />
    <x-input name="email" type="email" label="Email" required />
</x-modal>
```

### Modal Size

```blade
<!-- Small -->
<x-modal id="modalSmall" title="Small Modal" size="sm">
    Konten modal
</x-modal>

<!-- Large -->
<x-modal id="modalLarge" title="Large Modal" size="lg">
    Konten modal
</x-modal>

<!-- Extra Large -->
<x-modal id="modalXl" title="Extra Large Modal" size="xl">
    Konten modal
</x-modal>

<!-- Fullscreen -->
<x-modal id="modalFull" title="Fullscreen Modal" size="fullscreen">
    Konten modal
</x-modal>
```

### Properties

| Prop | Tipe | Default | Deskripsi |
|------|------|---------|-----------|
| `id` | string | 'modal' | Modal ID |
| `title` | string | null | Judul modal |
| `size` | string | null | Ukuran modal (sm, lg, xl, fullscreen) |
| `centered` | bool | true | Vertikal center |
| `scrollable` | bool | false | Body scrollable |
| `static` | bool | false | Tidak bisa close dengan backdrop click |
| `footer` | bool | true | Tampilkan footer |
| `submitText` | string | 'Simpan' | Text tombol submit |
| `cancelText` | string | 'Tutup' | Text tombol cancel |
| `formAction` | string | null | Form action URL (jika pakai form) |
| `formMethod` | string | 'POST' | Form method |
| `formFiles` | bool | false | Enable file upload |
| `formId` | string | null | Custom form ID |

### Contoh Lengkap

```blade
<!-- Modal Create User -->
<x-modal
    id="modalCreateUser"
    title="Tambah User Baru"
    size="lg"
    form-action="{{ route('users.store') }}"
    form-method="POST"
    form-id="formCreateUser"
>
    <x-input name="nama" label="Nama" required />
    <x-input name="email" type="email" label="Email" required />
    <x-input name="password" type="password" label="Password" required />
    <x-select
        name="role"
        label="Role"
        :options="$roles"
        required
    />
</x-modal>

<!-- Modal Edit User -->
<x-modal
    id="modalEditUser"
    title="Edit User"
    size="lg"
    form-action="{{ route('users.update', '{id}') }}"
    form-method="PUT"
    form-id="formEditUser"
>
    <x-input name="nama" label="Nama" required />
    <x-input name="email" type="email" label="Email" required />
    <x-select
        name="status"
        label="Status"
        :options="['active' => 'Aktif', 'inactive' => 'Nonaktif']"
        required
    />
</x-modal>

<!-- Modal Detail (tanpa form) -->
<x-modal id="modalDetail" title="Detail User" footer="false">
    <table class="table">
        <tr>
            <th>Nama</th>
            <td id="detail-nama"></td>
        </tr>
        <tr>
            <th>Email</th>
            <td id="detail-email"></td>
        </tr>
    </table>
</x-modal>

<!-- Trigger Modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateUser">
    Tambah User
</button>
```

---

## Integrasi dengan DataTable

### Contoh Form di Modal untuk DataTable

```blade
<x-layouts.app title="Manajemen User">
    <div class="card">
        <div class="card-header">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUser">
                Tambah User
            </button>
        </div>
        <div class="card-body">
            {{ $dataTable->table() }}
        </div>
    </div>

    <!-- Modal Form -->
    <x-modal
        id="modalUser"
        title="User"
        size="lg"
        form-action="{{ route('users.store') }}"
        form-method="POST"
        form-id="formUser"
    >
        <x-input name="nama" label="Nama" required />
        <x-input name="email" type="email" label="Email" required />
        <x-input name="username" label="Username" required />
        <x-select
            name="status"
            label="Status"
            :options="['active' => 'Aktif', 'inactive' => 'Nonaktif']"
            required
        />
        <x-textarea name="alamat" label="Alamat" rows="3" />
    </x-modal>
</x-layouts.app>

@push('scripts')
    <script src="{{ asset('assets/js/helpers.js') }}"></script>
    <script src="{{ asset('assets/js/dataTables/actions.js') }}"></script>
    <script>
        // Update form action saat edit
        $('[data-action="edit"]').on('click', function() {
            const form = $('#formUser');
            form.attr('action', form.data('action').replace(/\{id\}/, data.id));
        });
    </script>
@endpush
```

---

## Tips & Best Practices

### 1. Konsistensi Naming

```blade
<!-- Gunakan nama yang konsisten -->
<x-input name="nama_lengkap" label="Nama Lengkap" />
<x-input name="email" label="Email" />
<x-input name="nomor_telepon" label="Nomor Telepon" />
```

### 2. Validasi Server-Side

```php
// Di Controller
public function store(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8',
    ]);

    // Simpan data...
}
```

Error otomatis muncul di component karena menggunakan `$errors->has($name)`.

### 3. Old Input

```blade
<!-- Old input otomatis tersimpan -->
<x-input name="nama" label="Nama" :value="old('nama')" />

<!-- Atau biarkan component handle otomatis -->
<x-input name="nama" label="Nama" />
```

### 4. Conditional Required

```blade
@php $isRequired = $mode === 'create'; @endphp

<x-input
    name="password"
    type="password"
    label="Password"
    :required="$isRequired"
    :hint="$isRequired ? '' : 'Kosongkan jika tidak diubah'"
/>
```

### 5. Reusable Form Fields

```blade
<!-- Buat partial untuk form fields yang sama -->
<!-- resources/views/users/partials/fields.blade.php -->

<x-input name="nama" label="Nama" :value="$user->nama ?? null" required />
<x-input name="email" type="email" label="Email" :value="$user->email ?? null" required />
<x-select name="role" label="Role" :options="$roles" :value="$user->role ?? null" required />

<!-- Gunakan di create dan edit -->
@include('users.partials.fields')
```

---

## Troubleshooting

### Error tidak muncul

Pastikan:
- Session flash message ada
- Atau pass `error` prop manual

```blade
<x-input name="email" label="Email" :error="$errors->first('email')" />
```

### Select2 tidak aktif

Pastikan:
- Select2 CSS dan JS sudah di-load
- Tambahkan `use-select2` prop

### Modal tidak muncul

Pastikan:
- Bootstrap JS sudah di-load
- ID modal unik
- Trigger button menggunakan `data-bs-toggle="modal"`

### Form tidak submit

Pastikan:
- CSRF token ada (otomatis dari `<x-form>`)
- Method sesuai (POST, PUT, DELETE)
- Action URL benar
