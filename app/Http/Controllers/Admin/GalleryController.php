<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class GalleryController extends Controller
{

     public function __construct()
    {
        $this->middleware('role:admin,editor')->except('index');
    }

    public function index()
    {
        $galleries = Gallery::orderByDesc('id')->get();
        return view('admin.galleries.list.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create.index');
    }


  public function store(Request $request)
{
    $request->validate([
        'title'    => 'required|string|max:255',
        'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'images'   => 'required|array',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // 🔥 CAPA
    $coverPath = null;

    if ($request->hasFile('image')) {
        $coverPath = $request->file('image')
            ->store('galleries/covers', 'public');
    }

    // 1. Criar galeria com CAPA
    $gallery = Gallery::create([
        'title' => $request->title,
        'slug'  => Str::slug($request->title),
        'image' => $coverPath,
    ]);

    // 2. Imagens da galeria
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {

            if ($image->isValid()) {

                $path = $image->store('galleries/img', 'public');

                $gallery->images()->create([
                    'gallery_id'  => $gallery->id,
                    'image_path'  => $path
                ]);
            }
        }
    }

    return redirect()->route('admin.galleries.list')
        ->with('success', 'Galeria criada com sucesso.');
}



    public function show(Gallery $gallery)
    {
        return view('admin.galleries.detail.index', compact('gallery'));
    }


    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit.index', compact('gallery'));
    }

   public function update(Request $request, Gallery $gallery)
{
    $request->validate([
        'title'    => 'required|string|max:255',
        'images'   => 'nullable|array',
        'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // 1. Atualiza apenas os dados básicos da galeria
    $gallery->update([
        'title' => $request->title,

    ]);

    // 2. Adiciona as novas imagens à tabela gallery_images
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            if ($image->isValid()) {
                $extension = $image->extension();
                $imageName = md5($image->getClientOriginalName() . microtime()) . '.' . $extension;

                // Guarda o ficheiro no storage e obtém o caminho
                $path = $image->storeAs('galleries/img', $imageName, 'public');

                // Cria o registo na tabela relacionada (gallery_images)
                $gallery->images()->create([
                    'gallery_id' =>$gallery->id,
                    'image_path' => $path
                ]);
            }
        }
    }

    return redirect()->route('admin.galleries.list')->with('success', 'Galeria atualizada com sucesso!');
}


  public function destroy(Gallery $gallery)
{
    foreach ($gallery->images as $img) {
        if (Storage::disk('public')->exists($img->image_path)) {
            Storage::disk('public')->delete($img->image_path);
        }
    }

    $gallery->delete();

    return redirect()->route('admin.galleries.list')
        ->with('success', 'Galeria eliminada com sucesso!');
}

    public function deleteImage($id)
{
    $image =GalleryImage::findOrFail($id);

    if (Storage::disk('public')->exists($image->image_path)) {
        Storage::disk('public')->delete($image->image_path);
    }

    $image->delete();

    return back()->with('success', 'Imagem removida com sucesso!');
}
}
