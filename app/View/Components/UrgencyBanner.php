<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class UrgencyBanner extends Component
{
    public function __construct(
        public Collection $urgentAssignments
    ) {}

    public function render(): View
    {
        return view('components.urgency-banner');
    }

    public function shouldDisplay(): bool
    {
        return $this->urgentAssignments->isNotEmpty();
    }
}
