@props(['moduleName', 'configKey' => null, 'context' => null])

@php
    $contextMenuType = $contextMenuType ?? 'sidebar';
    $contextMenuPosition = $contextMenuPosition ?? 'left';
    $allowMenuTypeSwitch = $allowMenuTypeSwitch ?? false;
@endphp

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $pageTitle ?? config('app.name') }}@include('qf::components.layouts.partials.company-title-suffix')</title>


    {{-- Your CSS assets (from config) --}}
    @if (config('ui-library.theme.css'))
        <link id="pagestyle" href="{{ config('ui-library.theme.css') }}" rel="stylesheet" />
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link id="qf-styles" href="{{ asset('vendor/ui-library/assets/css/quicker-faster.css') }}?v=1.0.5" rel="stylesheet" />

    {{-- PostHog Analytics (config-driven) --}}
    @if(config('ui-library.analytics.posthog.api_key'))
    <script>
        !function(t,e){var o,n,p,r;e.__SV||(window.posthog=e,e._i=[],e.init=function(i,s,a){function g(t,e){var o=e.split(".");2==o.length&&(t=t[o[0]],e=o[1]),t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}}(p=t.createElement("script")).type="text/javascript",p.async=!0,p.src=s.api_host.replace(".i.posthog.com","-assets.i.posthog.com")+"/static/array.js",(r=t.getElementsByTagName("script")[0]).parentNode.insertBefore(p,r);var u=e;for(void 0!==a?u=e[a]=[]:a="posthog",u.people=u.people||[],u.toString=function(t){var e="posthog";return"posthog"!==a&&(e+="."+a),t||(e+=" (stub)"),e},u.people.toString=function(){return u.toString(1)+".people (stub)"},o="init capture register register_once register_for_session unregister unregister_for_session getFeatureFlag getFeatureFlagPayload isFeatureEnabled reloadFeatureFlags updateEarlyAccessFeatureEnrollment getEarlyAccessFeatures on onFeatureFlags onSessionId getSurveys getActiveMatchingSurveys renderSurvey canRenderSurvey getNextSurveyStep identify setPersonProperties group resetGroups setPersonPropertiesForFlags resetPersonPropertiesForFlags setGroupPropertiesForFlags resetGroupPropertiesForFlags resetGroups getGroups hasGroup getGroup getGroupProperties alias set_config startSessionRecording stopSessionRecording sessionRecordingStarted loadToolbar get_property getSessionProperty createPersonProfile".split(" "),n=0;n<o.length;n++)g(u,o[n]);e._i.push([i,s,a])},e.__SV=1)}(document,window.posthog||[]);
        posthog.init('{{ config('ui-library.analytics.posthog.api_key') }}', {
            api_host: '{{ config('ui-library.analytics.posthog.api_host', 'https://us.i.posthog.com') }}',
            @if($user = auth()->user())
            person_profiles: 'identified_only',
            loaded: function(posthog) {
                posthog.identify('{{ $user->id }}', {
                    email: '{{ $user->email }}',
                    name: '{{ $user->name }}',
                    company_id: '{{ $user->current_company_id ?? '' }}',
                });
            },
            @endif
        })
    </script>
    @endif




    <link id="pagestyle" href="{{ asset('vendor/ui-library/bootstrap/assets/css/soft-ui-dashboard.css?v=1.0.3') }}" rel="stylesheet" />
    {{--  }}<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />


    <!-- Cropper.js CSS & JS from CDN -->
    <link href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>

    <!-- Trix Richtext Editor -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.12/dist/trix.min.css">
    <script src="https://cdn.jsdelivr.net/npm/trix@2.1.12/dist/trix.umd.min.js"></script>




    <style>
        .modal-backdrop {
            z-index: 1040 !important;
        }

        .modal {
            z-index: 1050 !important;
        }
    </style>

    @livewireStyles
    <style>
        [x-cloak] {
            display: none !important;
        }

        .sidebar-container {
            transition: width 0.3s ease;
        }

        .main-content-wrapper {
            min-height: calc(100vh - 60px);
        }

        .sidebar-full {
            width: 220px;
        }

        .sidebar-icon {
            width: 60px;
        }
    </style>


    <style>
        /* Fix offcanvas for Soft UI */
        .offcanvas {
            position: fixed;
            bottom: 0;
            flex-direction: column;
            max-width: 100%;
            visibility: hidden;
            background-color: #fff;
            background-clip: padding-box;
            outline: 0;
            transition: transform .3s ease-in-out, visibility .3s ease-in-out;
        }

        .offcanvas.show {
            visibility: visible;
        }

        .offcanvas-end {
            top: 0;
            right: 0;
            width: 400px;
            transform: translateX(100%);
            border-left: 1px solid rgba(0, 0, 0, .2);
        }

        .offcanvas-end.show {
            transform: translateX(0);
        }

        .offcanvas-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            width: 100vw;
            height: 100vh;
            background-color: #000;
        }

        .offcanvas-backdrop.show {
            opacity: 0.2;
        }
    </style>
