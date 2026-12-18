{{-- resources/views/layouts/app/sidebar/⚡administration.blade.php --}}

@php
    $administrationNeedsAttention = \App\Support\Navigation\AdminAttention::administration();
    $referenceNeedsAttention = \App\Support\Navigation\AdminAttention::reference();
    $htmlViewAuditNeedsAttention = \App\Support\Navigation\AdminAttention::htmlViewAudit();

    $attentionDotClass =
        "relative after:pointer-events-none after:absolute after:right-3 after:top-3 after:size-2 after:rounded-full after:bg-red-500 after:content-['']";
@endphp

<flux:sidebar.group
    class="{{ $administrationNeedsAttention ? $attentionDotClass : '' }} mt-4 grid"
    :heading="__('Administration')"
    icon="settings-2"
    @class([
        'sidebar-group-attention-dot' => $htmlViewAuditNeedsAttention,
    ])
    expandable
    :expanded="request()->routeIs('admin.*')"
>
    {{-- Admin -> users --}}
    <flux:sidebar.item
        icon="users"
        :href="route('admin.users')"
        :current="request()->routeIs('admin.users')"
        wire:navigate
    >
        {{ __('Users') }}
    </flux:sidebar.item>

    {{-- Admin -> persons --}}
    <flux:sidebar.item
        icon="id-card"
        :href="route('admin.people')"
        :current="request()->routeIs('admin.people')"
        wire:navigate
    >
        {{ __('Persons') }}
    </flux:sidebar.item>

    {{-- Admin -> clients --}}
    <flux:sidebar.item
        icon="building-2"
        :href="route('admin.clients')"
        :current="request()->routeIs('admin.clients')"
        wire:navigate
    >
        {{ __('Clients') }}
    </flux:sidebar.item>

    {{-- Admin -> roles --}}
    <flux:sidebar.item
        icon="shield-check"
        :href="route('admin.roles')"
        :current="request()->routeIs('admin.roles')"
        wire:navigate
    >
        {{ __('ui.labels.roles') }}
    </flux:sidebar.item>

    {{-- Admin -> permissions --}}
    <flux:sidebar.item
        icon="key-round"
        :href="route('admin.permissions')"
        :current="request()->routeIs('admin.permissions')"
        wire:navigate
    >
        {{ __('Permissions') }}
    </flux:sidebar.item>

    {{-- Admin -> translation workbench (group) --}}
    <flux:sidebar.group
        class="grid"
        :heading="__('Translation Workbench')"
        icon="flask-conical"
        expandable
        :expanded="request()->routeIs(
            'admin.translation-workbench*',
            'admin.translations',
            'admin.translation-statistics',
            'admin.translation-sub-languages',
            'admin.translation-usage',
            'admin.translation-lang-ballast',
        )"
    >
        {{-- Admin -> translation workbench -> entries --}}
        <flux:sidebar.item
            icon="table-cells"
            :href="route('admin.translation-workbench')"
            :current="request()->routeIs('admin.translation-workbench')"
            wire:navigate
        >
            {{ __('Workbench') }}
        </flux:sidebar.item>

        {{-- Admin -> translation workbench -> workflow --}}
        <flux:sidebar.item
            icon="route"
            :href="route('admin.translation-workbench.workflow')"
            :current="request()->routeIs('admin.translation-workbench.workflow')"
            wire:navigate
        >
            {{ __('ui.nouns.workflow') }}
        </flux:sidebar.item>

        {{-- Admin -> translation workbench -> management --}}
        <flux:sidebar.item
            icon="table-cells"
            :href="route('admin.translations')"
            :current="request()->routeIs('admin.translations')"
            wire:navigate
        >
            {{ __('Management (Legacy)') }}
        </flux:sidebar.item>

        {{-- Admin -> translation workbench -> sub-languages --}}
        <flux:sidebar.item
            icon="languages"
            :href="route('admin.translation-sub-languages')"
            :current="request()->routeIs('admin.translation-sub-languages')"
            wire:navigate
        >
            {{ __('Sub-Languages') }}
        </flux:sidebar.item>

        {{-- Admin -> translation workbench -> usage --}}
        <flux:sidebar.item
            icon="scan-search"
            :href="route('admin.translation-usage')"
            :current="request()->routeIs('admin.translation-usage')"
            wire:navigate
        >
            {{ __('admin.translation_list.modal.usage') }}
        </flux:sidebar.item>

        {{-- Admin -> translation workbench -> lang ballast --}}
        <flux:sidebar.item
            icon="archive-x"
            :href="route('admin.translation-lang-ballast')"
            :current="request()->routeIs('admin.translation-lang-ballast')"
            wire:navigate
        >
            {{ __('Lang Ballast') }}
        </flux:sidebar.item>

        {{-- Admin -> translation workbench -> statistics --}}
        <flux:sidebar.item
            icon="chart-bar"
            :href="route('admin.translation-statistics')"
            :current="request()->routeIs('admin.translation-statistics')"
            wire:navigate
        >
            {{ __('Statistics') }}
        </flux:sidebar.item>

        {{-- Retired: translation workbench -> old. Kept for reference.
        <flux:sidebar.item
            icon="archive"
            :href="route('admin.translation-workbench.old')"
            :current="request()->routeIs('admin.translation-workbench.old')"
            wire:navigate
        >
            {{ __('Old Workbench') }}
        </flux:sidebar.item>
        --}}

        {{-- Retired: translation workbench -> raw data. Kept for reference.
        <flux:sidebar.item
            icon="database"
            :href="route('admin.translation-workbench.raw-data')"
            :current="request()->routeIs('admin.translation-workbench.raw-data')"
            wire:navigate
        >
            {{ __('Raw-Data') }}
        </flux:sidebar.item>
        --}}

        {{-- Admin -> translation workbench -> raw data new --}}
        <flux:sidebar.item
            icon="database"
            :href="route('admin.translation-workbench.raw-data-new')"
            :current="request()->routeIs('admin.translation-workbench.raw-data-new')"
            wire:navigate
        >
            {{ __('Raw Data') }}
        </flux:sidebar.item>

        {{-- Admin -> translation workbench -> settings --}}
        <flux:sidebar.item
            icon="settings"
            :href="route('admin.translation-workbench.settings')"
            :current="request()->routeIs('admin.translation-workbench.settings')"
            wire:navigate
        >
            {{ __('Settings') }}
        </flux:sidebar.item>
    </flux:sidebar.group>

    @if (app()->isLocal() && auth()->user()?->hasVerifiedEmail() && auth()->user()->hasAnyRole(['Admin', 'Super-Admin']))
        @php
            $galleryAvailable = Storage::disk('local')->exists('playwright/hardcopies/index.html');
            $reportAvailable = Storage::disk('local')->exists('playwright/report/index.html');
        @endphp
        <flux:sidebar.group
            class="grid"
            :heading="__('Playwright')"
            icon="monitor-activity"
            expandable
            :expanded="request()->routeIs('admin.playwright.*')"
        >
            <flux:sidebar.item
                icon="image"
                :href="$galleryAvailable ? route('admin.playwright.gallery', ['file' => 'index.html']) : null"
                :disabled="! $galleryAvailable"
                class="disabled:opacity-50"
                target="_blank"
                rel="noopener noreferrer"
            >
                {{ __('Gallery') }}
            </flux:sidebar.item>
            <flux:sidebar.item
                icon="file-chart-column"
                :href="$reportAvailable ? route('admin.playwright.report', ['file' => 'index.html']) : null"
                :disabled="! $reportAvailable"
                class="disabled:opacity-50"
                target="_blank"
                rel="noopener noreferrer"
            >
                {{ __('Report') }}
            </flux:sidebar.item>
        </flux:sidebar.group>
    @endif

    {{-- Admin -> TW-Graph (group) --}}
    <flux:sidebar.group
        class="grid"
        :heading="__('TW-Graph')"
        icon="route"
        expandable
        :expanded="request()->routeIs('admin.tw-graph.*')"
    >
        <flux:sidebar.item
            icon="book-open"
            :href="route('admin.tw-graph.documentation')"
            :current="request()->routeIs('admin.tw-graph.documentation')"
            wire:navigate
        >
            {{ __('Documentation') }}
        </flux:sidebar.item>

        <flux:sidebar.item
            icon="clipboard-check"
            :href="route('admin.tw-graph.diagnostics')"
            :current="request()->routeIs('admin.tw-graph.diagnostics')"
            wire:navigate
        >
            {{ __('Diagnostics') }}
        </flux:sidebar.item>

        {{-- Admin -> TW-Graph -> Data Driven --}}
        <flux:sidebar.group
            class="grid"
            :heading="__('Data Driven')"
            icon="database"
            expandable
            :expanded="request()->routeIs('admin.tw-graph.data-driven.*')"
        >
            <flux:sidebar.item
                icon="table-cells"
                :href="route('admin.tw-graph.data-driven.datasets')"
                :current="request()->routeIs('admin.tw-graph.data-driven.datasets')"
                wire:navigate
            >
                {{ __('Datasets') }}
            </flux:sidebar.item>
        </flux:sidebar.group>

        {{-- Admin -> TW-Graph -> Samples --}}
        <flux:sidebar.group
            class="grid"
            :heading="__('Samples')"
            icon="file-text"
            expandable
            :expanded="request()->routeIs('admin.tw-graph.samples.*')"
        >
            <flux:sidebar.item
                icon="file-text"
                :href="route('admin.tw-graph.samples.resume-a-einstein')"
                :current="request()->routeIs('admin.tw-graph.samples.resume-a-einstein')"
                wire:navigate
            >
                {{ __('Resume A. Einstein') }}
            </flux:sidebar.item>

            <flux:sidebar.item
                icon="bug"
                :href="route('admin.tw-graph.samples.bug-lifecycle')"
                :current="request()->routeIs('admin.tw-graph.samples.bug-lifecycle')"
                wire:navigate
            >
                {{ __('Bug Lifecycle') }}
            </flux:sidebar.item>

            <flux:sidebar.item
                icon="package-check"
                :href="route('admin.tw-graph.samples.order-lifecycle')"
                :current="request()->routeIs('admin.tw-graph.samples.order-lifecycle')"
                wire:navigate
            >
                {{ __('Order Lifecycle') }}
            </flux:sidebar.item>

            <flux:sidebar.item
                icon="map"
                :href="route('admin.tw-graph.samples.project-roadmap')"
                :current="request()->routeIs('admin.tw-graph.samples.project-roadmap')"
                wire:navigate
            >
                {{ __('Project Roadmap') }}
            </flux:sidebar.item>

            <flux:sidebar.item
                icon="git-branch"
                :href="route('admin.tw-graph.samples.translation-migration')"
                :current="request()->routeIs('admin.tw-graph.samples.translation-migration')"
                wire:navigate
            >
                {{ __('Translation Migration') }}
            </flux:sidebar.item>

            <flux:sidebar.item
                icon="file-text"
                :href="route('admin.tw-graph.samples.idea-to-paper')"
                :current="request()->routeIs('admin.tw-graph.samples.idea-to-paper')"
                wire:navigate
            >
                {{ __('Idea To Paper') }}
            </flux:sidebar.item>
        </flux:sidebar.group>
    </flux:sidebar.group>

    {{-- Admin -> app settings --}}
    <flux:sidebar.item
        icon="settings"
        :href="route('admin.app-settings')"
        :current="request()->routeIs('admin.app-settings')"
        wire:navigate
    >
        {{ __('ui.app-settings') }}
    </flux:sidebar.item>

    {{-- Admin -> logs --}}
    <flux:sidebar.group
        class="grid"
        :heading="__('Logs')"
        icon="scroll-text"
        expandable
        :expanded="request()->routeIs('admin.logs.*')"
    >
        {{-- Admin -> logs -> activity log --}}
        <flux:sidebar.item
            icon="activity"
            :href="route('admin.logs.activity-log')"
            :current="request()->routeIs('admin.logs.activity-log')"
            wire:navigate
        >
            {{ __('ui.activity-log') }}
        </flux:sidebar.item>
    </flux:sidebar.group>

    {{-- Admin -> reference --}}
    <flux:sidebar.group
        class="{{ $referenceNeedsAttention ? $attentionDotClass : '' }} grid"
        :heading="__('Reference')"
        icon="globe"
        @class([
            'sidebar-group-attention-dot' => $htmlViewAuditNeedsAttention,
        ])
        expandable
        :expanded="request()->routeIs('admin.country-references') || request()->routeIs('admin.flag-references') || request()->routeIs('admin.html-view-audit')"
    >

        {{-- Admin -> reference -> countries --}}
        <flux:sidebar.item
            icon="globe"
            :href="route('admin.country-references')"
            :current="request()->routeIs('admin.country-references')"
            wire:navigate
        >
            {{ __('buergerfrs.countries.countries') }}
        </flux:sidebar.item>

        {{-- Admin -> reference -> flags --}}
        <flux:sidebar.item
            icon="flag"
            :href="route('admin.flag-references')"
            :current="request()->routeIs('admin.flag-references')"
            wire:navigate
        >
            {{ __('admin.permissions.table.columns.flags') }}
        </flux:sidebar.item>

        {{-- Admin -> reference -> HTML tags check --}}
        <flux:sidebar.item
            icon="code-xml"
            :href="route('admin.html-view-audit')"
            :current="request()->routeIs('admin.html-view-audit')"
            :badge="$htmlViewAuditNeedsAttention ? ' ' : null"
            @class([
                'sidebar-attention-dot' => $htmlViewAuditNeedsAttention,
            ])
            wire:navigate
        >
            <span class="flex-1 text-left text-sm font-medium leading-none rtl:text-right">
                {{ __('HTML-Tags-Check') }}
            </span>
        </flux:sidebar.item>

    </flux:sidebar.group>

    {{-- Admin -> fallback reports --}}
    <flux:sidebar.item
        icon="triangle-alert"
        :href="route('admin.fallback-reports')"
        :current="request()->routeIs('admin.fallback-reports')"
        wire:navigate
    >
        {{ __('buergerfrs.fallback.fallback_reports') }}
    </flux:sidebar.item>

    @role('Super-Admin')
        {{-- Admin -> phpdoc documentation --}}
        <flux:sidebar.item
            icon="book-open-text"
            :href="route('admin.phpdoc')"
            :current="request()->routeIs('admin.phpdoc')"
        >
            {{ __('PHPDoc') }}
        </flux:sidebar.item>
    @endrole
</flux:sidebar.group>
