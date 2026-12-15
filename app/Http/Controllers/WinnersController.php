<?php

namespace App\Http\Controllers;

use App\Models\Audience;
use App\Models\AwardDraw;
use App\Models\Category;
use App\Models\CategoryWinner;
use App\Models\Company;
use App\Models\LandingPageSection;
use App\Models\Sponsor;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WinnersController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(LandingPageSection::isHomeMode(LandingPageSection::HOME_RESULTS), 404);

        return view('winners', $this->payload($request));
    }

    /**
     * @return array<string, mixed>
     */
    public function payload(Request $request): array
    {
        $audienceId = session('audience_id');
        $audience = $audienceId ? Audience::find($audienceId) : null;

        $year = $request->get('year');
        $categoryId = $request->get('category');
        $search = $request->get('search');

        $query = CategoryWinner::with(['category', 'company'])
            ->whereHas('category', function ($q) {
                $q->where('is_active', true);
            });

        if ($year) {
            $query->where('year', $year);
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($search) {
            $query->whereHas('company', function ($q) use ($search) {
                $q->where('legal_name', 'like', "%{$search}%")
                    ->orWhere('trade_name', 'like', "%{$search}%");
            });
        }

        $categoriesWithWinners = $query->get()->sortBy(fn ($w) => mb_strtolower($w->company->legal_name));

        foreach ($categoriesWithWinners as $winner) {
            $winnerVotes = $winner->company->votes()
                ->where('category_id', $winner->category_id)
                ->count();
            $totalCategoryVotes = Vote::where('category_id', $winner->category_id)->count();
            $winner->votes_percentage = $totalCategoryVotes > 0
                ? round(($winnerVotes / $totalCategoryVotes) * 100, 1)
                : 0;
        }

        $totalVotes = $year ? Vote::whereYear('created_at', $year)->count() : Vote::count();
        $totalCompanies = Company::count();
        $totalCategories = Category::where('is_active', true)->count();

        $availableYears = CategoryWinner::selectRaw('DISTINCT year')
            ->orderBy('year', 'desc')
            ->pluck('year');

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $sponsors = Sponsor::active()->ordered()->get();

        $awardDraws = AwardDraw::with(['award', 'audience'])
            ->where('status', 'completed')
            ->where('show_on_home', true)
            ->orderBy('drawn_at', 'desc')
            ->get();

        return [
            'winners' => $categoriesWithWinners,
            'categoriesWithWinners' => $categoriesWithWinners,
            'audience' => $audience,
            'totalVotes' => $totalVotes,
            'totalCompanies' => $totalCompanies,
            'totalCategories' => $totalCategories,
            'availableYears' => $availableYears,
            'categories' => $categories,
            'sponsors' => $sponsors,
            'awardDraws' => $awardDraws,
            'year' => $year,
            'categoryId' => $categoryId,
            'search' => $search,
        ];
    }
}
