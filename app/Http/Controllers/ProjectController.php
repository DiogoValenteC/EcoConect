<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProjectRequest;
use App\Models\Media;
use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use App\Services\MediaService;
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\User;



class ProjectController extends Controller
{
    public function create()
    {
        return view('projects.create');
    }

    public function store(StoreProjectRequest $request, MediaService $media)
    {
        $v = $request->validated();

        $project = Project::create([
            'owner_id'    => auth()->id(),
            'title'       => $v['title'],
            'slug'        => Str::slug($v['title']),
            'summary'     => $v['summary'],
            'description' => Purifier::clean($v['description']),
            'website_url' => $v['website_url'] ?? null,
        ]);

        foreach ($request->file('images', []) as $i => $f)    $media->storeImage($project, $f, $i);
        foreach ($request->file('documents', []) as $i => $f) $media->storeDocument($project, $f, $i);
        foreach ($v['video_links'] ?? [] as $i => $url) if ($url) $media->attachVideoLink($project, $url, $i);

       return redirect()
    ->route('projects.mine', ['tab' => 'owned']) // "Criados por mim"
    ->with('success', 'Projeto criado com sucesso.');
    }

    public function showAdmin(Project $project): View
    {
        // se quiser ainda permitir pré-visualização, carregue relações:
        $project->load(['media', 'creators', 'members']);

        return view('projects.admin_show', compact('project')); // ou mantenha JSON se preferir
    }
    public function home(Request $request)
    {
        // App\Http\Controllers\ProjectController.php

    $query = Project::query()
        ->where('status', 'published')
        ->with([
            'owner:id,name', // <- sem 'slug'
            'media' => fn ($m) => $m->where('type','image')->orderBy('position')->limit(1),
        ])
        ->withCount([
            'media as images_count'    => fn ($m) => $m->where('type','image'),
            'media as documents_count' => fn ($m) => $m->where('type','document'),
            'media as videos_count'    => fn ($m) => $m->where('type','video'),
        ])
        ->orderByDesc('created_at');


        $projects = $query->paginate(20)->withQueryString();

        return view('home', [
            'projects' => $projects,
            'q'        => '',      // reservado p/ futura busca
            'sort'     => 'recent',// idem
        ]);
    }

    public function show(string $slug): View
    {
        $project = Project::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->with([
                'owner:id,name',
                'media'     => fn($m) => $m->orderBy('position'),
                'creators'  => fn($c) => $c->orderBy('position'),
                'members',
            ])
            ->firstOrFail();

        $images    = $project->media->where('type','image')->values();
        $documents = $project->media->where('type','document')->values();
        $videos    = $project->media->where('type','video')->values();

        return view('projects.show', compact('project','images','documents','videos'));
    }

    // app/Http/Controllers/ProjectController.php

// app/Http/Controllers/ProjectController.php
public function index(Request $request)
{
    $q = trim((string) $request->query('q', ''));

    $projects = Project::query()
        ->where('status', 'published')
        ->when($q !== '', fn($w) => $w->where('title', 'ILIKE', "%{$q}%"))
        ->with([
            'owner:id,name,slug',
            'media' => fn($m) => $m->where('type','image')->orderBy('position')->limit(1),
        ])
        ->withCount([
            'media as images_count'    => fn($m) => $m->where('type','image'),
            'media as documents_count' => fn($m) => $m->where('type','document'),
            'media as videos_count'    => fn($m) => $m->where('type','video'),
        ])
        ->orderByDesc('created_at')
        ->paginate(20)
        ->withQueryString();

    // ← além de $request->ajax(), confira um flag "fragment"
    if ($request->ajax() || $request->boolean('fragment')) {
        return view('projects._list', ['projects' => $projects, 'q' => $q]);
    }

    return view('projects.index', ['projects' => $projects, 'q' => $q]);
}



