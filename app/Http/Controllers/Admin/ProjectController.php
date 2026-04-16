<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:200',
            'description'    => 'nullable|string|max:1000',
            'type'           => 'required|in:image,video',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'thumbnail'      => 'nullable|url|max:500',
            'media_file'     => 'nullable|file|mimes:mp4,mov,avi,webm|max:102400',
            'media_url'      => 'nullable|max:500',
            'is_published'   => 'nullable|boolean',
        ], $this->messages());

        $data['is_published'] = $request->has('is_published');
        $data['slug']         = Str::slug($data['title']) . '-' . time();

        // Handle thumbnail upload (local file takes priority over URL)
        if ($request->hasFile('thumbnail_file')) {
            $data['thumbnail_path'] = $request->file('thumbnail_file')->store('projects/thumbnails', 'public');
            $data['thumbnail']      = null;
        }

        // Handle media: uploaded video file OR YouTube/external URL
        if ($request->hasFile('media_file')) {
            $data['media_url']  = $request->file('media_file')->store('projects/videos', 'public');
            $data['video_type'] = 'file';
        } elseif ($request->filled('media_url')) {
            $data['video_type'] = $this->isYoutubeUrl($request->input('media_url')) ? 'youtube' : 'file';
        }

        unset($data['thumbnail_file'], $data['media_file']);

        Project::create($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'تم إضافة المشروع بنجاح.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'title'          => 'required|string|max:200',
            'description'    => 'nullable|string|max:1000',
            'type'           => 'required|in:image,video',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'thumbnail'      => 'nullable|url|max:500',
            'media_file'     => 'nullable|file|mimes:mp4,mov,avi,webm|max:102400',
            'media_url'      => 'nullable|max:500',
            'is_published'   => 'nullable|boolean',
        ], $this->messages());

        $data['is_published'] = $request->has('is_published');

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail_file')) {
            if ($project->thumbnail_path) {
                Storage::disk('public')->delete($project->thumbnail_path);
            }
            $data['thumbnail_path'] = $request->file('thumbnail_file')->store('projects/thumbnails', 'public');
            $data['thumbnail']      = null;
        }

        // Handle media upload
        if ($request->hasFile('media_file')) {
            if ($project->video_type === 'file' && $project->media_url && !$this->isUrl($project->media_url)) {
                Storage::disk('public')->delete($project->media_url);
            }
            $data['media_url']  = $request->file('media_file')->store('projects/videos', 'public');
            $data['video_type'] = 'file';
        } elseif ($request->filled('media_url')) {
            $data['video_type'] = $this->isYoutubeUrl($request->input('media_url')) ? 'youtube' : 'file';
        }

        unset($data['thumbnail_file'], $data['media_file']);

        $project->update($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'تم تحديث المشروع بنجاح.');
    }

    public function destroy(Project $project)
    {
        if ($project->thumbnail_path) {
            Storage::disk('public')->delete($project->thumbnail_path);
        }
        if ($project->video_type === 'file' && $project->media_url && !$this->isUrl($project->media_url)) {
            Storage::disk('public')->delete($project->media_url);
        }

        $project->delete();
        return redirect()->route('admin.projects.index')
            ->with('success', 'تم حذف المشروع بنجاح.');
    }

    private function isYoutubeUrl(string $url): bool
    {
        return str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be');
    }

    private function isUrl(string $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    private function messages(): array
    {
        return [
            'title.required'       => 'اسم المشروع مطلوب.',
            'type.required'        => 'نوع الوسائط مطلوب.',
            'type.in'              => 'نوع الوسائط يجب أن يكون صورة أو فيديو.',
            'thumbnail_file.image' => 'يجب أن يكون الملف المرفوع صورة.',
            'thumbnail_file.max'   => 'حجم الصورة يجب ألا يتجاوز 5 ميجابايت.',
            'media_file.mimes'     => 'صيغ الفيديو المدعومة: mp4, mov, avi, webm.',
            'media_file.max'       => 'حجم الفيديو يجب ألا يتجاوز 100 ميجابايت.',
        ];
    }
}
