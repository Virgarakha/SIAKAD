<?php

namespace App\DataTables;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

abstract class BaseDataTable extends DataTable
{
    protected string $tableId = 'data-table';
    protected string $view = '';
    protected array $exportButtons = ['excel', 'csv', 'pdf', 'print', 'reset', 'reload'];

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addColumn('action', function ($row) {
                return view($this->view . '.action', ['row' => $row]);
            })
            ->editColumn('updated_at', function ($row) {
                return view('components.table-timestamp', [
                    'date' => formatDateFromDatabase($row->updated_at)
                ]);
            })
            ->rawColumns(['action', 'updated_at'])
            ->setRowId('id');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId($this->tableId)
            ->columns($this->getColumns())
            ->minifiedAjax(
                script: "data._token = '" . csrf_token() . "';",
                ajaxParameters: [
                    'type' => 'POST',
                    'headers' => ['X-HTTP-Method-Override' => 'GET']
                ]
            )
            ->addTableClass('table align-middle table-row-dashed gy-5 dataTable no-footer text-gray-600 table-hover table-sm')
            ->setTableHeadClass('text-start text-muted fw-bold text-uppercase gs-0')
            ->drawCallbackWithLivewire(file_get_contents(public_path('/assets/js/dataTables/drawCallback.js')))
            ->orderBy(1)
            ->selectStyleSingle()
            ->searching(false)
            ->buttons(
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload'),
            );
    }

    protected function getActionColumn(): Column
    {
        return Column::computed('action')
            ->exportable(false)
            ->printable(false)
            ->width(80)
            ->addClass('text-center')
            ->title('Aksi');
    }

    protected function getTimestampColumn(string $title = 'Terakhir Diupdate'): Column
    {
        return Column::make('updated_at')->title($title);
    }

    protected function filename(): string
    {
        return class_basename(static::class) . '_' . date('YmdHis');
    }
}
