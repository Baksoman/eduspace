<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Material;
use App\Models\Topic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MaterialController extends Controller
{
    /**
     * Display materials page with smart categorization
     */
    public function index(Request $request, Classroom $classroom): View
    {
        $user = $request->user();
        $membership = $classroom->members()->where('user_id', $user->id)->firstOrFail();

        // Get topics with their materials count
        $topics = $classroom->topics()
            ->withCount('materials')
            ->orderBy('order_index')
            ->get();

        // Get view mode from request (default: all)
        $viewMode = $request->get('mode', 'all');

        return view('classroom.materi', compact('classroom', 'membership', 'topics', 'viewMode'));
    }

    /**
     * Get materials data via AJAX with search and filtering
     */
    public function getMaterials(Request $request, Classroom $classroom): JsonResponse
    {
        $query = $classroom->materials()
            ->with(['uploader', 'topic'])
            ->orderBy('created_at', 'desc');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('file_name', 'like', "%{$search}%")
                  ->orWhereHas('uploader', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // View mode filter
        $mode = $request->get('mode', 'all');
        if ($mode === 'topic' && $request->filled('topic_id')) {
            $query->where('topic_id', $request->topic_id);
        } elseif ($mode === 'week' && $request->filled('week')) {
            // Week-based filtering (assuming topics are ordered by week)
            $topicIds = $classroom->topics()
                ->skip(($request->week - 1) * 1)
                ->take(1)
                ->pluck('id');
            $query->whereIn('topic_id', $topicIds);
        } elseif ($mode === 'uncategorized') {
            $query->whereNull('topic_id');
        }

        $materials = $query->get()->map(function($material) {
            return [
                'id' => $material->id,
                'title' => $material->title,
                'file_name' => $material->file_name,
                'file_size' => $material->file_size,
                'file_size_human' => $material->humanFileSize(),
                'mime_type' => $material->mime_type,
                'url' => $material->url,
                'download_url' => $material->download_url,
                'preview_url' => $material->preview_url,
                'icon' => $material->getFileIcon(),
                'uploader' => [
                    'id' => $material->uploader->id,
                    'name' => $material->uploader->name,
                    'avatar' => $material->uploader->avatar_url ?? null,
                ],
                'topic' => $material->topic ? [
                    'id' => $material->topic->id,
                    'name' => $material->topic->name,
                ] : null,
                'created_at' => $material->created_at->format('Y-m-d H:i:s'),
                'created_at_human' => $material->created_at->locale('id')->diffForHumans(),
                'formatted_date' => $material->created_at->locale('id')->format('d M Y'),
            ];
        });

        return response()->json([
            'success' => true,
            'materials' => $materials,
        ]);
    }

    /**
     * Get folder structure for current view mode
     */
    public function getFolders(Request $request, Classroom $classroom): JsonResponse
    {
        $mode = $request->get('mode', 'all');
        $folders = [];

        if ($mode === 'topic') {
            // Group by topics
            $topics = $classroom->topics()
                ->withCount('materials')
                ->with(['materials' => function($q) {
                    $q->with('uploader')->orderBy('created_at', 'desc');
                }])
                ->orderBy('order_index')
                ->get();

            foreach ($topics as $topic) {
                $folders[] = [
                    'id' => 'topic_' . $topic->id,
                    'name' => $topic->name,
                    'type' => 'topic',
                    'count' => $topic->materials_count,
                    'materials' => $topic->materials->map(function($m) {
                        return $this->formatMaterial($m);
                    }),
                ];
            }

            // Uncategorized folder
            $uncategorized = $classroom->materials()
                ->whereNull('topic_id')
                ->with('uploader')
                ->orderBy('created_at', 'desc')
                ->get();

            if ($uncategorized->count() > 0) {
                $folders[] = [
                    'id' => 'uncategorized',
                    'name' => 'Umum (Belum Terkategori)',
                    'type' => 'general',
                    'count' => $uncategorized->count(),
                    'materials' => $uncategorized->map(function($m) {
                        return $this->formatMaterial($m);
                    }),
                ];
            }
        } elseif ($mode === 'week') {
            // Group by weeks (based on topic order)
            $topics = $classroom->topics()
                ->with(['materials' => function($q) {
                    $q->with('uploader')->orderBy('created_at', 'desc');
                }])
                ->orderBy('order_index')
                ->get();

            $weekNumber = 1;
            foreach ($topics as $topic) {
                if ($topic->materials->count() > 0) {
                    $folders[] = [
                        'id' => 'week_' . $weekNumber,
                        'name' => 'Minggu ' . $weekNumber,
                        'type' => 'week',
                        'count' => $topic->materials->count(),
                        'topic_name' => $topic->name,
                        'materials' => $topic->materials->map(function($m) {
                            return $this->formatMaterial($m);
                        }),
                    ];
                    $weekNumber++;
                }
            }
        }

        return response()->json([
            'success' => true,
            'folders' => $folders,
        ]);
    }

    /**
     * Upload new material
     */
    public function upload(Request $request, Classroom $classroom): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|max:51200', // 50MB
            'topic_id' => 'nullable|exists:topics,id',
            'title' => 'nullable|string|max:255',
        ]);

        $file = $request->file('file');
        $title = $request->input('title', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        
        // Smart filename with original name
        $fileName = $file->getClientOriginalName();
        $storedPath = $file->store('materials/' . $classroom->id, 'public');

        $material = Material::create([
            'class_id' => $classroom->id,
            'topic_id' => $request->input('topic_id'),
            'uploaded_by' => $request->user()->id,
            'title' => $title,
            'file_name' => $fileName,
            'file_path' => $storedPath,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'storage_disk' => 'public',
        ]);

        $material->load(['uploader', 'topic']);

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil diunggah!',
            'material' => $this->formatMaterial($material),
        ]);
    }

    /**
     * Delete material
     */
    public function destroy(Request $request, Classroom $classroom, Material $material): JsonResponse
    {
        if ($material->class_id !== $classroom->id) {
            abort(404);
        }

        // Check permission
        if (!$classroom->isTeacherOrCoTeacher($request->user())) {
            abort(403);
        }

        // Delete file from storage
        if ($material->file_path) {
            Storage::disk($material->storage_disk)->delete($material->file_path);
        }

        $material->delete();

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil dihapus.',
        ]);
    }

    /**
     * Download material
     */
    public function download(Material $material)
    {
        return Storage::disk($material->storage_disk)->download($material->file_path, $material->file_name);
    }

    /**
     * Preview material (for supported formats)
     */
    public function preview(Material $material): JsonResponse
    {
        $content = Storage::disk($material->storage_disk)->get($material->file_path);
        
        return response()->json([
            'success' => true,
            'content' => base64_encode($content),
            'mime_type' => $material->mime_type,
        ]);
    }

    /**
     * View material in new tab (full page preview)
     */
    public function view(Material $material): View
    {
        return view('materials.preview', compact('material'));
    }

    /**
     * Show all materials from all classes (folder view)
     */
    public function indexAll(Request $request): View
    {
        $user = $request->user();
        
        // Get all classrooms where user is a member
        $classrooms = $user->classrooms()
            ->withCount('materials')
            ->having('materials_count', '>', 0)
            ->orderBy('name')
            ->get();

        return view('materials.all', compact('classrooms'));
    }

    /**
     * Show materials for specific classroom (from all materials page)
     */
    public function classroomMaterials(Request $request, Classroom $classroom): View
    {
        $user = $request->user();
        
        // Check if user is member of this classroom
        $membership = $classroom->members()->where('user_id', $user->id)->firstOrFail();
        
        // Get topics with their materials count
        $topics = $classroom->topics()
            ->withCount('materials')
            ->orderBy('order_index')
            ->get();

        // Set view mode from request (default: all)
        $viewMode = $request->get('mode', 'all');
        
        // Set flag to show back button
        $showBackButton = true;

        return view('classroom.materi', compact('classroom', 'membership', 'topics', 'viewMode', 'showBackButton'));
    }

    /**
     * Format material for JSON response
     */
    private function formatMaterial(Material $material): array
    {
        return [
            'id' => $material->id,
            'title' => $material->title,
            'file_name' => $material->file_name,
            'file_size' => $material->file_size,
            'file_size_human' => $material->humanFileSize(),
            'mime_type' => $material->mime_type,
            'url' => $material->url,
            'download_url' => $material->download_url,
            'preview_url' => $material->preview_url,
            'icon' => $material->getFileIcon(),
            'uploader' => [
                'id' => $material->uploader->id,
                'name' => $material->uploader->name,
                'avatar' => $material->uploader->avatar_url ?? null,
            ],
            'topic' => $material->topic ? [
                'id' => $material->topic->id,
                'name' => $material->topic->name,
            ] : null,
            'created_at' => $material->created_at->format('Y-m-d H:i:s'),
            'created_at_human' => $material->created_at->locale('id')->diffForHumans(),
            'formatted_date' => $material->created_at->locale('id')->format('d M Y'),
        ];
    }
}
