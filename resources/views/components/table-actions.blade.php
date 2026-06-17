@props([
    'id' => null,
    'name' => '',
    'editUrl' => null,
    'deleteUrl' => null,
    'detailUrl' => null,
    'previewUrl' => null,
    'restoreUrl' => null,
    'uploadUrl' => null,
    'tableId' => 'data-table',
    'modalTarget' => '#modalForm',
    'title' => '',
    'showEdit' => true,
    'showDelete' => true,
    'showDetail' => false,
    'showPreview' => false,
    'showRestore' => false,
    'showUpload' => false,
])

<div class="btn-group" role="group">
    @if($showDetail && $detailUrl)
        <button type="button"
                class="btn btn-sm btn-info"
                data-action="detail"
                data-url="{{ $detailUrl }}"
                data-target="{{ $modalTarget }}"
                data-title="{{ $title }}"
                data-bs-toggle="tooltip"
                title="Detail">
            <i class="mdi mdi-eye"></i>
        </button>
    @endif

    @if($showPreview && $previewUrl)
        <button type="button"
                class="btn btn-sm btn-secondary"
                data-action="preview"
                data-url="{{ $previewUrl }}"
                data-target="{{ $modalTarget }}"
                data-title="{{ $title }}"
                data-bs-toggle="tooltip"
                title="Preview">
            <i class="mdi mdi-file-document-outline"></i>
        </button>
    @endif

    @if($showEdit && $editUrl)
        <button type="button"
                class="btn btn-sm btn-warning"
                data-action="edit"
                data-url="{{ $editUrl }}"
                data-target="{{ $modalTarget }}"
                data-title="{{ $title }}"
                data-bs-toggle="tooltip"
                title="Edit">
            <i class="mdi mdi-pencil"></i>
        </button>
    @endif

    @if($showDelete && $deleteUrl)
        <button type="button"
                class="btn btn-sm btn-danger"
                data-action="delete"
                data-url="{{ $deleteUrl }}"
                data-name="{{ $name }}"
                data-table-id="{{ $tableId }}"
                data-bs-toggle="tooltip"
                title="Hapus">
            <i class="mdi mdi-delete"></i>
        </button>
    @endif

    @if($showRestore && $restoreUrl)
        <button type="button"
                class="btn btn-sm btn-success"
                data-action="restore"
                data-url="{{ $restoreUrl }}"
                data-name="{{ $name }}"
                data-table-id="{{ $tableId }}"
                data-bs-toggle="tooltip"
                title="Restore">
            <i class="mdi mdi-restore"></i>
        </button>
    @endif

    @if($showUpload && $uploadUrl)
        <button type="button"
                class="btn btn-sm btn-primary"
                data-action="upload"
                data-url="{{ $uploadUrl }}"
                data-modal-id="{{ ltrim($modalTarget, '#') }}"
                data-title="{{ $title }}"
                data-bs-toggle="tooltip"
                title="Upload">
            <i class="mdi mdi-upload"></i>
        </button>
    @endif
</div>
