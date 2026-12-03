<?php

namespace App\Http\Controllers;

use App\Models\SiteEvent;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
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
     * Estadísticas anónimas del sitio para el periodo elegido (días de Bogotá).
     */
    public function index(Request $request): View
    {
        $days = in_array($request->integer('dias'), self::PERIODS, true)
            ? $request->integer('dias')
            : self::DEFAULT_PERIOD;

        $today = now(self::TIMEZONE)->startOfDay();
        $start = $today->copy()->subDays($days - 1);

        $events = SiteEvent::query()
            ->where('created_at', '>=', $start->copy()->utc())
            ->get();

        $visits = $events->where('type', SiteEvent::TYPE_VISIT);
        $whatsappClicks = $events->where('type', SiteEvent::TYPE_WHATSAPP);
        $avisameClicks = $events->where('type', SiteEvent::TYPE_AVISAME);

        return view('admin.stats', [
            'days' => $days,
            'periods' => self::PERIODS,
            'totals' => [
                'visits' => $visits->count(),
                'visitors' => $visits->pluck('visitor_hash')->filter()->unique()->count(),
                'whatsapp' => $whatsappClicks->count(),
                'avisame' => $avisameClicks->count(),
            ],
            'visitsPerDay' => $this->visitsPerDay($visits, $start, $today),
            'topPages' => $this->ranking($visits, 'path'),
            'sources' => $this->ranking($visits, 'source'),
            'devices' => $this->ranking($visits, 'device'),
            'whatsappByPage' => $this->ranking($whatsappClicks, 'path'),
            'avisameByPlan' => $this->ranking($avisameClicks, 'label'),
        ]);
    }

    /**
     * Visitas por día de Bogotá, incluyendo los días sin visitas.
     *
     * @param  Collection<int, SiteEvent>  $visits
     * @return array<string, int>
     */
    private function visitsPerDay(Collection $visits, CarbonInterface $start, CarbonInterface $today): array
    {
        $perDay = [];

        for ($day = $start->copy(); $day->lte($today); $day->addDay()) {
            $perDay[$day->toDateString()] = 0;
        }

        foreach ($visits as $visit) {
            $day = $visit->created_at->copy()->setTimezone(self::TIMEZONE)->toDateString();

            if (array_key_exists($day, $perDay)) {
                $perDay[$day]++;
            }
        }

        return $perDay;
    }

    /**
     * Conteo por valor de un campo, de mayor a menor.
     *
     * @param  Collection<int, SiteEvent>  $events
     * @return array<string, int>
     */
    private function ranking(Collection $events, string $attribute, int $limit = 10): array
    {
        return $events
            ->whereNotNull($attribute)
            ->countBy($attribute)
            ->sortDesc()
            ->take($limit)
            ->all();
    }
}
