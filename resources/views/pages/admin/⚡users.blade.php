<?php

use App\Billing\PlanResolver;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new #[Title('Users')] class extends Component {
    use WithPagination;

    /** Throw-away accounts created by the public demo (DemoController). */
    private const DEMO_EMAILS = '%@demo.seattrim.invalid';

    #[Url] public string $search = '';
    #[Url] public string $sort = 'created_at';
    #[Url] public string $dir = 'desc';
    #[Url] public bool $hideDemo = true;

    public function mount(): void
    {
        $this->authorize('superAdmin');
    }

    public function updated(string $name): void
    {
        if (in_array($name, ['search', 'hideDemo'], true)) {
            $this->resetPage();
        }
    }

    public function sortBy(string $column): void
    {
        if ($this->sort === $column) {
            $this->dir = $this->dir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort = $column;
            $this->dir = 'asc';
        }
    }

    /** @return Builder<User> */
    public function query(): Builder
    {
        $query = User::query()->with(['organizations' => fn ($q) => $q->orderBy('name'), 'organizations.subscriptions']);

        if ($this->hideDemo) {
            $query->where('email', 'not like', self::DEMO_EMAILS);
        }
        if (trim($this->search) !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(fn (Builder $q) => $q->where('email', 'like', $term)->orWhere('name', 'like', $term));
        }

        $sort = in_array($this->sort, ['name', 'email', 'created_at'], true) ? $this->sort : 'created_at';
        $dir = $this->dir === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($sort, $dir)->orderBy('id', $dir);
    }

    /** @return LengthAwarePaginator<int, User> */
    #[Computed]
    public function users(): LengthAwarePaginator
    {
        // Re-checked on every request: Livewire updates do not pass through the route's `can` middleware.
        $this->authorize('superAdmin');

        return $this->query()->paginate(25);
    }

    /** Plan name from the eager-loaded subscriptions (no query per row). */
    public function planName(Organization $organization): string
    {
        return PlanResolver::forSubscription(
            $organization->subscriptions->where('type', 'default')->sortByDesc('id')->first()
        )->name;
    }
}; ?>

<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <flux:heading size="xl">{{ __('Users') }}</flux:heading>
            <flux:text class="mt-1">{{ trans_choice(':n user|:n users', $this->users->total(), ['n' => $this->users->total()]) }}</flux:text>
        </div>
        <div class="flex flex-wrap items-center gap-4">
            <flux:checkbox wire:model.live="hideDemo" :label="__('Hide demo users')" />
            <flux:input wire:model.live.debounce.400ms="search" icon="magnifying-glass" :placeholder="__('Search name or email')" class="w-72" clearable />
        </div>
    </div>

    <flux:table :paginate="$this->users">
        <flux:table.columns>
            <flux:table.column sortable :sorted="$sort === 'name'" :direction="$dir" wire:click="sortBy('name')">{{ __('Name') }}</flux:table.column>
            <flux:table.column sortable :sorted="$sort === 'email'" :direction="$dir" wire:click="sortBy('email')">{{ __('Email') }}</flux:table.column>
            <flux:table.column>{{ __('Organizations') }}</flux:table.column>
            <flux:table.column>{{ __('Two-factor') }}</flux:table.column>
            <flux:table.column sortable :sorted="$sort === 'created_at'" :direction="$dir" wire:click="sortBy('created_at')">{{ __('Joined') }}</flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse ($this->users as $user)
                <flux:table.row :key="$user->id" data-test="user-row">
                    <flux:table.cell class="font-medium">{{ $user->name ?: '—' }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex items-center gap-2">
                            <span>{{ $user->email }}</span>
                            @if ($user->hasVerifiedEmail())
                                <flux:badge size="sm" color="green">{{ __('Verified') }}</flux:badge>
                            @else
                                <flux:badge size="sm" color="amber">{{ __('Unverified') }}</flux:badge>
                            @endif
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>
                        @forelse ($user->organizations as $organization)
                            <div class="flex items-center gap-2 py-0.5">
                                <span>{{ $organization->name }}</span>
                                <flux:badge size="sm">{{ $organization->pivot->role->label() }}</flux:badge>
                                <flux:text class="text-xs">{{ $this->planName($organization) }}</flux:text>
                            </div>
                        @empty
                            <span class="text-zinc-400">{{ __('None') }}</span>
                        @endforelse
                    </flux:table.cell>
                    <flux:table.cell>
                        @if ($user->two_factor_confirmed_at)
                            <flux:badge size="sm" color="green">{{ __('On') }}</flux:badge>
                        @else
                            <span class="text-zinc-400">{{ __('Off') }}</span>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>
                        <span title="{{ $user->created_at?->toDayDateTimeString() }}">{{ $user->created_at?->toFormattedDateString() }}</span>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="text-center text-zinc-500">{{ __('No users match this search.') }}</flux:table.cell>
                </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
