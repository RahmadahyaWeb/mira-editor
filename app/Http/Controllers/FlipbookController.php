<?php

namespace App\Http\Controllers;

use App\Models\Flipbook;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FlipbookController extends Controller
{
    public function editor($slug = null)
    {
        if ($slug) {
            $flipbook = Flipbook::where('slug', $slug)->first();
        } else {
            $flipbook = Flipbook::first();
        }

        // Jika tidak ada flipbook, buat flipbook baru default
        if (! $flipbook) {
            $flipbook = Flipbook::create([
                'slug' => Str::uuid(),
                'page_width' => 360,
                'page_height' => 540,
                'pages' => [['html' => '', 'bg' => '']],
            ]);
        }

        return view('editor', compact('flipbook'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'slug' => 'required',
            'page_width' => 'required|integer',
            'page_height' => 'required|integer',
            'pages' => 'required|array',
        ]);

        Flipbook::updateOrCreate(
            ['slug' => $request->slug],
            [
                'page_width' => $request->page_width,
                'page_height' => $request->page_height,
                'pages' => $request->pages,
            ]
        );

        return response()->json([
            'preview_url' => route('flipbook.preview', $request->slug),
        ]);
    }

    public function preview($slug)
    {
        $flipbook = Flipbook::where('slug', $slug)->firstOrFail();

        return view('preview', compact('flipbook'));
    }

    public function upload_image(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
        ]);

        $filename = Str::uuid().'.'.$request->file('image')->extension();

        $path = $request->file('image')
            ->storeAs('flipbook', $filename, 'public');

        return response()->json([
            'url' => asset('storage/'.$path),
        ]);
    }

    public function resetAll($slug)
    {
        $flipbook = Flipbook::where('slug', $slug)->firstOrFail();
        $flipbook->pages = [['html' => '', 'bg' => '']];
        $flipbook->save();

        return response()->json([
            'message' => 'Semua halaman telah direset',
        ]);
    }
}
