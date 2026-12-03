<?php

namespace App\Http\Controllers;

use App\Models\SiteEvent;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AdminStatsController extends Controller
{
    /**
     * Periodos disponibles, en días.
     *
     * @var list<int>
     */
    private const PERIODS = [7, 30, 90];

    private const DEFAULT_PERIOD = 30;

    private const TIMEZONE = 'America/Bogota';

    /**
     * Campos por los que se puede agrupar (nunca vienen del usuario).
     *
     * @var list<string>
     */
    private const GROUPABLE_COLUMNS = ['path', 'source', 'device', 'label'];

    /**
     * Estadísticas anónimas del sitio para el periodo elegido (días de Bogotá).
     * Los conteos se hacen en la base de datos para no cargar cada evento en memoria.
     */
    public function index(Request $request): View
    {
        $days = in_array($request->integer('dias'), self::PERIODS, true)
            ? $request->integer('dias')
            : self::DEFAULT_PERIOD;

        $today = now(self::TIMEZONE)->startOfDay();
        $start = $today->copy()->subDays($days - 1);
        $since = $start->copy()->utc();

        $countsByType = $this->eventsSince($since)
            ->selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->toBase()
            ->pluck('total', 'type');

        return view('admin.stats', [
            'days' => $days,
            'periods' => self::PERIODS,
            'totals' => [
                'visits' => (int) ($countsByType[SiteEvent::TYPE_VISIT] ?? 0),
                'visitors' => $this->eventsSince($since, SiteEvent::TYPE_VISIT)->distinct()->count('visitor_hash'),
                'whatsapp' => (int) ($countsByType[SiteEvent::TYPE_WHATSAPP] ?? 0),
                'avisame' => (int) ($countsByType[SiteEvent::TYPE_AVISAME] ?? 0),
            ],
            'visitsPerDay' => $this->visitsPerDay($since, $start, $today),
            'topPages' => $this->ranking($since, SiteEvent::TYPE_VISIT, 'path'),
            'sources' => $this->ranking($since, SiteEvent::TYPE_VISIT, 'source'),
            'devices' => $this->ranking($since, SiteEvent::TYPE_VISIT, 'device'),
            'whatsappByPage' => $this->ranking($since, SiteEvent::TYPE_WHATSAPP, 'path'),
            'avisameByPlan' => $this->ranking($since, SiteEvent::TYPE_AVISAME, 'label'),
        ]);
    }

    /**
     * @return Builder<SiteEvent>
     */
    private function eventsSince(CarbonInterface $since, ?string $type = null): Builder
    {
        return SiteEvent::query()
            ->where('created_at', '>=', $since)
            ->when($type !== null, fn (Builder $query) => $query->where('type', $type));
    }

    /**
     * Visitas por día de Bogotá, incluyendo los días sin visitas.
     *
     * @return array<string, int>
     */
    private function visitsPerDay(CarbonInterface $since, CarbonInterface $start, CarbonInterface $today): array
    {
        $perDay = [];

        for ($day = $start->copy(); $day->lte($today); $day->addDay()) {
            $perDay[$day->toDateString()] = 0;
        }

        $timestamps = $this->eventsSince($since, SiteEvent::TYPE_VISIT)->toBase()->pluck('created_at');

        foreach ($timestamps as $timestamp) {
            $day = Carbon::parse($timestamp, 'UTC')->setTimezone(self::TIMEZONE)->toDateString();

            if (array_key_exists($day, $perDay)) {
                $perDay[$day]++;
            }
        }

        return $perDay;
    }

    /**
     * Conteo por valor de un campo, de mayor a menor (máximo 10).
     *
     * @return array<string, int>
     */
    private function ranking(CarbonInterface $since, string $type, string $column, int $limit = 10): array
    {
        abort_unless(in_array($column, self::GROUPABLE_COLUMNS, true), 500);

        return $this->eventsSince($since, $type)
            ->whereNotNull($column)
            ->selectRaw("{$column} as value, count(*) as total")
            ->groupBy($column)
            ->orderByDesc('total')
            ->orderBy($column)
            ->limit($limit)
            ->toBase()
            ->pluck('total', 'value')
            ->map(fn (mixed $total): int => (int) $total)
            ->all();
    }
}
