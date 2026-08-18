<?php

namespace App\DataTables;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class ExpenseDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Expense> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('owner_name',function($row){
                return $row->vehicle->owner_name;
            })
            ->addColumn('action', function ($row) {
                return view('admin.expenses.action', ['expense' => $row]);
            })
            // ->addColumn('vehicle_name', function ($expense) {
            //     return $expense->vehicle->model ?? '-';
            // })
            // ->addColumn('category_name', function ($expense) {
            //     return $expense->category->name ?? '-';
            // })
            ->editColumn('date', function ($row) {
                return $row->date->format('d-m-Y');
            })
            ->filterColumn('vehicle_name',function($query,$keyword){
                $query->where('vehicles.model','like',"%{$keyword}%");
            })
            ->filterColumn('category_name',function($query,$keyword){
                $query->where('categories.name','like',"%{$keyword}%");
            })

            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Expense>
     */
    public function query(Expense $model): QueryBuilder
    {
        return $model->newQuery()
            ->select('expenses.*', 'vehicles.model as vehicle_name', 'categories.name as category_name')
            ->leftJoin('vehicles', 'vehicles.id', '=', 'expenses.vehicle_id')
            ->leftJoin('categories', 'categories.id', '=', 'expenses.category_id')
            ->orderBy('id','desc');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('expense-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->pageLength(5)
            ->parameters([
                'stateSave' => true,
            ])
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('pdf'),
                Button::make('print'),
                Button::make('reset'),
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
                ->width(30)
                ->addClass('text-center'),

            Column::make('vehicle_name')
                ->title('Vehicle')
                ->width(150)
                ->searchable(true)
                ->orderable(false),
    
            Column::make('owner_name')
                ->title('Owner')
                ->orderable(false),


            Column::make('category_name')
                ->title('Category')
                ->searchable(true)
                ->orderable(false),

            Column::make('amount')
                ->orderable(false),
            Column::make('date')
                ->orderable(false),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(130)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Expense_' . date('YmdHis');
    }
}
