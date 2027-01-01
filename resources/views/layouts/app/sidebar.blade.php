<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-slate-200 bg-white">
            <flux:sidebar.header class="border-b border-slate-100 pb-4">
                <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}" class="flex items-center gap-2.5" wire:navigate>
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">
                        N
                    </div>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold tracking-tight text-slate-900">NAVIGATION</div>
                        <div class="text-[10px] font-medium uppercase tracking-wider text-slate-500">Workforce ERP</div>
                    </div>
                </a>
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group :heading="__('Overview')" class="grid">
                    <flux:sidebar.item icon="home" :href="Route::has('dashboard') ? route('dashboard') : url('/dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group :heading="__('Workforce')" class="grid">
                    @if (Route::has('clients.index'))
                        <flux:sidebar.item icon="building-office-2" :href="route('clients.index')" :current="request()->routeIs('clients.*')" wire:navigate>
                            {{ __('Client Management') }}
                        </flux:sidebar.item>
                    @endif
                    @if (Route::has('contracts.index'))
                        <flux:sidebar.item icon="document-check" :href="route('contracts.index')" :current="request()->routeIs('contracts.*')" wire:navigate>
                            {{ __('Contracts & POs') }}
                        </flux:sidebar.item>
                    @endif
                    @if (Route::has('employees.index'))
                        <flux:sidebar.item icon="users" :href="route('employees.index')" :current="request()->routeIs('employees.*')" wire:navigate>
                            {{ __('Employees') }}
                        </flux:sidebar.item>
                    @endif
                    @if (Route::has('onboarding.checklists'))
                        <flux:sidebar.item icon="clipboard-document-check" :href="route('onboarding.checklists')" :current="request()->routeIs('onboarding.*')" wire:navigate>
                            {{ __('Onboarding Checklists') }}
                        </flux:sidebar.item>
                    @endif
                    @if (Route::has('offer-letters.index'))
                        <flux:sidebar.item icon="document-text" :href="route('offer-letters.index')" :current="request()->routeIs('offer-letters.*')" wire:navigate>
                            {{ __('Offer Letters') }}
                        </flux:sidebar.item>
                    @endif
                    @if (Route::has('offers.approvals'))
                        <flux:sidebar.item icon="check-badge" :href="route('offers.approvals')" :current="request()->routeIs('offers.*')" wire:navigate>
                            {{ __('Offer Approvals') }}
                        </flux:sidebar.item>
                    @endif
                </flux:sidebar.group>

                <flux:sidebar.group :heading="__('Operations')" class="grid">
                    @if (Route::has('attendances.index'))
                        <flux:sidebar.item icon="calendar-days" :href="route('attendances.index')" :current="request()->routeIs('attendances.*')" wire:navigate>
                            {{ __('Attendance') }}
                        </flux:sidebar.item>
                    @endif
                    @if (Route::has('payrolls.index'))
                        <flux:sidebar.item icon="banknotes" :href="route('payrolls.index')" :current="request()->routeIs('payrolls.*')" wire:navigate>
                            {{ __('Payroll') }}
                        </flux:sidebar.item>
                    @endif
                    @if (Route::has('billing.console'))
                        <flux:sidebar.item icon="receipt-percent" :href="route('billing.console')" :current="request()->routeIs('billing.*')" wire:navigate>
                            {{ __('Billing & Invoicing') }}
                        </flux:sidebar.item>
                    @elseif (Route::has('invoices.index'))
                        <flux:sidebar.item icon="receipt-percent" :href="route('invoices.index')" :current="request()->routeIs('invoices.*')" wire:navigate>
                            {{ __('Billing & Invoicing') }}
                        </flux:sidebar.item>
                    @endif
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="border-b border-slate-200 bg-white lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
            <flux:spacer />
            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.group>
                        <flux:menu.item :href="Route::has('profile.edit') ? route('profile.edit') : '#'" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>