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
