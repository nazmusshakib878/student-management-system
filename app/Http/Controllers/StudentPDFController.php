<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Student;

class StudentPDFController extends Controller
{
    // Show the student details page
    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', ['students' => $student]);
    }

//     // Generate and download PDF
/*     public function downloadPDF($id)
    {
        $student = Student::findOrFail($id);

        $pdf = Pdf::loadView('students.pdf', ['students' => $student]);
        return $pdf->download('student_details.pdf');
    }*/
}