    // Meus projetos (exige auth) – só do usuário logado
    public function mine(Request $request)
{
    $user = $request->user();

    // pegue como string "normal"
    $tab = $request->query('tab', 'owned');               // <-- simples
    // ou: $tab = (string) $request->string('tab', 'owned'); // equivalente

    $with = [
        'media' => fn ($m) => $m->where('type', 'image')
                                ->orderBy('position')
                                ->limit(1),
    ];

    $withCount = [
        'media as images_count'    => fn ($m) => $m->where('type', 'image'),
        'media as documents_count' => fn ($m) => $m->where('type', 'document'),
        'media as videos_count'    => fn ($m) => $m->where('type', 'video'),
    ];

    $base = Project::query()
        ->when(
            $tab === 'owned',
            // Criados por mim
            fn ($q) => $q->where('owner_id', $user->id),

            // Participo (sou membro na pivot) — não traz os que eu mesmo criei
            fn ($q) => $q->whereHas('collaborators', function ($qq) use ($user) {
                        $qq->where('users.id', $user->id)
                           ->where('project_user.status', 'accepted');
                    })
                    ->where('owner_id', '!=', $user->id)
        );

    $projects = $base->with($with)
        ->withCount($withCount)
        ->orderByDesc('created_at')
        ->paginate(20)
        ->withQueryString();

    return view('projects.mine', compact('projects', 'tab'));
}


    
    // app/Http/Controllers/ProjectController.php

public function edit(string $slug)
{
    $project = Project::where('slug', $slug)
        ->with([
            'media'     => fn($q) => $q->orderBy('position'),
            'creators'  => fn($q) => $q->orderBy('position'),
            'members:id,name',
        ])
        ->firstOrFail();

    $this->authorize('update', $project);

    $images    = $project->media->where('type','image')->values();
    $documents = $project->media->where('type','document')->values();
    $videos    = $project->media->where('type','video')->values();

    $allUsers  = \App\Models\User::select('id','name')->orderBy('name')->get();

    return view('projects.edit', compact('project','images','documents','videos','allUsers'));
}

    
public function update(UpdateProjectRequest $request, string $slug)
{
    $project = Project::where('slug', $slug)->firstOrFail();
    $this->authorize('update', $project);

    DB::transaction(function () use ($request, $project) {
        // ----- campos básicos -----
        $project->title       = $request->string('title');
        $project->summary     = $request->string('summary');
        $project->description = \Purifier::clean($request->input('description'));
        $project->website_url = $request->input('website_url');
        $project->status      = $request->input('status'); // draft|published
        $project->save();

        // ===========================
        // >>> NÃO SALVAR mais CREATORS <<<
        // ===========================

        // ----- vídeos (links) -----
        $project->media()->where('type', 'video')->delete();
        foreach (($request->input('video_links') ?? []) as $i => $url) {
            if ($url) {
                $project->media()->create([
                    'type'          => 'video',
                    'path'          => $url,
                    'is_external'   => true,
                    'original_name' => null,
                    'mime'          => 'text/url',
                    'size'          => 0,
                    'position'      => $i,
                ]);
            }
        }

        // ----- uploads: imagens -----
        $posImg = (int) ($project->media()->where('type', 'image')->max('position') ?? 0);
        foreach ($request->file('images', []) as $file) {
            $path = $file->store("projects/{$project->id}/images", 'public');
            $project->media()->create([
                'type'          => 'image',
                'path'          => $path,
                'is_external'   => false,
                'original_name' => $file->getClientOriginalName(),
                'mime'          => $file->getClientMimeType(),
                'size'          => $file->getSize(),
                'position'      => ++$posImg,
            ]);
        }

        // ----- uploads: documentos -----
        $posDoc = (int) ($project->media()->where('type', 'document')->max('position') ?? 0);
        foreach ($request->file('documents', []) as $file) {
            $path = $file->store("projects/{$project->id}/documents", 'public');
            $project->media()->create([
                'type'          => 'document',
                'path'          => $path,
                'is_external'   => false,
                'original_name' => $file->getClientOriginalName(),
                'mime'          => $file->getClientMimeType(),
                'size'          => $file->getSize(),
                'position'      => ++$posDoc,
            ]);
        }

        // ----- equipe (única fonte de verdade) -----
        $ids = collect($request->input('collaborators', []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();

        $project->collaborators()->sync(
            $ids->mapWithKeys(fn (int $id) => [
                $id => ['status' => 'accepted', 'role' => 'member']
            ])->all()
        );
    });

    return redirect()
        ->route('projects.show', $project->slug)
        ->with('success', 'Projeto atualizado com sucesso.');
}

    public function destroyMedia(string $slug, Media $media)
{
    $project = Project::where('slug', $slug)->firstOrFail();
    $this->authorize('deleteMedia', $project);

    abort_unless($media->project_id === $project->id, 404);

    DB::transaction(function () use ($media) {
        if (!$media->is_external && $media->path && Storage::exists($media->path)) {
            Storage::delete($media->path);
        }
        $media->delete();
    });

    return back()->with('success', 'Mídia removida.');
}

    public function destroy(string $slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        $this->authorize('delete', $project);

        // ...excluir projeto
    }

    // app/Http/Controllers/ProjectController.php

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $projects = Project::query()
            ->where('status', 'published')
            ->when($q !== '', function ($w) use ($q) {
                // Postgres: ILIKE (case-insensitive)
                $w->where('title', 'ILIKE', "%{$q}%");
            })
            ->with([
                'owner:id,name,slug',
                'media' => fn ($m) => $m->where('type','image')->orderBy('position')->limit(1),
            ])
            ->withCount([
                'media as images_count'    => fn ($m) => $m->where('type','image'),
                'media as documents_count' => fn ($m) => $m->where('type','document'),
                'media as videos_count'    => fn ($m) => $m->where('type','video'),
            ])
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        // Se a requisição for AJAX, devolve só o HTML da lista
        if ($request->ajax()) {
            return view('projects._list', compact('projects'));
        }

        // fallback (acesso direto): renderiza a página completa
        return view('projects.index', [
            'projects' => $projects,
            'q'        => $q,
        ]);
    }


}
