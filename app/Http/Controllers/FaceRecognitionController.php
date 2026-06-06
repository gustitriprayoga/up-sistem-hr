<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\FaceRecognition\FaceRecognitionService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class FaceRecognitionController extends Controller
{
    protected FaceRecognitionService $faceService;

    public function __construct(FaceRecognitionService $faceService)
    {
        $this->faceService = $faceService;
        $this->middleware('auth');
    }

    /**
     * Get face enrollment status
     */
    public function getStatus(): JsonResponse
    {
        try {
            $user = auth()->user()->userDetail;
            $status = $this->faceService->getEnrollmentStatus($user->id);
            
            return response()->json([
                'success' => true,
                'status' => $status,
                'enrolled' => $user->hasFaceEnrolled(),
                'consent' => $user->face_recognition_consent,
                'enrollment_photos' => $user->face_enrollment_photos,
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting face status', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error getting status',
            ], 500);
        }
    }

    /**
     * Accept privacy consent
     */
    public function acceptConsent(): JsonResponse
    {
        try {
            $user = auth()->user()->userDetail;
            $success = $this->faceService->acceptConsent($user->id);
            
            if (!$success) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to accept consent',
                ], 400);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Consent accepted',
            ]);
        } catch (\Exception $e) {
            Log::error('Error accepting consent', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error accepting consent',
            ], 500);
        }
    }

    /**
     * Enroll face
     */
    public function enroll(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'face_descriptor' => 'required|array|size:128',
                'photo' => 'required|string', // base64
            ]);
            
            $user = auth()->user()->userDetail;
            
            // Convert array strings to floats
            $descriptor = array_map('floatval', $request->face_descriptor);
            
            $success = $this->faceService->enrollFace(
                $user->id,
                $descriptor,
                $request->photo
            );
            
            if (!$success) {
                return response()->json([
                    'success' => false,
                    'message' => 'Enrollment failed',
                ], 400);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Face enrolled successfully',
                'enrollment_photos' => $user->fresh()->face_enrollment_photos,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error enrolling face', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error enrolling face',
            ], 500);
        }
    }

    /**
     * Verify face for attendance
     */
    public function verify(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'face_descriptor' => 'required|array|size:128',
                'photo' => 'required|string', // base64
            ]);
            
            $user = auth()->user()->userDetail;
            
            // Convert array strings to floats
            $descriptor = array_map('floatval', $request->face_descriptor);
            
            $result = $this->faceService->verifyAttendance(
                $user->id,
                $descriptor,
                $request->photo
            );
            
            if ($result['success']) {
                return response()->json($result);
            }
            
            return response()->json($result, 401);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error verifying face', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error verifying face',
                'confidence' => 0,
            ], 500);
        }
    }

    /**
     * Delete face data (right to be forgotten)
     */
    public function deleteFaceData(): JsonResponse
    {
        try {
            $user = auth()->user()->userDetail;
            $success = $this->faceService->deleteFaceData($user->id);
            
            if (!$success) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete face data',
                ], 400);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Face data deleted',
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting face data', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error deleting face data',
            ], 500);
        }
    }
}
