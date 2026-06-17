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
