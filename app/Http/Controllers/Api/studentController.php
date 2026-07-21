<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class studentController extends Controller
{
    public function index()
    {
        $students = Student::paginate(10);

        return StudentResource::collection($students);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:student,email',
            'password' => 'required|string|min:8',
            'phone' => 'required|digits:10',
            'language' => 'required|in:English,Spanish,French',
        ]);

        $student = Student::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'],
            'language' => $data['language'],
        ]);

        return response()->json([
            'message' => 'Estudiante creado',
            'student' => new StudentResource($student),
        ], 201);
    }

    public function show(Student $student)
    {
        return response()->json([
            'student' => new StudentResource($student),
        ], 200);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('student', 'email')->ignore($student->id)],
            'password' => 'required|string|min:8',
            'phone' => 'required|digits:10',
            'language' => 'required|in:English,Spanish,French',
        ]);

        $student->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'],
            'language' => $data['language'],
        ]);

        return response()->json([
            'message' => 'Estudiante actualizado',
            'student' => new StudentResource($student),
        ], 200);
    }

    public function updatePartial(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => ['sometimes', 'email', Rule::unique('student', 'email')->ignore($student->id)],
            'password' => 'sometimes|string|min:8',
            'phone' => 'sometimes|digits:10',
            'language' => 'sometimes|in:English,Spanish,French',
        ]);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $student->update($data);

        return response()->json([
            'message' => 'Estudiante actualizado parcialmente',
            'student' => new StudentResource($student),
        ], 200);
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'message' => 'Estudiante eliminado',
        ], 200);
    }
}