</head>

<body>




        {{-- Top Bar --}}
        @if ($layoutConfig['top_bar']['enabled'] ?? true)
            <livewire:qf.top-nav :items="$contextGroups" :activeContext="$activeContext" :moduleName="$moduleName" :leftShared="$sharedTopLeft"
                :rightShared="$sharedTopRight" :hideTopnavContexts="$hideTopnavContexts ?? false" wire:key="top-nav-{{ $moduleName }}" />
        @endif

        {{-- Workspace Tabs (browser-style tab strip) --}}
        @if (config('ui-library.layout.workspace_tabs.enabled', true))
            <livewire:qf.workspace-tabs />
        @endif



        {{-- Desktop context area --}}
        <div class="mt-5">
            @php
                $currentMenuType = session('context_menu_type', $contextMenuType);
                $showContextMenu = $layoutConfig['context_menu']['enabled'] ?? true;
            @endphp

            @if ($currentMenuType === 'horizontal')

                {{-- Horizontal mode: menu above content --}}
                @if ($showContextMenu)
                    <livewire:qf.horizontal-context-menu
                        :currentModelName="$currentModelName"
                        :items="$contextItems[$activeContext] ?? []"
                        :position="$contextMenuPosition"
                        :allowTypeSwitch="$allowMenuTypeSwitch"
                        :maxVisibleItems="$maxVisibleItems"
                        :contextGroups="$contextGroups"
                        :contextItems="$contextItems"
                        :activeContext="$activeContext"
                        :showAllContexts="$showAllContexts ?? false"
                        wire:key="horizontal-menu-{{ $moduleName }}-{{ $activeContext }}" />
                @endif


                   {{-- Announcement Banner --}}
    @include('qf::components.announcement-banner')



                <main class="px-4" style="min-width: 0;">
                    {{-- ========== HEADER SECTION ========== --}}
                    @include('qf::components.layouts.partials.page-header')
                    {{ $slot }}
                </main>
            @else
                {{-- Sidebar mode: side‑by‑side --}}
                @php
                    $showSidebar = $layoutConfig['sidebar']['enabled'] ?? true;
                @endphp
                <div class="d-flex align-items-start main-content-wrapper">


                    @if ($showContextMenu && $showSidebar)
                        @php
                            $activeCtxGroup = $contextGroups[$activeContext] ?? [];
                        @endphp
                        <livewire:qf.sidebar :items="$contextItems[$activeContext] ?? []" :state="$sidebarState" :headerItems="$sharedHeaderItems" :footerItems="$sharedFooterItems"
                            :currentModelName="$currentModelName" :allowTypeSwitch="$allowMenuTypeSwitch"
                            :settingsContext="$settingsContext" :moduleName="$moduleName"
                            :activeContext="$activeContext ?? null"
                            :contextGroupLabel="$activeCtxGroup['label'] ?? $activeContext"
                            :contextGroupIcon="$activeCtxGroup['icon'] ?? 'fa-folder'"
                            :contextGroupConfig="$activeCtxGroup"
                            wire:key="sidebar-menu-{{ $moduleName }}-{{ $activeContext }}" />
                    @endif

                    <main class="flex-grow-1 px-4 pb-md-3" style="min-width: 0; padding-bottom: 8rem;">

                       {{-- Announcement Banner --}}
    @include('qf::components.announcement-banner')





                        {{-- ========== HEADER SECTION ========== --}}
                        @include('qf::components.layouts.partials.page-header')
                        {{ $slot }}
                    </main>
                </div>
            @endif
        </div>


        {{-- Bottom Bar (mobile) — context group tabs --}}
        @if ($layoutConfig['bottom_bar']['enabled'] ?? true)
            <livewire:qf.bottom-bar
                :contextGroups="$contextGroups"
                :activeContext="$activeContext"
                :moduleName="$moduleName"
                wire:key="bottom-bar-{{ $moduleName }}" />
        @endif

        {{-- Context Sheet (mobile) — slide-up sub-items for active context --}}
        @php
            $activeCtxGroup = $contextGroups[$activeContext] ?? null;
        @endphp
        <livewire:qf.context-sheet
            :contextKey="$activeContext"
            :contextLabel="$activeCtxGroup['label'] ?? $activeContext"
            :contextIcon="$activeCtxGroup['icon'] ?? ''"
            :items="$contextItems[$activeContext] ?? []"
            wire:key="context-sheet-{{ $moduleName }}" />

        {{-- Navigation Hub (mobile) — self-sufficient module + company switching --}}
        <livewire:qf.navigation-hub
            wire:key="navigation-hub-{{ $moduleName }}" />








        {{-- Global modals --}}
        <livewire:qf.alert-modal :configKey="$configKey ?? ''" />
        <livewire:qf.detail-modal :configKey="$configKey ?? ''" />
        <livewire:qf.form-modal :configKey="$configKey ?? ''" />
        <livewire:qf.import-modal :configKey="$configKey ?? ''" />
        <livewire:qf.export-modal :configKey="$configKey ?? ''" />

        <livewire:qf.document-preview-modal />
        <livewire:qf.crop-image-modal />

    {{-- What's New Modal --}}
    @include('qf::components.whats-new-modal')


        {{-- <livewire:qf:drawer :configKey="$configKey" /> --}}
        <livewire:qf.drawer />

        {{-- Quick Actions Command Palette --}}
        @if (config('ui-library.quick_actions.enabled', true))
            <livewire:qf.quick-actions-panel wire:key="quick-actions-panel" />
        @endif

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        </script>
        <script src="{{ asset('vendor/ui-library/bootstrap/assets/js/plugins/flatpickr.min.js') }}"></script>
        <script src="{{ asset('vendor/ui-library/assets/js/quicker-faster.js') }}"></script>
        <script src="{{ asset('vendor/ui-library/assets/js/quick-actions.js') }}"></script>


        @livewireScripts
        <script>
            Livewire.on('saveMenuType', (type) => {
                localStorage.setItem('contextMenuType', type);
            });
            Livewire.on('saveSidebarState', (state) => {
                localStorage.setItem('sidebarState', state);
            });
            document.addEventListener('DOMContentLoaded', () => {
                const savedSidebarState = localStorage.getItem('sidebarState');
                if (savedSidebarState) Livewire.dispatch('sidebarStateChanged', savedSidebarState);
            });

            Livewire.on('menu-type-changed', (type) => {
                window.dispatchEvent(new CustomEvent('menu-type-changed', {
                    detail: type
                }));
            });


            Livewire.on('doReload', () => {
                window.location.reload();
            });

            // Delegate clicks on [data-file-preview] links to open the
            // document preview modal. This is more reliable than inline
            // onclick handlers which can be stripped or blocked.
            document.addEventListener('click', function (e) {
                var link = e.target.closest('[data-file-preview]');
                if (!link) return;
                e.preventDefault();
                e.stopPropagation();
                var url = link.getAttribute('data-file-preview');
                var name = link.getAttribute('data-file-name') || '';
                if (url) {
                    window.Livewire.dispatch('openDocumentPreview', {
                        payload: { fileUrl: url, fileName: name }
                    });
                }
            });

            // File upload handler for leave wizard (and any other
            // wizard using #file-input). Defined here (navigation
            // layout) because child component <script> tags may not
            // execute when rendered via tab switch in nested components.
            window.__qfProcessLeaveFile = function (input) {
                var zone = document.getElementById('upload-zone');
                var wireId = zone ? zone.dataset.wireId : null;
                var component = wireId ? window.Livewire.find(wireId) : null;
                if (component && typeof component.upload === 'function' && input.files && input.files[0]) {
                    var info = document.getElementById('selected-file-info');
                    var nameEl = document.getElementById('selected-file-name');
                    var file = input.files[0];
                    if (nameEl) nameEl.textContent = file.name;
                    if (info) info.style.display = 'block';
                    component.upload('newFile', file,
                        function () { input.value = ''; if (info) info.style.display = 'none'; },
                        function (err) { console.error('Upload failed:', err); if (info) info.style.display = 'none'; }
                    );
                }
            };

            // Hide the drawer visually while a drawer-aware modal is open.
            // The offcanvas transform creates a stacking context that traps the
            // modal behind the drawer regardless of z-index.
            var drawerEl = document.getElementById('globalDrawer');
            if (drawerEl) {
                var hideDrawer = function () { drawerEl.style.visibility = 'hidden'; };
                var showDrawer = function () { drawerEl.style.visibility = ''; };

                // Modal IDs that should hide the drawer while open.
                var drawerAwareModalIds = ['document-preview-modal', 'crop-image-modal'];

                var isDrawerAwareModal = function (modalId) {
                    return drawerAwareModalIds.indexOf(modalId) !== -1;
                };

                var cleanupModalState = function () {
                    document.querySelectorAll('.modal-backdrop').forEach(function (el) { el.remove(); });
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                };

                // Livewire events (PHP-driven open/close). Bootstrap's actual
                // show/hide is handled centrally by quicker-faster.js.
                Livewire.on('open-bs-modal', function (event) {
                    if (isDrawerAwareModal(event[0].modalId)) hideDrawer();
                });
                Livewire.on('close-bs-modal', function (event) {
                    if (isDrawerAwareModal(event[0].modalId)) showDrawer();
                });

                // Bootstrap events also cover user-initiated close
                // (X/backdrop/Esc). Delegated so they survive DOM morphs.
                document.addEventListener('show.bs.modal', function (e) {
                    if (e.target && isDrawerAwareModal(e.target.id)) hideDrawer();
                });
                document.addEventListener('hidden.bs.modal', function (e) {
                    if (!e.target || !isDrawerAwareModal(e.target.id)) return;
                    showDrawer();
                    cleanupModalState();
                    // Component-specific reset for the document preview child.
                    if (e.target.id === 'document-preview-modal') {
                        Livewire.dispatch('documentPreviewModalClosed');
                    }
                });
            }

        </script>




        <script>
            window.addEventListener('open-url-new-tab', event => {
                window.open(event.detail[0], '_blank');
            });
        </script>


        @stack('scripts')




        <!-- CDN loading required js libraries -->
        <script src="https://unpkg.com/jszip@3.10.1/dist/jszip.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/docx-preview@0.3.5/dist/docx-preview.js"></script>
        <!-- For XLS/XLSX preview (SheetJS) -->
        <script src="https://cdn.sheetjs.com/xlsx-0.20.2/package/dist/xlsx.full.min.js"></script>










        <script>
            function initDrawer() {
                const drawerElement = document.getElementById('globalDrawer');
                if (!drawerElement) {
                    console.warn('Drawer element not found, will retry on next navigation');
                    return;
                }

                // Create a single Offcanvas instance and keep it
                let bsDrawer = new bootstrap.Offcanvas(drawerElement, {
                    backdrop: true,
                    keyboard: true
                });

                // When the offcanvas is fully hidden (after close animation)
                drawerElement.addEventListener('hidden.bs.offcanvas', function() {
                    // Defensive cleanup: remove any lingering backdrop and restore body scroll
                    document.querySelectorAll('.offcanvas-backdrop').forEach(el => el.remove());
                    document.body.style.overflow = '';
                    document.body.classList.remove('modal-open');
                    Livewire.dispatch('drawerHidden');
                });

                // When the offcanvas is shown, do nothing special – just ensure Livewire knows it's open
                drawerElement.addEventListener('shown.bs.offcanvas', function() {
                    // Optionally dispatch an event if needed
                    Livewire.dispatch('drawerOpened');
                });

                // Listen for Livewire events to show/hide the drawer
                Livewire.on('drawerOpened', () => {
                    bsDrawer.show();
                });

                // Listen for drawerClosed to trigger the offcanvas hide animation.
                // (closeDrawer is reserved for external triggers like the Discard button
                //  and routes to Drawer::close() via $listeners, which dispatches drawerClosed.)
                Livewire.on('drawerClosed', () => {
                    bsDrawer.hide();
                });
            }

            // Initialize on page load
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initDrawer);
            } else {
                initDrawer();
            }

            // Re-initialize after Livewire navigations (in case the drawer element is replaced)
            document.addEventListener('livewire:navigated', function() {
                // Wait a tick for DOM to settle
                setTimeout(() => {
                    // Destroy old instance if exists? Actually we just re-run initDrawer, but we must avoid duplicates.
                    // Better: remove existing listener and re-init. For simplicity, we re-run initDrawer but check if already initialized.
                    // We'll add a guard: if a global flag exists, skip.
                    if (!window.drawerInitialized) {
                        window.drawerInitialized = true;
                        initDrawer();
                    } else {
                        // Re-attach Livewire listeners (they persist, but offcanvas instance might be stale)
                        // Force re-create the Offcanvas instance
                        const drawerEl = document.getElementById('globalDrawer');
                        if (drawerEl) {
                            let existing = bootstrap.Offcanvas.getInstance(drawerEl);
                            if (existing) existing.dispose();
                            window.drawerInitialized = false;
                            initDrawer();
                        }
                    }
                }, 100);
            });

            // Notification offcanvas initialization
            function initNotificationsDrawer() {
                const el = document.getElementById('notificationsDrawer');
                if (!el) return;
                let bsOffcanvas = bootstrap.Offcanvas.getInstance(el);
                if (!bsOffcanvas) {
                    bsOffcanvas = new bootstrap.Offcanvas(el, { backdrop: true, scroll: true });
                }
                Livewire.on('open-notifications-drawer', () => bsOffcanvas.show());
                Livewire.on('close-notifications-drawer', () => bsOffcanvas.hide());
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initNotificationsDrawer);
            } else {
                initNotificationsDrawer();
            }
            document.addEventListener('livewire:navigated', () => {
                setTimeout(initNotificationsDrawer, 100);
            });
        </script>







    </body>

</html>
