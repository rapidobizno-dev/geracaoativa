<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Event;
use App\Models\User;
use App\Models\Visit;

class DashboardController extends Controller
{
    public function index()
    {
        // Totais
        $totalEventos = Event::count();
        $totalUsers   = User::count();
        $totalVolunteers = 0;          // se não tiver o modelo, deixe 0
        $totalTestimonials = 0;        // se não tiver o modelo, deixe 0

        // Visitas por mês (para o gráfico de linha)
        $visitsByMonth = Visit::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Preparar array de 12 meses com os totais
        $months = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
        $visitsData = array_fill(0, 12, 0);
        foreach ($visitsByMonth as $visit) {
            $visitsData[$visit->month - 1] = $visit->total;
        }

        // Visitas por localidade (para gráfico de pizza)
        $visitsByCity = Visit::select('local', DB::raw('COUNT(*) as total'))
            ->groupBy('local')
            ->pluck('total', 'local')
            ->toArray();

        // Para evitar erro, mesmo comentado, passamos uma coleção vazia
        $recentTestimonials = collect(); // vazio

        return view('admin.dash.index', compact(
            'totalEventos',
            'totalUsers',
            'totalVolunteers',
            'totalTestimonials',
            'months',
            'visitsData',
            'visitsByCity',
            'recentTestimonials'
        ));
    }
}
