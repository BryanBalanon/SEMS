<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;

class PDFService
{
    /**
     * Generate PDF for reservation management
     */
    public static function generateReservationReport($reservations, $filters = [])
    {
        $data = [
            'reservations' => $reservations,
            'filters' => $filters,
            'generated_at' => now()->format('F d, Y \a\t g:i A'),
            'title' => 'Reservation Management Report'
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.reservation-report', $data);
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf;
    }

    /**
     * Generate PDF for equipment management
     */
    public static function generateEquipmentReport($equipment, $filters = [])
    {
        $data = [
            'equipment' => $equipment,
            'filters' => $filters,
            'generated_at' => now()->format('F d, Y \a\t g:i A'),
            'title' => 'Equipment Management Report'
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.equipment-report', $data);
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf;
    }

    /**
     * Generate PDF for maintenance management
     */
    public static function generateMaintenanceReport($maintenanceRecords, $filters = [])
    {
        $data = [
            'maintenanceRecords' => $maintenanceRecords,
            'filters' => $filters,
            'generated_at' => now()->format('F d, Y \a\t g:i A'),
            'title' => 'Maintenance Management Report'
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.maintenance-report', $data);
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf;
    }
}
