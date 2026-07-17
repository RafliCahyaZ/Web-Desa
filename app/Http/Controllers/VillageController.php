<?php

namespace App\Http\Controllers;

use App\Models\VillageContent;
use Illuminate\Http\Request;

class VillageController extends Controller
{
    public function show()
    {
        $content = VillageContent::first();

        if (! $content) {
            $content = VillageContent::create([
                'name' => 'Web Desa',
                'description' => 'Selamat datang di website desa kami.',
                'vision' => 'Terwujud desa maju dan mandiri.',
                'mission' => 'Melayani masyarakat dengan transparan dan cepat.',
            ]);
        }

        return response()->json($content);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
        ]);

        $content = VillageContent::first();

        if (! $content) {
            $content = VillageContent::create($data);
        } else {
            $content->update($data);
        }

        return response()->json([
            'message' => 'Village content updated',
            'data' => $content,
        ]);
    }
}
