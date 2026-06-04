<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DietaryExport;
use App\Exports\RegistrantsExport;
use App\Exports\SeatingPlanExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function registrants()
    {
        return Excel::download(new RegistrantsExport(), 'inscrits_gala.xlsx');
    }

    public function seating()
    {
        return Excel::download(new SeatingPlanExport(), 'plan_de_salle.xlsx');
    }

    public function dietary()
    {
        return Excel::download(new DietaryExport(), 'regimes_alimentaires.xlsx');
    }
}
