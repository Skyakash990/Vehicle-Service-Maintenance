<?php

namespace App\DataTables;

use App\Models\Service;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class UsersDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Service> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('owner', function ($row) {
                // dd($row->vehicle);
                return $row->vehicle->owner_name ?? 'N/A';
            })
            ->addColumn('model', function ($row) {
                return $row->vehicle->model ?? 'N/A';
            })
            // ->addColumn('vehicle', function ($row) {
            //     return $row->vehicle->brand . ' ' . $row->vehicle->model ?? 'N/A';
            // })
            ->editColumn('end_service_date', function ($row) {
                return $row->end_service_date ? $row->end_service_date->format('d-m-Y') : 'N/A';
            })
            ->editColumn('start_service_date', function ($row) {
                return $row->start_service_date ? $row->start_service_date->format('d-m-Y') : 'N/A';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d-m-Y');
            })
            ->editColumn('updated_at', function ($row) {
                return $row->updated_at->format('d-m-Y');
            })
            ->editColumn('service_type', function ($row) {
                return $row->category->type;
            })
            ->addColumn('action', function ($row) {
                return view('admin.services.action', ['service' => $row]);
            })

            ->setRowId('id');
    }
    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Service>
     */
    public function query(Service $model): QueryBuilder
    {
        return $model->newQuery()->with(['vehicle.user'])->orderBy('id', 'desc');
    }
    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('services-table')
            // ->addTableClass('table table-bordered table-striped')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->selectStyleSingle()
            ->pageLength(6)
            ->parameters([
                'stateSave' => true,
                'dom'=>'Bfrtip'
            ])
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                // Button::make('reset'),
                // Button::make('reload')
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('Sr.No')
                ->orderable(false)
                ->searchable(false)
                ->addClass('text-center'),
            Column::make('owner')->title('Owner Name'),
            Column::make('model')->title('Car Model')
                ->orderable(false),
            Column::make('service_type')->title('Service'),
            Column::make('start_service_date')->title('Start Date')
                ->orderable(false),
            Column::make('end_service_date')->title('End Date')
                ->orderable(false),
            Column::make('cost')
                ->orderable(false),
            Column::make('description')
                ->orderable(false),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }
    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Users_' . date('YmdHis');
    }
}
