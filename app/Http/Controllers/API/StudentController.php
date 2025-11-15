<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'telephone' => 'required|string|max:20',
            'bac_image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'cin_image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Créer l'étudiant
            $student = Student::create([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'telephone' => $request->telephone,
                'status' => 'pending',
            ]);

            // Upload et sauvegarder les documents
            if ($request->hasFile('bac_image')) {
                $bacPath = $request->file('bac_image')->store('documents/bac', 'public');
                Document::create([
                    'student_id' => $student->id,
                    'type' => 'bac',
                    'file_path' => $bacPath,
                ]);
            }

            if ($request->hasFile('cin_image')) {
                $cinPath = $request->file('cin_image')->store('documents/cin', 'public');
                Document::create([
                    'student_id' => $student->id,
                    'type' => 'cin',
                    'file_path' => $cinPath,
                ]);
            }

            // TODO: Traitement OCR pour extraire les données
            // $this->processOCR($student);

            return response()->json([
                'success' => true,
                'message' => 'Inscription soumise avec succès',
                'student' => $student
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'inscription: ' . $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        $students = Student::with(['documents'])->orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'students' => $students
        ]);
    }

    public function show($id)
    {
        $student = Student::with(['documents'])->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'student' => $student
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:approved,rejected',
            'rejection_reason' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $student = Student::findOrFail($id);
        $student->update([
            'status' => $request->status,
            'rejection_reason' => $request->rejection_reason,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Statut mis à jour avec succès',
            'student' => $student
        ]);
    }
}


