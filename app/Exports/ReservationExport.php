<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReservationExport implements FromCollection, WithHeadings
{
    use Exportable;

    private $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data);
    }

    public function headings(): array
    {
        return [
            'Kalendorius','Data','Laikas','Vardas, Pavardė','Tel.','El. paštas','Suma','Statusas','Komentaras','Žaidėjai','Šventė','Filmavimas','Naujienos','Sąskaita','Kalendorius'
        ];
    }

}
