<?php

namespace App;

use Illuminate\Support\Facades\DB;

class Diagnosis
{
    private const WEIGHTS = [0, 1, 0.8, 0.6, 0.4, -0.2, -0.4, -0.6, -0.8, -1];

    public function store(array $conditions): ?int
    {
        $symptoms = [];
        foreach ($conditions as $condition) {
            if (preg_match('/^([1-9][0-9]*)_([1-9])$/D', $condition, $parts)) {
                $symptoms[(int) $parts[1]] ??= (int) $parts[2];
            }
        }

        $symptoms = array_intersect_key($symptoms, DB::table('gejala')
            ->whereIn('kode_gejala', array_keys($symptoms))
            ->pluck('kode_gejala', 'kode_gejala')->all());
        $rules = DB::table('basis_pengetahuan')
            ->join('penyakit', 'basis_pengetahuan.kode_penyakit', '=', 'penyakit.kode_penyakit')
            ->whereIn('kode_gejala', array_keys($symptoms))
            ->orderBy('kode_pengetahuan')
            ->get(['basis_pengetahuan.kode_penyakit', 'kode_gejala', 'mb', 'md']);

        $scoresBySign = [];
        foreach ($rules as $rule) {
            $score = ($rule->mb - $rule->md) * self::WEIGHTS[$symptoms[$rule->kode_gejala]];
            $sign = $score < 0 ? 'negative' : 'positive';
            $current = $scoresBySign[$rule->kode_penyakit][$sign] ?? 0.0;
            $remaining = $score < 0 ? 1 + $current : 1 - $current;
            $scoresBySign[$rule->kode_penyakit][$sign] = $current + $score * $remaining;
        }

        $scores = [];
        foreach ($scoresBySign as $disease => $group) {
            $positive = $group['positive'] ?? 0.0;
            $negative = $group['negative'] ?? 0.0;
            $denominator = 1 - min(abs($positive), abs($negative));
            $scores[$disease] = $denominator > 0 ? ($positive + $negative) / $denominator : 0.0;
        }

        $scores = array_filter($scores, static fn (float $score) => $score > 0);
        if (!$scores) {
            return null;
        }

        arsort($scores, SORT_NUMERIC);
        $scores = array_map(static fn (float $score) => number_format($score, 4, '.', ''), $scores);
        $topDisease = array_key_first($scores);

        return DB::table('hasil')->insertGetId([
            'tanggal' => now()->format('Y-m-d H:i:s'),
            'gejala' => serialize($symptoms),
            'penyakit' => serialize($scores),
            'hasil_id' => $topDisease,
            'hasil_nilai' => $scores[$topDisease],
        ], 'id_hasil');
    }
}
