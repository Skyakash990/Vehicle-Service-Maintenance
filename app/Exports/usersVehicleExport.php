<?php

namespace App\Exports;

use App\Models\Vehicle;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;


class usersVehicleExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $select_all;
    protected $ids;
    public function __construct($select_all = false, $ids = null)
    {
        $this->select_all = $select_all;
        $this->ids = is_array($ids) ? $ids : (!empty($ids) ? explode(',', $ids) : []);
    }
    public function collection()
    {
        $query = Vehicle::query();
        if (!$this->select_all && !empty($this->ids)) {
            $query->whereIn('id', $this->ids);
        }
        return $query->get([
            'owner_name',
            'vehicle_type',
            'brand',
            'model',
            'vehicle_purchase_date',
            'rc_proof',
            'registration_number',
        ]);
    }
    
    public function headings(): array
    {
        return [
            'Owner Name',
            'Vehicle Type',
            'Brand',
            'Model',
            'Purchase Date',
            'RC Proof',
            'Registration Number',
        ];
    }
}
