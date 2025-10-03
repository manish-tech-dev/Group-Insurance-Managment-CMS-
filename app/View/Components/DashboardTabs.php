<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;
class DashboardTabs extends Component
{
    /**
     * Create a new component instance.
     */
    public array $tabs;

    public function __construct()
    {
        $this->tabs = $this->getTabs();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.dashboard-tabs');
    }

    public function getTabs(): array
    {
        $loginUserRole = Auth::user()->role->name;
        $allTabs = [
            'broker' => [
                ['label' => 'Employees', 'icon' => 'M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z', 'tab' => 'employees'],
                // ['label' => 'HR Accounts', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'hr'],
                ['label' => 'All Raised Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'allRequests'],
                ['label' => 'Approved Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'approvedRequests'],
                ['label' => 'Closed Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'closedRequests'],
            ],
            'organization' => [
                ['label' => 'Employees', 'icon' => 'M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z', 'tab' => 'employees'],
                ['label' => 'HR Accounts', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'hr'],
                ['label' => 'All Raised Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'allRequests'],
                ['label' => 'Approved Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'approvedRequests'],
                ['label' => 'Closed Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'closedRequests'],
            ],
            'hr' => [
                ['label' => 'Employees', 'icon' => 'M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z', 'tab' => 'employees'],
                ['label' => 'All Raised Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'allRequests'],
                ['label' => 'Approved Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'approvedRequests'],
                ['label' => 'Closed Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'closedRequests'],
            ],
            'employee' => [
                ['label' => 'Employees', 'icon' => 'M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z', 'tab' => 'employees'],
                ['label' => 'All Raised Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'allRequests'],
                ['label' => 'Approved Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'approvedRequests'],
                ['label' => 'Closed Requests', 'icon' => 'M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z', 'tab' => 'closedRequests'],
            ]
        ];
        return $allTabs[$loginUserRole] ?? [];
    }
}
