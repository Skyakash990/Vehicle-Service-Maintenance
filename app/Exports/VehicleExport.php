<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class VehicleExport implements FromView
{
    protected $vehicle;
    protected $totalExpenseAmount;
    protected $totalServiceCost;

    public function __construct($vehicle, $totalExpenseAmount, $totalServiceCost)
    {
        $this->vehicle = $vehicle;
        $this->totalExpenseAmount = $totalExpenseAmount;
        $this->totalServiceCost = $totalServiceCost;
    }

    public function view(): \Illuminate\Contracts\View\View
    {
        return view('admin.vehicles.excel', [
            'vehicle' => $this->vehicle,
            'totalExpenseAmount' => $this->totalExpenseAmount,
            'totalServiceCost' => $this->totalServiceCost,
        ]);
    }
}
