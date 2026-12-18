<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\FoundItMockData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    private function publicItems(): array
    {
        return array_map(function (array $item): array {
            unset($item['private_identifying_details']);

            return $item;
        }, FoundItMockData::items());
    }

    public function landing(): View
    {
        $items = $this->publicItems();

        return view('pages.landing', [
            'recentItems' => array_slice($items, 0, 6),
            'categories' => FoundItMockData::categories(),
            'locations' => FoundItMockData::locations(),
        ]);
    }

    // --- User Portal Pages ---
    public function userDashboard(Request $request): View
    {
        /** @var User $authUser */
        $authUser = $request->user();
        $mockUser = FoundItMockData::currentUser();
        $items = FoundItMockData::items();
        $claims = FoundItMockData::claims();
        $notifications = FoundItMockData::userNotifications();

        $myLost = array_values(array_filter($items, fn ($i) => $i['reporter_id'] === $mockUser['id'] && $i['type'] === 'LOST'));
        $myFound = array_values(array_filter($items, fn ($i) => $i['reporter_id'] === $mockUser['id'] && $i['type'] === 'FOUND'));
        $myClaims = array_values(array_filter($claims, fn ($c) => $c['claimant_id'] === $mockUser['id']));

        return view('pages.user.dashboard', [
            'user' => [
                'id' => $authUser->id,
                'full_name' => $authUser->name,
                'email' => $authUser->email,
                'phone' => $authUser->phone ?? 'Not set',
                'department' => $authUser->department ?? 'Campus Member',
                'student_id' => $authUser->student_id ?? 'ID #'.$authUser->id,
                'initials' => $authUser->initials(),
                'created_at' => $authUser->created_at?->format('Y-m-d') ?? now()->format('Y-m-d'),
            ],
            'myLostCount' => count($myLost),
            'myFoundCount' => count($myFound),
            'pendingClaimsCount' => count(array_filter($myClaims, fn ($c) => in_array($c['status'], ['PENDING', 'APPROVED']) && ! $c['recovery_recorded'])),
            'recoveredCount' => count(array_filter($myClaims, fn ($c) => $c['recovery_recorded'])),
            'recentReports' => array_merge($myLost, $myFound),
            'recentClaims' => array_slice($myClaims, 0, 3),
            'notifications' => array_slice($notifications, 0, 4),
        ]);
    }

    public function browseItems(Request $request): View
    {
        return view('pages.user.browse', [
            'items' => $this->publicItems(),
            'categories' => array_values(array_filter(FoundItMockData::categories(), fn ($c) => $c['is_active'])),
            'locations' => FoundItMockData::locations(),
            'initialQuery' => $request->string('q')->toString(),
            'initialType' => strtoupper($request->string('type')->toString()),
            'initialCategory' => $request->string('category')->toString(),
        ]);
    }

    public function itemDetail(int $id): View
    {
        $items = $this->publicItems();
        $item = collect($items)->firstWhere('id', $id) ?? $items[0];
        $related = array_values(array_filter($items, fn ($i) => $i['id'] !== $item['id'] && $i['category_id'] === $item['category_id']));

        return view('pages.user.item-detail', [
            'item' => $item,
            'relatedItems' => array_slice($related, 0, 3),
        ]);
    }

    public function reportLost(): View
    {
        return view('pages.user.report-lost', [
            'categories' => array_values(array_filter(FoundItMockData::categories(), fn ($c) => $c['is_active'])),
            'locations' => FoundItMockData::locations(),
        ]);
    }

    public function reportFound(): View
    {
        return view('pages.user.report-found', [
            'categories' => array_values(array_filter(FoundItMockData::categories(), fn ($c) => $c['is_active'])),
            'locations' => FoundItMockData::locations(),
        ]);
    }

    public function userClaims(): View
    {
        $mockUser = FoundItMockData::currentUser();
        $myClaims = array_values(array_filter(FoundItMockData::claims(), fn ($c) => $c['claimant_id'] === $mockUser['id']));
        $foundItems = array_values(array_filter(FoundItMockData::items(), fn ($i) => $i['type'] === 'FOUND' && $i['status'] === 'OPEN'));

        return view('pages.user.claims', [
            'claims' => $myClaims,
            'claimableItems' => $foundItems,
        ]);
    }

    public function myReports(): View
    {
        $mockUser = FoundItMockData::currentUser();
        $myItems = array_values(array_filter(FoundItMockData::items(), fn ($i) => $i['reporter_id'] === $mockUser['id']));

        return view('pages.user.my-reports', [
            'reports' => $myItems,
            'categories' => array_values(array_filter(FoundItMockData::categories(), fn ($c) => $c['is_active'])),
            'locations' => FoundItMockData::locations(),
        ]);
    }

    public function userNotifications(): View
    {
        return view('pages.user.notifications', [
            'notifications' => FoundItMockData::userNotifications(),
        ]);
    }

    public function userProfile(Request $request): View
    {
        /** @var User $authUser */
        $authUser = $request->user();

        return view('pages.user.profile', [
            'user' => $authUser,
        ]);
    }

    // --- Admin Portal Pages ---
    public function adminDashboard(): View
    {
        $items = FoundItMockData::items();
        $claims = FoundItMockData::claims();
        $recoveries = FoundItMockData::recoveries();

        return view('pages.admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'lost' => count(array_filter($items, fn ($i) => $i['type'] === 'LOST')),
                'found' => count(array_filter($items, fn ($i) => $i['type'] === 'FOUND')),
                'pending_claims' => count(array_filter($claims, fn ($c) => $c['status'] === 'PENDING')),
                'approved_claims' => count(array_filter($claims, fn ($c) => $c['status'] === 'APPROVED')),
                'recoveries' => count($recoveries),
            ],
            'recentReports' => array_slice($items, 0, 5),
            'recentClaims' => array_slice($claims, 0, 4),
            'activity' => FoundItMockData::adminActivity(),
        ]);
    }

    public function adminItems(): View
    {
        return view('pages.admin.items', [
            'items' => FoundItMockData::items(),
            'categories' => FoundItMockData::categories(),
            'locations' => FoundItMockData::locations(),
        ]);
    }

    public function adminClaims(): View
    {
        return view('pages.admin.claims', [
            'claims' => FoundItMockData::claims(),
        ]);
    }

    public function adminRecoveries(Request $request): View
    {
        $awaitingHandover = array_values(array_filter(
            FoundItMockData::claims(),
            fn ($c) => $c['status'] === 'APPROVED' && ! $c['recovery_recorded']
        ));

        /** @var User $admin */
        $admin = $request->user();

        return view('pages.admin.recoveries', [
            'awaitingHandover' => $awaitingHandover,
            'recoveries' => FoundItMockData::recoveries(),
            'admin' => [
                'full_name' => $admin->name,
            ],
        ]);
    }

    public function adminCategories(): View
    {
        return view('pages.admin.categories', [
            'categories' => FoundItMockData::categories(),
        ]);
    }

    public function adminLocations(): View
    {
        return view('pages.admin.locations', [
            'locations' => FoundItMockData::locations(),
        ]);
    }

    public function adminNotifications(): View
    {
        return view('pages.admin.notifications', [
            'notifications' => FoundItMockData::adminNotifications(),
        ]);
    }

    public function adminProfile(Request $request): View
    {
        /** @var User $admin */
        $admin = $request->user();

        return view('pages.admin.profile', [
            'admin' => $admin,
        ]);
    }
}
