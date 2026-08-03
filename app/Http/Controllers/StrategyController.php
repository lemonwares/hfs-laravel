<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StrategyController extends Controller
{
    private array $strategies = [
        'Retail Investor' => [
            'Capital Preservation' => [
                'title'       => 'Capital Shield Strategy',
                'risk'        => 'Very Low',
                'primary'     => '75% Fixed Income',
                'secondary'   => '20% Cash Reserves',
                'alternative' => '5% Blue-Chip Equities',
                'description' => 'Tailored for retail investors seeking a safe harbor for their capital. By focusing heavily on short-term government securities and premium commercial papers, we ensure your wealth is protected against inflation while generating stable, compounding returns.',
            ],
            'Optimizing Returns' => [
                'title'       => 'Balanced Yield Maximizer',
                'risk'        => 'Medium',
                'primary'     => '50% Equities & Real Estate',
                'secondary'   => '40% Securities',
                'alternative' => '10% Liquid Cash',
                'description' => 'A strategic blend designed to grow your principal steadily. We allocate assets between highly stable treasury instruments and dividend-paying equities to optimize your active yields without taking on excessive market volatility.',
            ],
            'Long-term Wealth Building' => [
                'title'       => 'Generational Wealth Incubator',
                'risk'        => 'Medium-High',
                'primary'     => '60% Diversified Equities',
                'secondary'   => '30% Real Estate Assets',
                'alternative' => '10% Government Bonds',
                'description' => 'Focused on long-term capital appreciation. We harness the compound power of high-quality equities and early-stage real estate structures, making wealth-building accessible, structured, and resilient over a 5 to 10-year horizon.',
            ],
        ],
        'High-Net-Worth Individual (HNI)' => [
            'Capital Preservation' => [
                'title'       => 'Sovereign Wealth Preserver',
                'risk'        => 'Low',
                'primary'     => '60% Institutional Papers',
                'secondary'   => '30% Prime Real Estate',
                'alternative' => '10% Liquid Funds',
                'description' => 'Designed for high-net-worth portfolios where capital preservation is paramount. We focus on structured sovereign bonds, Grade-A commercial papers, and inflation-hedging real estate syndicates that yield passive cash flow while keeping absolute volatility low.',
            ],
            'Optimizing Returns' => [
                'title'       => 'Structured Alpha Portfolio',
                'risk'        => 'Medium-High',
                'primary'     => '45% Co-investment Real Estate',
                'secondary'   => '35% Focused Equities',
                'alternative' => '20% Fixed Yields',
                'description' => 'A premium, actively managed model seeking to outperform benchmark indices. We lever custom opportunities in commercial paper issuances and real estate land bank expansions to deliver strong double-digit annual returns.',
            ],
            'Long-term Wealth Building' => [
                'title'       => 'Dynastic Estate Builder',
                'risk'        => 'Medium',
                'primary'     => '55% Prime Real Estate Syndicates',
                'secondary'   => '30% Structured Equities',
                'alternative' => '15% Private Credit',
                'description' => 'For legacy creation and multi-generational security. We construct concentrated holdings in cash-flowing real estate developments, blue-chip domestic equities, and private placements that align with your long-term wealth transfer goals.',
            ],
        ],
        'Institution' => [
            'Capital Preservation' => [
                'title'       => 'Institutional Treasury Shield',
                'risk'        => 'Very Low',
                'primary'     => '80% Sovereign Debt (T-Bills)',
                'secondary'   => '15% High-Grade CP',
                'alternative' => '5% Call Deposits',
                'description' => 'A highly liquid, maximum-security treasury allocation model matching institutional liquidity requirements. Designed to hedge corporate capital reserves against inflation using high-grade federal instruments and top-tier bank placements.',
            ],
            'Optimizing Returns' => [
                'title'       => 'Corporate Surplus Catalyst',
                'risk'        => 'Medium',
                'primary'     => '50% Commercial Debt & CP',
                'secondary'   => '30% Real Estate Credit',
                'alternative' => '20% Capital Markets',
                'description' => 'Optimized for corporate balance sheets looking to maximize yields on reserve cash. We implement structured commercial paper purchases and high-yield institutional credit partnerships that match corporate maturity profiles.',
            ],
            'Long-term Wealth Building' => [
                'title'       => 'Endowment Perpetual Growth',
                'risk'        => 'Medium-High',
                'primary'     => '40% Capital Market Equities',
                'secondary'   => '40% Structured Real Estate',
                'alternative' => '20% Long-Term Bonds',
                'description' => 'Designed for perpetual-horizon institutional endowments and pension reserves. A resilient portfolio built across diverse growth instruments, aiming for inflation-plus-6% benchmarks to build permanent wealth.',
            ],
        ],
    ];

    public function analyze(Request $request)
    {
        $validated = $request->validate([
            'profile' => 'required|string',
            'goal'    => 'required|string',
            'asset'   => 'required|string',
        ]);

        $profile  = $validated['profile'];
        $goal     = $validated['goal'];
        $asset    = $validated['asset'];

        $strategy = $this->strategies[$profile][$goal]
            ?? $this->strategies['Retail Investor']['Capital Preservation'];

        return response()->json([
            'title'       => $strategy['title'],
            'risk'        => $strategy['risk'],
            'primary'     => $strategy['primary'],
            'secondary'   => $strategy['secondary'],
            'alternative' => $strategy['alternative'],
            'description' => $strategy['description'],
            'profile'     => $profile,
            'goal'        => $goal,
            'asset'       => $asset,
        ]);
    }
}
