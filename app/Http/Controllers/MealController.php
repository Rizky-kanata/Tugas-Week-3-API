<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MealController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('search');
        $area = $request->input('area');
        $category = $request->input('category');

        $meals = [];
        $areas = [];
        $categories = [];

        try {
            // Ambil daftar area dan kategori untuk filter dropdown
            $areaResponse = Http::get('https://www.themealdb.com/api/json/v1/1/list.php?a=list');
            $categoryResponse = Http::get('https://www.themealdb.com/api/json/v1/1/list.php?c=list');

            $areas = collect($areaResponse['meals'] ?? [])->pluck('strArea')->toArray();
            $categories = collect($categoryResponse['meals'] ?? [])->pluck('strCategory')->toArray();

            // --- Pencarian berdasarkan input ---
            if ($query) {
                // Jika user hanya ketik 1 huruf → pakai search by first letter
                if (strlen($query) === 1) {
                    $response = Http::get("https://www.themealdb.com/api/json/v1/1/search.php?f={$query}");
                } else {
                    // Jika lebih panjang → cari berdasarkan nama
                    $response = Http::get("https://www.themealdb.com/api/json/v1/1/search.php?s={$query}");
                }
                $meals = $response->json()['meals'] ?? [];

            } elseif ($area) {
                // --- Filter berdasarkan area (negara) ---
                $response = Http::get("https://www.themealdb.com/api/json/v1/1/filter.php?a={$area}");
                $meals = $response->json()['meals'] ?? [];

            } elseif ($category) {
                // --- Filter berdasarkan kategori ---
                $response = Http::get("https://www.themealdb.com/api/json/v1/1/filter.php?c={$category}");
                $meals = $response->json()['meals'] ?? [];

            } else {
                // --- Jika tidak ada pencarian/filter: tampilkan semua (A–C) ---
                $letters = ['a', 'b', 'c', 'd', 'e']; // bisa ditambah sampai z
                $allMeals = [];

                foreach ($letters as $letter) {
                    $response = Http::get("https://www.themealdb.com/api/json/v1/1/search.php?f={$letter}");
                    $data = $response->json()['meals'] ?? [];
                    $allMeals = array_merge($allMeals, $data);
                }

                $meals = $allMeals;
            }

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }

        // --- Group berdasarkan negara (area) agar rapi di tampilan ---
        $groupedMeals = collect($meals)->groupBy('strArea');

        return view('meals.index', compact('meals', 'groupedMeals', 'areas', 'categories', 'query', 'area', 'category'));
    }

    public function show($id)
    {
        try {
            $response = Http::get("https://www.themealdb.com/api/json/v1/1/lookup.php?i={$id}");
            $meal = $response->json()['meals'][0] ?? null;
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memuat detail makanan.');
        }

        return view('meals.show', compact('meal'));
    }
}
