<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\Phone\PhoneNumberService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PhoneNumberController extends Controller
{
    public function index(Request $request, PhoneNumberService $phoneNumberService)
    {
        $phones = Customer::query()->pluck('phone');

        $rows = $phones
            ->map(fn (string $phone) => $phoneNumberService->transform($phone));

        if ($request->filled('country')) {
            $rows = $rows->where('country', $request->string('country')->toString());
        }

        if ($request->filled('state')) {
            $rows = $rows->where('state', $request->string('state')->toString());
        }

        $countries = $phones
            ->map(fn (string $phone) => $phoneNumberService->transform($phone)->country)
            ->filter(fn ($country) => $country !== 'Unknown')
            ->unique()
            ->sort()
            ->values();

        $paginatedRows = $this->paginateCollection($rows->values(), 10, $request);

        return view('phone-numbers.index', [
            'rows' => $paginatedRows,
            'countries' => $countries,
            'selectedCountry' => $request->get('country', ''),
            'selectedState' => $request->get('state', ''),
        ]);
    }

    private function paginateCollection($items, int $perPage, Request $request): LengthAwarePaginator
    {
        $page = (int) $request->get('page', 1);
        $total = $items->count();
        $results = $items->slice(($page - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator(
            $results,
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );
    }
}
