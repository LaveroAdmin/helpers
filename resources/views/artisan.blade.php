@php
    $meta = $catalog['meta'] ?? [];
    $env = (string) ($meta['environment'] ?? 'unknown');
    $isProd = strtolower($env) === 'production';
    $i18n = [
        'search_placeholder'      => trans('lavero-admin-helpers::helpers.artisan_search_placeholder'),
        'all'                     => trans('lavero-admin-helpers::helpers.artisan_all'),
        'favorites'               => trans('lavero-admin-helpers::helpers.artisan_favorites'),
        'history'                 => trans('lavero-admin-helpers::helpers.artisan_history'),
        'show_hidden'             => trans('lavero-admin-helpers::helpers.artisan_show_hidden'),
        'refresh'                 => trans('lavero-admin-helpers::helpers.artisan_refresh'),
        'refreshed'               => trans('lavero-admin-helpers::helpers.artisan_refreshed'),
        'commands_count'          => trans('lavero-admin-helpers::helpers.artisan_commands_count'),
        'groups_count'            => trans('lavero-admin-helpers::helpers.artisan_groups_count'),
        'general_group'           => trans('lavero-admin-helpers::helpers.artisan_general_group'),
        'select_command'          => trans('lavero-admin-helpers::helpers.artisan_select_command'),
        'select_command_desc'     => trans('lavero-admin-helpers::helpers.artisan_select_command_desc'),
        'quick_start'             => trans('lavero-admin-helpers::helpers.artisan_quick_start'),
        'arguments'               => trans('lavero-admin-helpers::helpers.artisan_arguments'),
        'options'                 => trans('lavero-admin-helpers::helpers.artisan_options'),
        'flags'                   => trans('lavero-admin-helpers::helpers.artisan_flags'),
        'value_options'           => trans('lavero-admin-helpers::helpers.artisan_value_options'),
        'global_options'          => trans('lavero-admin-helpers::helpers.artisan_global_options'),
        'extra_args'              => trans('lavero-admin-helpers::helpers.artisan_extra_args'),
        'extra_args_placeholder'  => trans('lavero-admin-helpers::helpers.artisan_extra_args_placeholder'),
        'no_arguments_or_options' => trans('lavero-admin-helpers::helpers.artisan_no_arguments_or_options'),
        'required'                => trans('lavero-admin-helpers::helpers.artisan_required'),
        'optional'                => trans('lavero-admin-helpers::helpers.artisan_optional'),
        'array'                   => trans('lavero-admin-helpers::helpers.artisan_array'),
        'negatable'               => trans('lavero-admin-helpers::helpers.artisan_negatable'),
        'value_required'          => trans('lavero-admin-helpers::helpers.artisan_value_required'),
        'value_optional'          => trans('lavero-admin-helpers::helpers.artisan_value_optional'),
        'default'                 => trans('lavero-admin-helpers::helpers.artisan_default'),
        'default_state'           => trans('lavero-admin-helpers::helpers.artisan_default_state'),
        'add_value'               => trans('lavero-admin-helpers::helpers.artisan_add_value'),
        'reset_params'            => trans('lavero-admin-helpers::helpers.artisan_reset_params'),
        'filter_options'          => trans('lavero-admin-helpers::helpers.artisan_filter_options'),
        'active_only'             => trans('lavero-admin-helpers::helpers.artisan_active_only'),
        'help'                    => trans('lavero-admin-helpers::helpers.artisan_help'),
        'usage'                   => trans('lavero-admin-helpers::helpers.artisan_usage'),
        'synopsis'                => trans('lavero-admin-helpers::helpers.artisan_synopsis'),
        'aliases'                 => trans('lavero-admin-helpers::helpers.artisan_aliases'),
        'hidden'                  => trans('lavero-admin-helpers::helpers.artisan_hidden'),
        'blocked'                 => trans('lavero-admin-helpers::helpers.artisan_blocked'),
        'blocked_notice'          => trans('lavero-admin-helpers::helpers.artisan_blocked_notice'),
        'running'                 => trans('lavero-admin-helpers::helpers.artisan_running'),
        'run_command'             => trans('lavero-admin-helpers::helpers.artisan_run_command'),
        'copy_command'            => trans('lavero-admin-helpers::helpers.artisan_copy_command'),
        'copied'                  => trans('lavero-admin-helpers::helpers.artisan_copied'),
        'sync_form'               => trans('lavero-admin-helpers::helpers.artisan_sync_form'),
        'custom_cli_mode'         => trans('lavero-admin-helpers::helpers.artisan_custom_cli_mode'),
        'no_interaction'          => trans('lavero-admin-helpers::helpers.artisan_no_interaction'),
        'no_interaction_hint'     => trans('lavero-admin-helpers::helpers.artisan_no_interaction_hint'),
        'ansi_colors'             => trans('lavero-admin-helpers::helpers.artisan_ansi_colors'),
        'verbosity'               => trans('lavero-admin-helpers::helpers.artisan_verbosity'),
        'verbosity_normal'        => trans('lavero-admin-helpers::helpers.artisan_verbosity_normal'),
        'verbosity_quiet'         => trans('lavero-admin-helpers::helpers.artisan_verbosity_quiet'),
        'env'                     => trans('lavero-admin-helpers::helpers.artisan_env'),
        'env_placeholder'         => trans('lavero-admin-helpers::helpers.artisan_env_placeholder'),
        'output'                  => trans('lavero-admin-helpers::helpers.artisan_output'),
        'no_output'               => trans('lavero-admin-helpers::helpers.artisan_no_output'),
        'output_empty_title'      => trans('lavero-admin-helpers::helpers.artisan_output_empty_title'),
        'output_empty_desc'       => trans('lavero-admin-helpers::helpers.artisan_output_empty_desc'),
        'copy_output'             => trans('lavero-admin-helpers::helpers.artisan_copy_output'),
        'wrap_lines'              => trans('lavero-admin-helpers::helpers.artisan_wrap_lines'),
        'rerun'                   => trans('lavero-admin-helpers::helpers.artisan_rerun'),
        'restore'                 => trans('lavero-admin-helpers::helpers.artisan_restore'),
        'clear_history'           => trans('lavero-admin-helpers::helpers.artisan_clear_history'),
        'no_favorites'            => trans('lavero-admin-helpers::helpers.artisan_no_favorites'),
        'no_history'              => trans('lavero-admin-helpers::helpers.artisan_no_history'),
        'no_matches'              => trans('lavero-admin-helpers::helpers.artisan_no_matches'),
        'exit_code'               => trans('lavero-admin-helpers::helpers.artisan_exit_code'),
        'command_required'        => trans('lavero-admin-helpers::helpers.artisan_command_required'),
        'missing_required_arg'    => trans('lavero-admin-helpers::helpers.artisan_missing_required_arg'),
        'command_blocked'         => trans('lavero-admin-helpers::helpers.command_blocked'),
        'unterminated_quote'      => trans('lavero-admin-helpers::helpers.artisan_unterminated_quote'),
        'request_failed'          => trans('lavero-admin-helpers::helpers.artisan_request_failed'),
        'favorite_add'            => trans('lavero-admin-helpers::helpers.artisan_favorite_add'),
        'favorite_remove'         => trans('lavero-admin-helpers::helpers.artisan_favorite_remove'),
        'optional_value_hint'     => trans('lavero-admin-helpers::helpers.artisan_optional_value_hint'),
        'clear_search'            => trans('lavero-admin-helpers::helpers.artisan_clear_search'),
        'args_count'              => trans('lavero-admin-helpers::helpers.artisan_args_count'),
        'options_count'           => trans('lavero-admin-helpers::helpers.artisan_options_count'),
        'remove'                  => trans('lavero-admin-helpers::helpers.remove'),
        'clear'                   => trans('lavero-admin-helpers::helpers.clear'),
        'parameters'              => trans('lavero-admin-helpers::helpers.artisan_parameters'),
        'toggle_params'           => trans('lavero-admin-helpers::helpers.artisan_toggle_params'),
        'expand_console'          => trans('lavero-admin-helpers::helpers.artisan_expand_console'),
        'restore_console'         => trans('lavero-admin-helpers::helpers.artisan_restore_console'),
    ];
    $config = [
        'runUrl'      => $runUrl,
        'commandsUrl' => $commandsUrl,
        'i18n'        => $i18n,
        'quickStart'  => [
            'about',
            'route:list',
            'migrate:status',
            'cache:clear',
            'optimize:clear',
            'schedule:list',
            'config:clear',
            'view:clear',
        ],
    ];
@endphp

<style>
    .la-art-root {
        --la-art-console-fg: #e2e8f0;
    }

    .la-art-toolbar {
        padding: 8px 14px;
        margin-bottom: 12px;
    }

    /* Viewport-locked workbench on desktop */
    .la-art-workbench {
        display: grid;
        grid-template-columns: minmax(280px, 340px) minmax(0, 1fr);
        gap: 12px;
        align-items: stretch;
        min-height: 460px;
    }

    .la-art-explorer-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
        min-width: 0;
        margin-bottom: 0;
    }

    .la-art-explorer-top {
        flex-shrink: 0;
        padding: 10px 12px 8px;
    }

    .la-art-explorer-list {
        flex: 1 1 0;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .la-art-explorer-footer {
        flex-shrink: 0;
        padding: 8px 12px;
    }

    .la-art-workspace {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
        min-width: 0;
        gap: 12px;
    }

    .la-art-builder-card {
        flex: 0 1 auto;
        max-height: 54%;
        display: flex;
        flex-direction: column;
        min-height: 0;
        margin-bottom: 0;
    }

    .la-art-workspace.is-console-maximized .la-art-builder-card {
        max-height: none;
        flex-shrink: 0;
    }

    .la-art-workspace.is-console-maximized .la-art-params-scroll {
        display: none !important;
    }

    .la-art-builder-header {
        flex-shrink: 0;
        padding: 8px 12px;
        gap: 8px;
    }

    .la-art-header-desc {
        max-width: 340px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .la-art-cli-zone {
        flex-shrink: 0;
        padding: 8px 12px;
        background: var(--la-card-footer-bg);
        border-top: 1px solid var(--la-border);
    }

    .la-art-params-scroll {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        padding: 10px 12px;
        border-top: 1px solid var(--la-border);
    }

    .la-art-console-card {
        flex: 1 1 0;
        min-height: 200px;
        display: flex;
        flex-direction: column;
        margin-bottom: 0;
    }

    .la-art-console-header {
        flex-shrink: 0;
        padding: 8px 12px;
    }

    .la-art-console-body {
        flex: 1 1 0;
        min-height: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
    }

    .la-art-console-wrap {
        flex: 1 1 0;
        min-height: 0;
        height: 100%;
        background: var(--la-console-bg);
        color: var(--la-art-console-fg);
        border: 0;
        border-radius: 0 0 var(--la-radius-lg) var(--la-radius-lg);
        overflow: auto;
        padding: 12px 14px;
    }

    .la-art-group-header {
        position: sticky;
        top: 0;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 6px 12px;
        border: 0;
        border-top: 1px solid var(--la-border);
        border-bottom: 1px solid var(--la-border);
        background: var(--la-surface-subtle);
        color: var(--la-text-secondary);
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        cursor: pointer;
        text-align: left;
    }

    .la-art-group:first-child .la-art-group-header {
        border-top: 0;
    }

    .la-art-group-header:hover {
        color: var(--la-text-strong);
        background: var(--la-surface-hover);
    }

    .la-art-cmd-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 7px 12px;
        border-bottom: 1px solid var(--la-border);
        cursor: pointer;
        transition: background-color 0.12s ease, border-color 0.12s ease;
    }

    .la-art-cmd-item:last-child {
        border-bottom: 0;
    }

    .la-art-cmd-item:hover {
        background: var(--la-surface-hover);
    }

    .la-art-cmd-item.is-active {
        background: var(--la-primary-soft-bg);
        box-shadow: inset 3px 0 0 var(--la-primary-active);
    }

    .la-art-cmd-item.is-blocked {
        opacity: 0.78;
    }

    .la-art-cmd-main {
        flex: 1;
        min-width: 0;
    }

    .la-art-cmd-name {
        font-family: var(--la-font-mono);
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--la-text-strong);
        word-break: break-word;
    }

    .la-art-cmd-desc {
        font-size: 0.74rem;
        color: var(--la-text-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-top: 1px;
    }

    .la-art-star-btn {
        border: 0;
        background: transparent;
        color: var(--la-text-subtle);
        padding: 2px 4px;
        border-radius: var(--la-radius-sm);
        line-height: 1;
        cursor: pointer;
        flex-shrink: 0;
    }

    .la-art-star-btn:hover {
        color: var(--la-warning);
        background: var(--la-surface-subtle);
    }

    .la-art-star-btn.is-fav {
        color: var(--la-warning);
    }

    .la-art-section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 0.73rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--la-text-muted);
        margin-bottom: 6px;
    }

    .la-art-arg-card,
    .la-art-opt-row {
        border: 1px solid var(--la-border);
        border-radius: var(--la-radius-md);
        padding: 8px 10px;
        background: var(--la-surface);
        transition: border-color 0.14s ease, background-color 0.14s ease;
    }

    .la-art-arg-card.is-filled,
    .la-art-opt-row.is-active {
        border-color: var(--la-primary-active);
        background: var(--la-primary-soft-bg);
    }

    .la-art-flag-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 6px;
    }

    .la-art-flag-card {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        padding: 7px 9px;
        border: 1px solid var(--la-border);
        border-radius: var(--la-radius-md);
        background: var(--la-surface);
        cursor: pointer;
        margin: 0;
        transition: border-color 0.14s ease, background-color 0.14s ease;
    }

    .la-art-flag-card:hover {
        border-color: var(--la-border-strong);
        background: var(--la-surface-hover);
    }

    .la-art-flag-card.is-checked {
        border-color: var(--la-primary-active);
        background: var(--la-primary-soft-bg);
    }

    .la-art-flag-card .form-check-input {
        margin-top: 2px;
        flex-shrink: 0;
    }

    .la-art-help-box {
        background: var(--la-surface-subtle);
        border: 1px solid var(--la-border);
        border-radius: var(--la-radius-md);
        padding: 10px 12px;
    }

    .la-art-blocked-box {
        background: var(--la-warning-soft-bg);
        border: 1px solid var(--la-warning-soft-border);
        color: var(--la-warning-soft-text);
        border-radius: var(--la-radius-md);
        padding: 8px 12px;
        font-size: 0.82rem;
    }

    .la-art-global-panel {
        background: var(--la-surface-subtle);
        border: 1px solid var(--la-border);
        border-radius: var(--la-radius-md);
        padding: 10px 12px;
    }

    .la-art-cli-bar .input-group-text {
        font-family: var(--la-font-mono);
        font-size: 0.81rem;
        font-weight: 600;
        background: var(--la-surface-subtle);
        color: var(--la-text-secondary);
        border-color: var(--la-input-border);
    }

    .la-art-cli-input {
        font-family: var(--la-font-mono);
        font-size: 0.83rem;
    }

    .la-art-run-entry {
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid rgba(148, 163, 184, 0.22);
    }

    .la-art-run-entry:last-child {
        padding-bottom: 0;
        margin-bottom: 0;
        border-bottom: 0;
    }

    .la-art-run-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 6px;
        font-family: var(--la-font-mono);
        font-size: 0.77rem;
    }

    .la-art-run-pre {
        margin: 0;
        font-family: var(--la-font-mono);
        font-size: 0.79rem;
        line-height: 1.5;
        color: var(--la-art-console-fg);
        white-space: pre;
        overflow-x: auto;
    }

    .la-art-console-wrap.is-wrapped .la-art-run-pre {
        white-space: pre-wrap;
        word-break: break-word;
    }

    .la-art-run-action {
        border: 1px solid rgba(148, 163, 184, 0.28);
        background: transparent;
        color: #cbd5e1;
        border-radius: 5px;
        padding: 2px 7px;
        font-size: 0.71rem;
        font-family: inherit;
        cursor: pointer;
    }

    .la-art-run-action:hover {
        color: #ffffff;
        border-color: rgba(190, 242, 100, 0.65);
        background: rgba(190, 242, 100, 0.12);
    }

    .la-art-kbd {
        font-family: var(--la-font-mono);
        font-size: 0.68rem;
        padding: 1px 5px;
        border-radius: 4px;
        border: 1px solid var(--la-border-strong);
        background: var(--la-surface-subtle);
        color: var(--la-text-muted);
    }

    .la-art-hist-item {
        padding: 8px 12px;
        border-bottom: 1px solid var(--la-border);
        transition: background-color 0.12s ease;
    }

    .la-art-hist-item:last-child {
        border-bottom: 0;
    }

    .la-art-hist-item:hover {
        background: var(--la-surface-hover);
    }

    .la-art-hist-cmd {
        font-family: var(--la-font-mono);
        font-size: 0.77rem;
        color: var(--la-text-strong);
        word-break: break-all;
        cursor: pointer;
    }

    .la-art-hist-cmd:hover {
        text-decoration: underline;
    }

    .la-art-quick-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .la-art-quick-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: var(--la-radius-sm);
        border: 1px solid var(--la-border);
        background: var(--la-surface-elevated);
        color: var(--la-text-strong);
        font-family: var(--la-font-mono);
        font-size: 0.76rem;
        cursor: pointer;
        transition: border-color 0.14s ease, background-color 0.14s ease;
    }

    .la-art-quick-chip:hover {
        border-color: var(--la-primary-active);
        background: var(--la-primary-soft-bg);
    }

    .la-art-array-row + .la-art-array-row {
        margin-top: 6px;
    }

    .la-art-console-empty {
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 6px;
        padding: 18px 16px;
    }

    /* Safe ANSI SGR color classes (rendered inside dark --la-console-bg) */
    .la-ansi-bold { font-weight: 700; }
    .la-ansi-dim { opacity: 0.72; }
    .la-ansi-italic { font-style: italic; }
    .la-ansi-underline { text-decoration: underline; }
    .la-ansi-fg-30 { color: #64748b; }
    .la-ansi-fg-31 { color: #f87171; }
    .la-ansi-fg-32 { color: #4ade80; }
    .la-ansi-fg-33 { color: #facc15; }
    .la-ansi-fg-34 { color: #60a5fa; }
    .la-ansi-fg-35 { color: #c084fc; }
    .la-ansi-fg-36 { color: #22d3ee; }
    .la-ansi-fg-37 { color: #f1f5f9; }
    .la-ansi-fg-90 { color: #94a3b8; }
    .la-ansi-fg-91 { color: #fca5a5; }
    .la-ansi-fg-92 { color: #86efac; }
    .la-ansi-fg-93 { color: #fde047; }
    .la-ansi-fg-94 { color: #93c5fd; }
    .la-ansi-fg-95 { color: #d8b4fe; }
    .la-ansi-fg-96 { color: #67e8f9; }
    .la-ansi-fg-97 { color: #ffffff; }
    .la-ansi-bg-40 { background-color: #1e293b; }
    .la-ansi-bg-41 { background-color: rgba(220, 38, 38, 0.35); }
    .la-ansi-bg-42 { background-color: rgba(22, 163, 74, 0.35); }
    .la-ansi-bg-43 { background-color: rgba(217, 119, 6, 0.38); }
    .la-ansi-bg-44 { background-color: rgba(37, 99, 235, 0.38); }
    .la-ansi-bg-45 { background-color: rgba(147, 51, 234, 0.38); }
    .la-ansi-bg-46 { background-color: rgba(8, 145, 178, 0.38); }
    .la-ansi-bg-47 { background-color: rgba(226, 232, 240, 0.25); }
    .la-ansi-bg-100 { background-color: rgba(100, 116, 139, 0.4); }
    .la-ansi-bg-101 { background-color: rgba(239, 68, 68, 0.42); }
    .la-ansi-bg-102 { background-color: rgba(34, 197, 94, 0.42); }
    .la-ansi-bg-103 { background-color: rgba(245, 158, 11, 0.42); }
    .la-ansi-bg-104 { background-color: rgba(59, 130, 246, 0.42); }
    .la-ansi-bg-105 { background-color: rgba(168, 85, 247, 0.42); }
    .la-ansi-bg-106 { background-color: rgba(6, 182, 212, 0.42); }
    .la-ansi-bg-107 { background-color: rgba(248, 250, 252, 0.28); }

    @media (max-width: 991.98px) {
        .la-art-workbench {
            display: flex;
            flex-direction: column;
            height: auto !important;
            min-height: 0;
        }
        .la-art-explorer-card {
            height: auto;
        }
        .la-art-explorer-list {
            flex: none;
            max-height: 240px;
        }
        .la-art-workspace {
            height: auto;
        }
        .la-art-builder-card {
            max-height: none;
        }
        .la-art-params-scroll {
            max-height: 360px;
        }
        .la-art-console-wrap {
            min-height: 240px;
            max-height: 440px;
        }
        .la-art-header-desc {
            display: none;
        }
    }

    @media (max-width: 767.98px) {
        .la-art-flag-grid {
            grid-template-columns: 1fr;
        }
        .la-art-cli-bar {
            flex-direction: column;
            align-items: stretch !important;
        }
        .la-art-cli-actions {
            width: 100%;
        }
        .la-art-cli-actions .btn {
            flex: 1;
        }
    }
</style>

<div class="la-art-root" id="la-artisan-terminal">
    <!-- Compact Top Toolbar -->
    <div class="la-toolbar la-art-toolbar">
        <div class="la-toolbar-group">
            <span class="la-pill" id="la-art-env-pill">
                <span class="la-dot {{ $isProd ? 'la-dot--warning' : 'la-dot--success' }}"></span>
                <span>{{ $env }}</span>
            </span>
            @if(!empty($meta['laravel_version']))
                <span class="la-badge la-badge--neutral la-tabular">Laravel {{ $meta['laravel_version'] }}</span>
            @endif
            @if(!empty($meta['php_version']))
                <span class="la-badge la-badge--neutral la-tabular">PHP {{ $meta['php_version'] }}</span>
            @endif
            <span class="la-badge la-badge--primary-soft la-tabular" id="la-art-total-badge">
                {{ trans('lavero-admin-helpers::helpers.artisan_commands_count', ['count' => $meta['visible'] ?? ($meta['total'] ?? 0)]) }}
            </span>
        </div>
        <div class="la-toolbar-group">
            <label class="form-check form-switch mb-0 d-inline-flex align-items-center gap-2 small text-muted" style="cursor:pointer;">
                <input class="form-check-input m-0" type="checkbox" id="la-art-show-hidden">
                <span>{{ trans('lavero-admin-helpers::helpers.artisan_show_hidden') }}</span>
            </label>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="la-art-refresh-btn">
                <i class="icon-sync me-1"></i>{{ trans('lavero-admin-helpers::helpers.artisan_refresh') }}
            </button>
        </div>
    </div>

    <!-- Viewport-Locked Workbench -->
    <div class="la-art-workbench" id="la-art-workbench">
        <!-- Left Column: Command Explorer -->
        <div class="card la-art-explorer-card">
            <div class="la-art-explorer-top">
                <div class="input-group input-group-sm mb-2">
                    <span class="input-group-text"><i class="icon-search"></i></span>
                    <input
                        type="text"
                        class="form-control"
                        id="la-art-search"
                        autocomplete="off"
                        placeholder="{{ trans('lavero-admin-helpers::helpers.artisan_search_placeholder') }}"
                    >
                    <button type="button" class="btn btn-outline-secondary d-none" id="la-art-search-clear" title="{{ trans('lavero-admin-helpers::helpers.artisan_clear_search') }}">
                        <i class="icon-times"></i>
                    </button>
                    <span class="input-group-text d-none d-md-inline-flex"><span class="la-art-kbd">/</span></span>
                </div>

                <div class="la-segmented w-100" role="tablist" id="la-art-sidebar-tabs">
                    <button type="button" class="la-segmented__item is-active flex-fill" data-tab="all" role="tab">
                        {{ trans('lavero-admin-helpers::helpers.artisan_all') }}
                    </button>
                    <button type="button" class="la-segmented__item flex-fill" data-tab="favorites" role="tab">
                        <i class="icon-star"></i>
                        <span>{{ trans('lavero-admin-helpers::helpers.artisan_favorites') }}</span>
                        <span class="la-segmented__meta la-tabular" id="la-art-fav-count">0</span>
                    </button>
                    <button type="button" class="la-segmented__item flex-fill" data-tab="history" role="tab">
                        <i class="icon-history"></i>
                        <span>{{ trans('lavero-admin-helpers::helpers.artisan_history') }}</span>
                        <span class="la-segmented__meta la-tabular" id="la-art-hist-count">0</span>
                    </button>
                </div>
            </div>

            <div class="la-art-explorer-list border-top" id="la-art-explorer-body"></div>

            <div class="card-footer la-art-explorer-footer d-none justify-content-end" id="la-art-history-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="la-art-clear-history">
                    <i class="icon-trash me-1"></i>{{ trans('lavero-admin-helpers::helpers.artisan_clear_history') }}
                </button>
            </div>
        </div>

        <!-- Right Column: Pinned CLI + Scrollable Parameters + Always-Visible Console -->
        <div class="la-art-workspace" id="la-art-workspace">
            <!-- Top Card: Command Header + Pinned CLI Bar + Scrollable Params -->
            <div class="card la-art-builder-card">
                <div class="card-header la-art-builder-header d-flex flex-wrap align-items-center justify-content-between" id="la-art-builder-header">
                    <div class="d-flex flex-wrap align-items-center gap-2 min-w-0 flex-grow-1">
                        <i class="icon-terminal text-muted"></i>
                        <span class="fw-semibold small" id="la-art-header-title">{{ trans('lavero-admin-helpers::helpers.artisan_terminal') }}</span>
                        <code class="la-code d-none" id="la-art-header-cmd"></code>
                        <span id="la-art-header-badges" class="d-inline-flex flex-wrap gap-1"></span>
                        <span id="la-art-header-desc" class="small text-muted la-art-header-desc d-none"></span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-1 flex-shrink-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary d-none" id="la-art-header-fav" title="{{ trans('lavero-admin-helpers::helpers.artisan_favorite_add') }}">
                            <i class="icon-star"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary d-none" id="la-art-header-help" title="{{ trans('lavero-admin-helpers::helpers.artisan_help') }}">
                            <i class="icon-question-circle"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" id="la-art-global-toggle" title="{{ trans('lavero-admin-helpers::helpers.artisan_global_options') }}">
                            <i class="icon-sliders-h"></i>
                            <span id="la-art-global-summary" class="d-inline-flex flex-wrap gap-1"></span>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary d-none" id="la-art-header-reset" title="{{ trans('lavero-admin-helpers::helpers.artisan_reset_params') }}">
                            <i class="icon-undo"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary d-none d-inline-flex align-items-center gap-1" id="la-art-params-toggle" title="{{ trans('lavero-admin-helpers::helpers.artisan_toggle_params') }}">
                            <i class="icon-chevron-up" id="la-art-params-chevron"></i>
                            <span class="d-none d-xl-inline">{{ trans('lavero-admin-helpers::helpers.artisan_parameters') }}</span>
                            <span class="la-badge la-badge--primary-soft la-tabular d-none" id="la-art-active-params-badge" style="padding:1px 5px;font-size:.66rem;">0</span>
                        </button>
                    </div>
                </div>

                <!-- Pinned Live CLI Bar (always visible right under header) -->
                <div class="la-art-cli-zone">
                    <div class="d-flex align-items-center justify-content-between mb-1 d-none" id="la-art-custom-cli-bar">
                        <span class="la-badge la-badge--info">
                            <i class="icon-code"></i>{{ trans('lavero-admin-helpers::helpers.artisan_custom_cli_mode') }}
                        </span>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" id="la-art-sync-form-btn">
                            <i class="icon-undo me-1"></i>{{ trans('lavero-admin-helpers::helpers.artisan_sync_form') }}
                        </button>
                    </div>
                    <div class="d-flex align-items-center gap-2 la-art-cli-bar">
                        <div class="input-group input-group-sm flex-grow-1">
                            <span class="input-group-text">php artisan</span>
                            <input
                                type="text"
                                class="form-control la-art-cli-input"
                                id="la-art-cli-input"
                                autocomplete="off"
                                spellcheck="false"
                                placeholder="{{ trans('lavero-admin-helpers::helpers.artisan_cli_placeholder') }}"
                            >
                        </div>
                        <div class="d-flex align-items-center gap-1 la-art-cli-actions flex-shrink-0">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="la-art-copy-cmd-btn" title="{{ trans('lavero-admin-helpers::helpers.artisan_copy_command') }}">
                                <i class="icon-copy"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-primary text-nowrap px-3" id="la-art-run-btn">
                                <i class="icon-play me-1" id="la-art-run-icon"></i>
                                <span id="la-art-run-label">{{ trans('lavero-admin-helpers::helpers.artisan_run_command') }}</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Scrollable Parameters, Global Options & Help Area -->
                <div class="la-art-params-scroll" id="la-art-params-scroll">
                    <div class="la-art-global-panel mb-2 d-none" id="la-art-global-panel">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-6">
                                <label class="form-check form-switch mb-0" style="cursor:pointer;">
                                    <input class="form-check-input" type="checkbox" id="la-art-glob-no-interaction" checked>
                                    <span class="form-check-label fw-medium small">{{ trans('lavero-admin-helpers::helpers.artisan_no_interaction') }}</span>
                                </label>
                                <div class="small text-muted" style="font-size:.72rem;">{{ trans('lavero-admin-helpers::helpers.artisan_no_interaction_hint') }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-check form-switch mb-0" style="cursor:pointer;">
                                    <input class="form-check-input" type="checkbox" id="la-art-glob-ansi" checked>
                                    <span class="form-check-label fw-medium small">{{ trans('lavero-admin-helpers::helpers.artisan_ansi_colors') }}</span>
                                </label>
                            </div>
                            <div class="col-md-7">
                                <div class="small fw-medium mb-1">{{ trans('lavero-admin-helpers::helpers.artisan_verbosity') }}</div>
                                <div class="la-segmented" id="la-art-glob-verbosity">
                                    <button type="button" class="la-segmented__item is-active" data-verbosity="normal">{{ trans('lavero-admin-helpers::helpers.artisan_verbosity_normal') }}</button>
                                    <button type="button" class="la-segmented__item" data-verbosity="v">-v</button>
                                    <button type="button" class="la-segmented__item" data-verbosity="vv">-vv</button>
                                    <button type="button" class="la-segmented__item" data-verbosity="vvv">-vvv</button>
                                    <button type="button" class="la-segmented__item" data-verbosity="quiet">{{ trans('lavero-admin-helpers::helpers.artisan_verbosity_quiet') }}</button>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <label class="small fw-medium mb-1" for="la-art-glob-env">{{ trans('lavero-admin-helpers::helpers.artisan_env') }} (<code class="la-code">--env</code>)</label>
                                <input type="text" class="form-control form-control-sm font-monospace" id="la-art-glob-env" list="la-art-dl-environments" placeholder="{{ trans('lavero-admin-helpers::helpers.artisan_env_placeholder') }}">
                            </div>
                            <div class="col-12">
                                <label class="small fw-medium mb-1" for="la-art-glob-extra">{{ trans('lavero-admin-helpers::helpers.artisan_extra_args') }}</label>
                                <input type="text" class="form-control form-control-sm font-monospace" id="la-art-glob-extra" placeholder="{{ trans('lavero-admin-helpers::helpers.artisan_extra_args_placeholder') }}">
                            </div>
                        </div>
                    </div>

                    <div id="la-art-builder-body"></div>
                </div>
            </div>

            <!-- Bottom Card: Always-Visible Console Output -->
            <div class="card la-art-console-card">
                <div class="card-header la-art-console-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <i class="icon-terminal text-muted"></i>
                        <h3 class="card-title mb-0 small fw-semibold">{{ trans('lavero-admin-helpers::helpers.artisan_output') }}</h3>
                        <span id="la-art-last-status" class="d-none"></span>
                        <span id="la-art-last-meta" class="small text-muted la-tabular"></span>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-1">
                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" id="la-art-wrap-btn" title="{{ trans('lavero-admin-helpers::helpers.artisan_wrap_lines') }}">
                            <i class="icon-code me-1"></i><span class="d-none d-sm-inline">{{ trans('lavero-admin-helpers::helpers.artisan_wrap_lines') }}</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" id="la-art-copy-output-btn" disabled title="{{ trans('lavero-admin-helpers::helpers.artisan_copy_output') }}">
                            <i class="icon-copy me-1"></i><span class="d-none d-sm-inline">{{ trans('lavero-admin-helpers::helpers.artisan_copy_output') }}</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" id="la-art-clear-console-btn" title="{{ trans('lavero-admin-helpers::helpers.clear') }}">
                            <i class="icon-trash me-1"></i><span class="d-none d-sm-inline">{{ trans('lavero-admin-helpers::helpers.clear') }}</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" id="la-art-expand-console-btn" title="{{ trans('lavero-admin-helpers::helpers.artisan_expand_console') }}">
                            <i class="icon-expand" id="la-art-expand-console-icon"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body la-art-console-body">
                    <div class="la-art-console-wrap is-wrapped" id="la-art-console">
                        <div class="la-art-console-empty" id="la-art-console-empty">
                            <div class="la-empty__icon" style="width:40px;height:40px;font-size:1.05rem;"><i class="icon-terminal"></i></div>
                            <div class="fw-semibold" style="color:#f1f5f9;font-size:.92rem;">{{ trans('lavero-admin-helpers::helpers.artisan_output_empty_title') }}</div>
                            <div class="small" style="color:#94a3b8;max-width:420px;">{{ trans('lavero-admin-helpers::helpers.artisan_output_empty_desc') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Preset Datalists -->
    <div id="la-art-datalists" class="d-none"></div>
</div>

<script type="application/json" id="la-artisan-catalog-data">{!! json_encode($catalog, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}</script>
<script type="application/json" id="la-artisan-config-data">{!! json_encode($config, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}</script>

<script>
(function () {
    const FAV_KEY = 'la-artisan-favorites-v1';
    const HIST_KEY = 'la-artisan-history-v2';
    const MAX_HISTORY = 50;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function readJsonStorage(key, fallback) {
        try {
            const raw = window.localStorage.getItem(key);
            if (!raw) return fallback;
            const parsed = JSON.parse(raw);
            return parsed !== null && typeof parsed === 'object' ? parsed : fallback;
        } catch (e) {
            return fallback;
        }
    }

    function writeJsonStorage(key, value) {
        try {
            window.localStorage.setItem(key, JSON.stringify(value));
        } catch (e) {
            // Ignore quota or privacy mode errors.
        }
    }

    function formatTemplate(template, vars) {
        let out = String(template || '');
        Object.keys(vars || {}).forEach(function (k) {
            out = out.replace(new RegExp(':' + k, 'g'), String(vars[k]));
        });
        return out;
    }

    function quoteToken(token) {
        const str = String(token);
        if (str === '') return '""';
        if (!/[\s"'\\$`|&;<>(){}\[\]*?!]/.test(str)) {
            return str;
        }
        if (str.startsWith('--') && str.includes('=')) {
            const eq = str.indexOf('=');
            const opt = str.slice(0, eq);
            const val = str.slice(eq + 1);
            return opt + '="' + val.replace(/\\/g, '\\\\').replace(/"/g, '\\"').replace(/\$/g, '\\$').replace(/`/g, '\\`') + '"';
        }
        return '"' + str.replace(/\\/g, '\\\\').replace(/"/g, '\\"').replace(/\$/g, '\\$').replace(/`/g, '\\`') + '"';
    }

    function copyText(text, button, labelCopied) {
        const done = function () {
            if (!button) return;
            const orig = button.innerHTML;
            button.innerHTML = '<i class="icon-check text-success"></i>' + (labelCopied ? ' ' + escapeHtml(labelCopied) : '');
            setTimeout(function () {
                button.innerHTML = orig;
            }, 1300);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done).catch(function () {
                fallbackCopy(text);
                done();
            });
            return;
        }
        fallbackCopy(text);
        done();
    }

    function fallbackCopy(text) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
            document.execCommand('copy');
        } catch (e) {}
        ta.remove();
    }

    function resolvePresetListId(name) {
        const lower = String(name || '').toLowerCase();
        if (lower === 'store' || lower.includes('cache-store') || lower === 'cache_store') {
            return 'la-art-dl-cache_stores';
        }
        if (lower === 'database' || lower === 'connection' || lower.endsWith('-connection')) {
            if (lower.includes('queue')) return 'la-art-dl-queue_connections';
            return 'la-art-dl-databases';
        }
        if (lower === 'queue' || lower.includes('queue-connection')) {
            return 'la-art-dl-queue_connections';
        }
        if (lower === 'disk' || lower === 'filesystem' || lower === 'storage') {
            return 'la-art-dl-disks';
        }
        if (lower === 'tag') {
            return 'la-art-dl-publish_tags';
        }
        if (lower === 'provider') {
            return 'la-art-dl-publish_providers';
        }
        if (lower === 'env' || lower === 'environment') {
            return 'la-art-dl-environments';
        }
        return '';
    }

    window.__laUpdateArtisanHeight = function () {
        const wb = document.getElementById('la-art-workbench');
        if (!wb) return;
        if (window.innerWidth < 992) {
            wb.style.height = '';
            return;
        }
        const rect = wb.getBoundingClientRect();
        const available = Math.max(460, Math.floor(window.innerHeight - rect.top - 20));
        wb.style.height = available + 'px';
    };

    window.__laInitArtisanTerminal = function () {
        const root = document.getElementById('la-artisan-terminal');
        if (!root || root.dataset.artisanInitialized === '1') {
            window.__laUpdateArtisanHeight();
            return;
        }
        root.dataset.artisanInitialized = '1';

        const catalogEl = document.getElementById('la-artisan-catalog-data');
        const configEl = document.getElementById('la-artisan-config-data');
        if (!catalogEl || !configEl) {
            return;
        }

        let catalog = JSON.parse(catalogEl.textContent || '{}');
        const config = JSON.parse(configEl.textContent || '{}');
        const i18n = config.i18n || {};

        const els = {
            workbench: document.getElementById('la-art-workbench'),
            workspace: document.getElementById('la-art-workspace'),
            totalBadge: document.getElementById('la-art-total-badge'),
            showHidden: document.getElementById('la-art-show-hidden'),
            refreshBtn: document.getElementById('la-art-refresh-btn'),
            search: document.getElementById('la-art-search'),
            searchClear: document.getElementById('la-art-search-clear'),
            sidebarTabs: document.getElementById('la-art-sidebar-tabs'),
            favCount: document.getElementById('la-art-fav-count'),
            histCount: document.getElementById('la-art-hist-count'),
            explorerBody: document.getElementById('la-art-explorer-body'),
            historyFooter: document.getElementById('la-art-history-footer'),
            clearHistoryBtn: document.getElementById('la-art-clear-history'),
            headerTitle: document.getElementById('la-art-header-title'),
            headerCmd: document.getElementById('la-art-header-cmd'),
            headerBadges: document.getElementById('la-art-header-badges'),
            headerDesc: document.getElementById('la-art-header-desc'),
            headerFav: document.getElementById('la-art-header-fav'),
            headerHelp: document.getElementById('la-art-header-help'),
            headerReset: document.getElementById('la-art-header-reset'),
            paramsToggle: document.getElementById('la-art-params-toggle'),
            paramsChevron: document.getElementById('la-art-params-chevron'),
            activeParamsBadge: document.getElementById('la-art-active-params-badge'),
            paramsScroll: document.getElementById('la-art-params-scroll'),
            builderBody: document.getElementById('la-art-builder-body'),
            globalToggle: document.getElementById('la-art-global-toggle'),
            globalPanel: document.getElementById('la-art-global-panel'),
            globalSummary: document.getElementById('la-art-global-summary'),
            globNoInteraction: document.getElementById('la-art-glob-no-interaction'),
            globAnsi: document.getElementById('la-art-glob-ansi'),
            globVerbosity: document.getElementById('la-art-glob-verbosity'),
            globEnv: document.getElementById('la-art-glob-env'),
            globExtra: document.getElementById('la-art-glob-extra'),
            customCliBar: document.getElementById('la-art-custom-cli-bar'),
            syncFormBtn: document.getElementById('la-art-sync-form-btn'),
            cliInput: document.getElementById('la-art-cli-input'),
            copyCmdBtn: document.getElementById('la-art-copy-cmd-btn'),
            runBtn: document.getElementById('la-art-run-btn'),
            runIcon: document.getElementById('la-art-run-icon'),
            runLabel: document.getElementById('la-art-run-label'),
            lastStatus: document.getElementById('la-art-last-status'),
            lastMeta: document.getElementById('la-art-last-meta'),
            wrapBtn: document.getElementById('la-art-wrap-btn'),
            copyOutputBtn: document.getElementById('la-art-copy-output-btn'),
            clearConsoleBtn: document.getElementById('la-art-clear-console-btn'),
            expandConsoleBtn: document.getElementById('la-art-expand-console-btn'),
            expandConsoleIcon: document.getElementById('la-art-expand-console-icon'),
            console: document.getElementById('la-art-console'),
            consoleEmpty: document.getElementById('la-art-console-empty'),
            datalists: document.getElementById('la-art-datalists'),
        };

        const state = {
            sidebarTab: 'all',
            searchQuery: '',
            showHidden: false,
            expandedGroups: new Set(['general']),
            selectedName: null,
            helpOpen: false,
            globalOpen: false,
            paramsCollapsed: false,
            consoleMaximized: false,
            optionFilter: '',
            optionActiveOnly: false,
            args: {},
            options: {},
            global: {
                no_interaction: true,
                ansi: true,
                verbosity: 'normal',
                env: '',
                extra: '',
            },
            customCliMode: false,
            running: false,
            lastOutputText: '',
            runs: [],
            favorites: Array.isArray(readJsonStorage(FAV_KEY, [])) ? readJsonStorage(FAV_KEY, []) : [],
            history: Array.isArray(readJsonStorage(HIST_KEY, [])) ? readJsonStorage(HIST_KEY, []) : [],
        };

        let commandIndex = new Map();

        function indexCatalog() {
            commandIndex = new Map();
            (catalog.groups || []).forEach(function (group) {
                (group.commands || []).forEach(function (cmd) {
                    commandIndex.set(cmd.name, cmd);
                });
            });
            renderDatalists();
            const meta = catalog.meta || {};
            const count = state.showHidden ? (meta.total || 0) : (meta.visible != null ? meta.visible : (meta.total || 0));
            if (els.totalBadge) {
                els.totalBadge.textContent = formatTemplate(i18n.commands_count, { count: count });
            }
        }

        function renderDatalists() {
            const presets = catalog.presets || {};
            let html = '';
            Object.keys(presets).forEach(function (key) {
                const items = Array.isArray(presets[key]) ? presets[key] : [];
                if (!items.length) return;
                html += '<datalist id="la-art-dl-' + escapeHtml(key) + '">';
                items.forEach(function (item) {
                    html += '<option value="' + escapeHtml(item) + '"></option>';
                });
                html += '</datalist>';
            });
            els.datalists.innerHTML = html;
        }

        function getSelectedCommand() {
            return state.selectedName ? (commandIndex.get(state.selectedName) || null) : null;
        }

        function commandHasParams(cmd) {
            if (!cmd) return false;
            return ((cmd.arguments || []).length > 0) || ((cmd.options || []).length > 0);
        }

        function isFavorite(name) {
            return state.favorites.includes(name);
        }

        function toggleFavorite(name) {
            if (!name) return;
            const idx = state.favorites.indexOf(name);
            if (idx === -1) state.favorites.push(name);
            else state.favorites.splice(idx, 1);
            writeJsonStorage(FAV_KEY, state.favorites);
            updateCounts();
            renderExplorer();
            updateBuilderHeader();
        }

        function updateCounts() {
            if (els.favCount) {
                const validFavs = state.favorites.filter(function (n) { return commandIndex.has(n); });
                els.favCount.textContent = String(validFavs.length);
            }
            if (els.histCount) {
                els.histCount.textContent = String(state.history.length);
            }
        }

        function countActiveParams() {
            const cmd = getSelectedCommand();
            if (!cmd) return 0;
            let count = 0;
            (cmd.arguments || []).forEach(function (arg) {
                const v = state.args[arg.name];
                const filled = arg.is_array
                    ? (Array.isArray(v) && v.some(function (x) { return String(x ?? '') !== ''; }))
                    : (v !== undefined && v !== null && String(v) !== '');
                if (filled) count++;
            });
            (cmd.options || []).forEach(function (opt) {
                if (isOptionActive(opt)) count++;
            });
            return count;
        }

        function updateActiveParamsBadge() {
            const count = countActiveParams();
            if (count > 0) {
                els.activeParamsBadge.textContent = String(count);
                els.activeParamsBadge.classList.remove('d-none');
            } else {
                els.activeParamsBadge.classList.add('d-none');
            }
        }

        function updateParamsVisibility() {
            const cmd = getSelectedCommand();
            const hasBuilderContent = !cmd
                || state.globalOpen
                || state.helpOpen
                || (cmd && cmd.blocked)
                || (commandHasParams(cmd) && !state.paramsCollapsed);

            els.workspace.classList.toggle('is-console-maximized', state.consoleMaximized);
            els.paramsScroll.classList.toggle('d-none', state.consoleMaximized || !hasBuilderContent);
            els.globalPanel.classList.toggle('d-none', !state.globalOpen);
            els.globalToggle.classList.toggle('btn-soft-primary', state.globalOpen);
            els.globalToggle.classList.toggle('btn-outline-secondary', !state.globalOpen);
            els.headerHelp.classList.toggle('btn-soft-primary', state.helpOpen);
            els.headerHelp.classList.toggle('btn-outline-secondary', !state.helpOpen);

            const expanded = !state.consoleMaximized && !state.paramsCollapsed;
            els.paramsChevron.className = expanded ? 'icon-chevron-up' : 'icon-chevron-down';
            els.expandConsoleIcon.className = state.consoleMaximized ? 'icon-compress' : 'icon-expand';
            els.expandConsoleBtn.title = state.consoleMaximized ? i18n.restore_console : i18n.expand_console;
            els.expandConsoleBtn.classList.toggle('btn-soft-primary', state.consoleMaximized);
            els.expandConsoleBtn.classList.toggle('btn-outline-secondary', !state.consoleMaximized);
            updateActiveParamsBadge();
        }

        function resetParamsForCommand(cmd) {
            state.args = {};
            state.options = {};
            state.optionFilter = '';
            state.optionActiveOnly = false;
            state.customCliMode = false;

            if (cmd) {
                (cmd.arguments || []).forEach(function (arg) {
                    state.args[arg.name] = arg.is_array ? [''] : '';
                });
                (cmd.options || []).forEach(function (opt) {
                    if (opt.mode === 'flag') {
                        state.options[opt.name] = false;
                    } else if (opt.mode === 'negatable') {
                        state.options[opt.name] = 'default';
                    } else if (opt.mode === 'value_optional') {
                        state.options[opt.name] = opt.is_array ? [] : { enabled: false, value: '' };
                    } else {
                        state.options[opt.name] = opt.is_array ? [] : '';
                    }
                });
            }
        }

        function selectCommand(name, snapshot) {
            const cmd = commandIndex.get(name);
            if (!cmd) return;
            state.selectedName = cmd.name;
            state.helpOpen = false;
            resetParamsForCommand(cmd);

            if (commandHasParams(cmd) && state.consoleMaximized) {
                state.consoleMaximized = false;
                state.paramsCollapsed = false;
            }

            if (snapshot) {
                if (snapshot.arguments && typeof snapshot.arguments === 'object') {
                    Object.keys(snapshot.arguments).forEach(function (k) {
                        if (k in state.args) {
                            state.args[k] = JSON.parse(JSON.stringify(snapshot.arguments[k]));
                        }
                    });
                }
                if (snapshot.options && typeof snapshot.options === 'object') {
                    Object.keys(snapshot.options).forEach(function (k) {
                        if (k in state.options) {
                            state.options[k] = JSON.parse(JSON.stringify(snapshot.options[k]));
                        }
                    });
                }
                if (snapshot.global_options && typeof snapshot.global_options === 'object') {
                    state.global = Object.assign({}, state.global, snapshot.global_options);
                    syncGlobalControlsFromState();
                }
            }

            state.expandedGroups.add(cmd.group);
            updateBuilderHeader();
            renderBuilder();
            renderExplorer();
            syncCliFromState();
            updateGlobalSummary();
            updateParamsVisibility();
            updateRunButtonState();
            els.paramsScroll.scrollTop = 0;
        }

        function syncGlobalControlsFromState() {
            els.globNoInteraction.checked = !!state.global.no_interaction;
            els.globAnsi.checked = !!state.global.ansi;
            els.globEnv.value = state.global.env || '';
            els.globExtra.value = state.global.extra || '';
            els.globVerbosity.querySelectorAll('[data-verbosity]').forEach(function (btn) {
                btn.classList.toggle('is-active', btn.dataset.verbosity === state.global.verbosity);
            });
        }

        function buildCliTokensFromState() {
            const cmd = getSelectedCommand();
            if (!cmd) return [];

            const tokens = [cmd.name];
            const positional = [];

            (cmd.options || []).forEach(function (opt) {
                const val = state.options[opt.name];
                if (opt.mode === 'flag') {
                    if (val === true) tokens.push('--' + opt.name);
                } else if (opt.mode === 'negatable') {
                    if (val === 'true') tokens.push('--' + opt.name);
                    else if (val === 'false') tokens.push('--no-' + opt.name);
                } else if (opt.mode === 'value_optional') {
                    if (opt.is_array && Array.isArray(val)) {
                        val.forEach(function (item) {
                            if (item && item.enabled) {
                                const s = String(item.value ?? '');
                                tokens.push(s !== '' ? '--' + opt.name + '=' + s : '--' + opt.name);
                            }
                        });
                    } else if (val && val.enabled) {
                        const s = String(val.value ?? '');
                        tokens.push(s !== '' ? '--' + opt.name + '=' + s : '--' + opt.name);
                    }
                } else {
                    if (opt.is_array && Array.isArray(val)) {
                        val.forEach(function (item) {
                            const s = String(item ?? '');
                            if (s !== '') tokens.push('--' + opt.name + '=' + s);
                        });
                    } else if (val !== undefined && val !== null && String(val) !== '') {
                        tokens.push('--' + opt.name + '=' + String(val));
                    }
                }
            });

            if (state.global.env && state.global.env.trim() !== '') {
                tokens.push('--env=' + state.global.env.trim());
            }
            if (state.global.verbosity === 'v' || state.global.verbosity === 'vv' || state.global.verbosity === 'vvv') {
                tokens.push('-' + state.global.verbosity);
            } else if (state.global.verbosity === 'quiet') {
                tokens.push('--quiet');
            }
            if (state.global.no_interaction) {
                tokens.push('--no-interaction');
            }
            if (state.global.ansi) {
                tokens.push('--ansi');
            } else {
                tokens.push('--no-ansi');
            }

            (cmd.arguments || []).forEach(function (arg) {
                const val = state.args[arg.name];
                if (arg.is_array && Array.isArray(val)) {
                    val.forEach(function (item) {
                        const s = String(item ?? '');
                        if (s !== '') positional.push(s);
                    });
                } else if (val !== undefined && val !== null && String(val) !== '') {
                    positional.push(String(val));
                }
            });

            if (state.global.extra && state.global.extra.trim() !== '') {
                tokens.push(state.global.extra.trim());
            }

            if (positional.length > 0) {
                if (positional.some(function (p) { return p.startsWith('-'); })) {
                    tokens.push('--');
                }
                positional.forEach(function (p) { tokens.push(p); });
            }

            return tokens;
        }

        function syncCliFromState() {
            if (state.customCliMode) {
                els.customCliBar.classList.remove('d-none');
                updateActiveParamsBadge();
                return;
            }
            els.customCliBar.classList.add('d-none');
            const cmd = getSelectedCommand();
            if (!cmd) {
                updateActiveParamsBadge();
                return;
            }
            const tokens = buildCliTokensFromState();
            const extraRaw = (state.global.extra || '').trim();
            els.cliInput.value = tokens.map(function (tok) {
                if (extraRaw !== '' && tok === extraRaw) return tok;
                return quoteToken(tok);
            }).join(' ');
            updateActiveParamsBadge();
        }

        function updateGlobalSummary() {
            const pills = [];
            if (state.global.no_interaction) pills.push('-n');
            if (!state.global.ansi) pills.push('--no-ansi');
            if (state.global.verbosity === 'quiet') pills.push('--quiet');
            else if (state.global.verbosity !== 'normal') pills.push('-' + state.global.verbosity);
            if (state.global.env && state.global.env.trim() !== '') pills.push('--env=' + state.global.env.trim());
            if (state.global.extra && state.global.extra.trim() !== '') pills.push('+extra');

            els.globalSummary.innerHTML = pills.map(function (p) {
                return '<span class="la-badge la-badge--neutral font-monospace" style="padding:1px 5px;font-size:.66rem;">' + escapeHtml(p) + '</span>';
            }).join('');
        }

        function updateRunButtonState() {
            const cmd = getSelectedCommand();
            const isBlocked = !state.customCliMode && cmd && cmd.blocked;
            els.runBtn.disabled = state.running || isBlocked;
            if (state.running) {
                els.runIcon.className = 'icon-spinner fa-spin me-1';
                els.runLabel.textContent = i18n.running || 'Running...';
            } else {
                els.runIcon.className = 'icon-play me-1';
                els.runLabel.textContent = i18n.run_command || 'Run';
            }
        }

        function matchesSearch(cmd, q) {
            if (!q) return true;
            if (cmd.name.toLowerCase().includes(q)) return true;
            if ((cmd.description || '').toLowerCase().includes(q)) return true;
            if ((cmd.group || '').toLowerCase().includes(q)) return true;
            if ((cmd.aliases || []).some(function (a) { return a.toLowerCase().includes(q); })) return true;
            if ((cmd.arguments || []).some(function (a) { return a.name.toLowerCase().includes(q); })) return true;
            if ((cmd.options || []).some(function (o) { return o.name.toLowerCase().includes(q) || (o.shortcut || '').toLowerCase().includes(q); })) return true;
            return false;
        }

        function renderExplorer() {
            els.historyFooter.classList.toggle('d-none', state.sidebarTab !== 'history' || state.history.length === 0);
            els.historyFooter.classList.toggle('d-flex', state.sidebarTab === 'history' && state.history.length > 0);

            if (state.sidebarTab === 'history') {
                if (!state.history.length) {
                    els.explorerBody.innerHTML = '<div class="p-4 text-center small text-muted">' + escapeHtml(i18n.no_history) + '</div>';
                    return;
                }
                const q = state.searchQuery.trim().toLowerCase();
                const items = state.history.filter(function (entry) {
                    return !q || String(entry.command || '').toLowerCase().includes(q);
                });
                if (!items.length) {
                    els.explorerBody.innerHTML = '<div class="p-4 text-center small text-muted">' + escapeHtml(i18n.no_matches) + '</div>';
                    return;
                }
                let html = '';
                items.forEach(function (entry, idx) {
                    const ok = Number(entry.exit_code) === 0;
                    html += '<div class="la-art-hist-item" data-hist-idx="' + idx + '">'
                        + '<div class="la-art-hist-cmd" data-action="hist-restore">' + escapeHtml(entry.command) + '</div>'
                        + '<div class="d-flex align-items-center justify-content-between gap-2 mt-1">'
                        + '<div class="d-flex align-items-center gap-2 small">'
                        + '<span class="la-badge ' + (ok ? 'la-badge--success' : 'la-badge--danger') + ' la-tabular">' + escapeHtml(formatTemplate(i18n.exit_code, { code: entry.exit_code })) + '</span>'
                        + '<span class="text-muted la-tabular">' + escapeHtml(entry.executed_at || '') + (entry.duration_ms != null ? ' · ' + escapeHtml(entry.duration_ms) + 'ms' : '') + '</span>'
                        + '</div>'
                        + '<button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-action="hist-rerun" title="' + escapeHtml(i18n.rerun) + '"><i class="icon-redo"></i></button>'
                        + '</div></div>';
                });
                els.explorerBody.innerHTML = html;
                return;
            }

            const q = state.searchQuery.trim().toLowerCase();
            let groupsHtml = '';
            let matchedTotal = 0;

            (catalog.groups || []).forEach(function (group) {
                const cmds = (group.commands || []).filter(function (cmd) {
                    if (!state.showHidden && cmd.hidden && state.sidebarTab === 'all') return false;
                    if (state.sidebarTab === 'favorites' && !isFavorite(cmd.name)) return false;
                    return matchesSearch(cmd, q);
                });
                if (!cmds.length) return;
                matchedTotal += cmds.length;

                const isExpanded = q !== '' || state.sidebarTab === 'favorites' || state.expandedGroups.has(group.name);
                const groupLabel = group.name === 'general' ? (i18n.general_group || 'General') : group.name;

                groupsHtml += '<div class="la-art-group">';
                groupsHtml += '<button type="button" class="la-art-group-header" data-group="' + escapeHtml(group.name) + '">'
                    + '<span class="d-inline-flex align-items-center gap-2">'
                    + '<i class="' + (isExpanded ? 'icon-chevron-down' : 'icon-chevron-right') + ' small"></i>'
                    + '<span>' + escapeHtml(groupLabel) + '</span>'
                    + '</span>'
                    + '<span class="la-badge la-badge--neutral la-tabular">' + cmds.length + '</span>'
                    + '</button>';

                if (isExpanded) {
                    groupsHtml += '<div>';
                    cmds.forEach(function (cmd) {
                        const active = cmd.name === state.selectedName;
                        const fav = isFavorite(cmd.name);
                        const reqArgs = (cmd.arguments || []).filter(function (a) { return a.required; }).length;
                        groupsHtml += '<div class="la-art-cmd-item' + (active ? ' is-active' : '') + (cmd.blocked ? ' is-blocked' : '') + '" data-cmd="' + escapeHtml(cmd.name) + '">'
                            + '<div class="la-art-cmd-main">'
                            + '<div class="d-flex flex-wrap align-items-center gap-1">'
                            + '<span class="la-art-cmd-name">' + escapeHtml(cmd.name) + '</span>'
                            + (cmd.blocked ? '<i class="icon-lock text-warning small" title="' + escapeHtml(i18n.blocked) + '"></i>' : '')
                            + (cmd.hidden ? '<span class="la-badge la-badge--neutral" style="font-size:.64rem;padding:1px 4px;">' + escapeHtml(i18n.hidden) + '</span>' : '')
                            + (reqArgs > 0 ? '<span class="la-badge la-badge--info la-tabular" style="font-size:.64rem;padding:1px 4px;">' + escapeHtml(formatTemplate(i18n.args_count, { count: reqArgs })) + '</span>' : '')
                            + '</div>'
                            + (cmd.description ? '<div class="la-art-cmd-desc" title="' + escapeHtml(cmd.description) + '">' + escapeHtml(cmd.description) + '</div>' : '')
                            + '</div>'
                            + '<button type="button" class="la-art-star-btn' + (fav ? ' is-fav' : '') + '" data-fav="' + escapeHtml(cmd.name) + '" title="' + escapeHtml(fav ? i18n.favorite_remove : i18n.favorite_add) + '">'
                            + '<i class="icon-star"></i>'
                            + '</button>'
                            + '</div>';
                    });
                    groupsHtml += '</div>';
                }

                groupsHtml += '</div>';
            });

            if (matchedTotal === 0) {
                const msg = state.sidebarTab === 'favorites' && !q ? i18n.no_favorites : i18n.no_matches;
                els.explorerBody.innerHTML = '<div class="p-4 text-center small text-muted">' + escapeHtml(msg) + '</div>';
                return;
            }

            els.explorerBody.innerHTML = groupsHtml;
        }

        function updateBuilderHeader() {
            const cmd = getSelectedCommand();
            if (!cmd) {
                els.headerTitle.classList.remove('d-none');
                els.headerCmd.classList.add('d-none');
                els.headerDesc.classList.add('d-none');
                els.headerBadges.innerHTML = '';
                els.headerFav.classList.add('d-none');
                els.headerHelp.classList.add('d-none');
                els.headerReset.classList.add('d-none');
                els.paramsToggle.classList.add('d-none');
                return;
            }

            const hasParams = commandHasParams(cmd);
            els.headerTitle.classList.add('d-none');
            els.headerCmd.classList.remove('d-none');
            els.headerCmd.textContent = cmd.name;
            els.headerFav.classList.remove('d-none');
            els.headerHelp.classList.remove('d-none');
            els.headerReset.classList.toggle('d-none', !hasParams);
            els.paramsToggle.classList.toggle('d-none', !hasParams);

            if (cmd.description) {
                els.headerDesc.textContent = cmd.description;
                els.headerDesc.title = cmd.description;
                els.headerDesc.classList.remove('d-none');
            } else {
                els.headerDesc.classList.add('d-none');
            }

            let badges = '';
            (cmd.aliases || []).forEach(function (alias) {
                badges += '<span class="la-badge la-badge--info font-monospace" style="padding:1px 5px;font-size:.66rem;">' + escapeHtml(alias) + '</span>';
            });
            if (cmd.hidden) {
                badges += '<span class="la-badge la-badge--neutral" style="padding:1px 5px;font-size:.66rem;"><i class="icon-eye"></i>' + escapeHtml(i18n.hidden) + '</span>';
            }
            if (cmd.blocked) {
                badges += '<span class="la-badge la-badge--warning" style="padding:1px 5px;font-size:.66rem;"><i class="icon-lock"></i>' + escapeHtml(i18n.blocked) + '</span>';
            }
            els.headerBadges.innerHTML = badges;

            const fav = isFavorite(cmd.name);
            els.headerFav.classList.toggle('btn-soft-warning', fav);
            els.headerFav.classList.toggle('btn-outline-secondary', !fav);
            els.headerFav.title = fav ? i18n.favorite_remove : i18n.favorite_add;
        }

        function isOptionActive(opt) {
            const val = state.options[opt.name];
            if (opt.mode === 'flag') return val === true;
            if (opt.mode === 'negatable') return val === 'true' || val === 'false';
            if (opt.mode === 'value_optional') {
                if (opt.is_array && Array.isArray(val)) return val.some(function (i) { return i && i.enabled; });
                return !!(val && val.enabled);
            }
            if (opt.is_array && Array.isArray(val)) return val.some(function (v) { return String(v ?? '') !== ''; });
            return val !== undefined && val !== null && String(val) !== '';
        }

        function formatDefaultHint(def) {
            if (def === null || def === undefined || def === false || def === '') return '';
            if (Array.isArray(def)) {
                return def.length ? def.join(', ') : '';
            }
            return String(def);
        }

        function renderBuilder() {
            const cmd = getSelectedCommand();
            if (!cmd) {
                const quickChips = (config.quickStart || []).filter(function (name) {
                    return commandIndex.has(name);
                });
                let html = '<div class="la-art-quick-strip">'
                    + '<span class="small text-muted fw-semibold me-1">' + escapeHtml(i18n.quick_start) + ':</span>';
                quickChips.forEach(function (name) {
                    html += '<button type="button" class="la-art-quick-chip" data-quick="' + escapeHtml(name) + '">' + escapeHtml(name) + '</button>';
                });
                html += '</div>';
                els.builderBody.innerHTML = html;
                return;
            }

            let html = '';

            if (cmd.blocked) {
                html += '<div class="la-art-blocked-box d-flex align-items-start gap-2 mb-2">'
                    + '<i class="icon-lock mt-1"></i>'
                    + '<div>' + escapeHtml(i18n.blocked_notice) + '</div>'
                    + '</div>';
            }

            if (state.helpOpen) {
                html += '<div class="la-art-help-box mb-2">';
                html += '<div class="small fw-semibold text-muted text-uppercase mb-1">' + escapeHtml(i18n.synopsis) + '</div>';
                html += '<code class="la-code d-inline-block mb-2">' + escapeHtml('php artisan ' + (cmd.synopsis || cmd.name)) + '</code>';
                if (cmd.help) {
                    html += '<div class="small fw-semibold text-muted text-uppercase mb-1 mt-1">' + escapeHtml(i18n.help) + '</div>';
                    html += '<pre class="la-code-block mb-2">' + escapeHtml(cmd.help) + '</pre>';
                }
                if ((cmd.usages || []).length) {
                    html += '<div class="small fw-semibold text-muted text-uppercase mb-1 mt-1">' + escapeHtml(i18n.usage) + '</div>';
                    cmd.usages.forEach(function (u) {
                        html += '<div><code class="la-code d-inline-block mb-1">' + escapeHtml(u) + '</code></div>';
                    });
                }
                html += '</div>';
            }

            const args = cmd.arguments || [];
            const opts = cmd.options || [];

            if (!args.length && !opts.length) {
                els.builderBody.innerHTML = html;
                return;
            }

            if (state.paramsCollapsed) {
                els.builderBody.innerHTML = html;
                return;
            }

            if (args.length) {
                html += '<div class="mb-2">';
                html += '<div class="la-art-section-title"><span>' + escapeHtml(i18n.arguments) + ' (' + args.length + ')</span></div>';
                html += '<div class="d-flex flex-column gap-2">';

                args.forEach(function (arg) {
                    const listId = resolvePresetListId(arg.name);
                    const listAttr = listId ? ' list="' + listId + '"' : '';
                    const defHint = formatDefaultHint(arg.default);
                    const val = state.args[arg.name];
                    const isFilled = arg.is_array
                        ? (Array.isArray(val) && val.some(function (v) { return String(v ?? '') !== ''; }))
                        : (val !== undefined && val !== null && String(val) !== '');

                    html += '<div class="la-art-arg-card' + (isFilled ? ' is-filled' : '') + '" data-arg-card="' + escapeHtml(arg.name) + '">';
                    html += '<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">'
                        + '<div class="d-flex flex-wrap align-items-center gap-1">'
                        + '<code class="la-code fw-semibold">' + escapeHtml(arg.required ? '<' + arg.name + '>' : '[' + arg.name + ']') + '</code>'
                        + '<span class="la-badge ' + (arg.required ? 'la-badge--danger' : 'la-badge--neutral') + '" style="font-size:.66rem;padding:1px 6px;">' + escapeHtml(arg.required ? i18n.required : i18n.optional) + '</span>'
                        + (arg.is_array ? '<span class="la-badge la-badge--info" style="font-size:.66rem;padding:1px 6px;">' + escapeHtml(i18n.array) + '</span>' : '')
                        + '</div>'
                        + (defHint ? '<span class="small text-muted">' + escapeHtml(i18n.default) + ': <code class="la-code">' + escapeHtml(defHint) + '</code></span>' : '')
                        + '</div>';
                    if (arg.description) {
                        html += '<div class="small text-muted mb-1">' + escapeHtml(arg.description) + '</div>';
                    }

                    if (arg.is_array) {
                        const rows = Array.isArray(val) && val.length ? val : [''];
                        html += '<div data-arg-array="' + escapeHtml(arg.name) + '">';
                        rows.forEach(function (rowVal, rIdx) {
                            html += '<div class="input-group input-group-sm la-art-array-row">'
                                + '<input type="text" class="form-control font-monospace" data-arg-name="' + escapeHtml(arg.name) + '" data-arg-idx="' + rIdx + '" value="' + escapeHtml(rowVal) + '"' + listAttr + ' placeholder="' + escapeHtml(defHint || arg.name) + '">'
                                + '<button type="button" class="btn btn-outline-secondary" data-arg-remove="' + escapeHtml(arg.name) + '" data-arg-idx="' + rIdx + '" title="' + escapeHtml(i18n.remove) + '"><i class="icon-times"></i></button>'
                                + '</div>';
                        });
                        html += '</div>';
                        html += '<button type="button" class="btn btn-sm btn-outline-secondary mt-1 py-0 px-2" data-arg-add="' + escapeHtml(arg.name) + '"><i class="icon-plus me-1"></i>' + escapeHtml(i18n.add_value) + '</button>';
                    } else {
                        html += '<input type="text" class="form-control form-control-sm font-monospace" data-arg-name="' + escapeHtml(arg.name) + '" value="' + escapeHtml(val || '') + '"' + listAttr + ' placeholder="' + escapeHtml(defHint || arg.name) + '">';
                    }

                    html += '</div>';
                });

                html += '</div></div>';
            }

            if (opts.length) {
                html += '<div>';
                html += '<div class="la-art-section-title"><span>' + escapeHtml(i18n.options) + ' (' + opts.length + ')</span></div>';

                if (opts.length > 6) {
                    html += '<div class="d-flex flex-wrap align-items-center gap-2 mb-2">'
                        + '<div class="input-group input-group-sm flex-grow-1" style="max-width:280px;">'
                        + '<span class="input-group-text"><i class="icon-filter"></i></span>'
                        + '<input type="text" class="form-control" id="la-art-opt-filter" value="' + escapeHtml(state.optionFilter) + '" placeholder="' + escapeHtml(i18n.filter_options) + '">'
                        + '</div>'
                        + '<label class="form-check form-switch mb-0 d-inline-flex align-items-center gap-2 small text-muted" style="cursor:pointer;">'
                        + '<input class="form-check-input m-0" type="checkbox" id="la-art-opt-active-only"' + (state.optionActiveOnly ? ' checked' : '') + '>'
                        + '<span>' + escapeHtml(i18n.active_only) + '</span>'
                        + '</label>'
                        + '</div>';
                }

                const filterQ = state.optionFilter.trim().toLowerCase();
                const visibleOpts = opts.filter(function (opt) {
                    if (state.optionActiveOnly && !isOptionActive(opt)) return false;
                    if (!filterQ) return true;
                    return opt.name.toLowerCase().includes(filterQ)
                        || (opt.shortcut || '').toLowerCase().includes(filterQ)
                        || (opt.description || '').toLowerCase().includes(filterQ);
                });

                const flags = visibleOpts.filter(function (o) { return o.mode === 'flag'; });
                const negatables = visibleOpts.filter(function (o) { return o.mode === 'negatable'; });
                const valueOpts = visibleOpts.filter(function (o) { return o.mode === 'value_required' || o.mode === 'value_optional'; });

                if (!visibleOpts.length) {
                    html += '<div class="small text-muted py-1">' + escapeHtml(i18n.no_matches) + '</div>';
                }

                if (flags.length) {
                    html += '<div class="la-art-flag-grid mb-2">';
                    flags.forEach(function (opt) {
                        const checked = state.options[opt.name] === true;
                        html += '<label class="la-art-flag-card' + (checked ? ' is-checked' : '') + '" data-opt-card="' + escapeHtml(opt.name) + '">'
                            + '<input type="checkbox" class="form-check-input" data-opt-flag="' + escapeHtml(opt.name) + '"' + (checked ? ' checked' : '') + '>'
                            + '<span class="min-w-0">'
                            + '<span class="d-flex flex-wrap align-items-center gap-1">'
                            + '<span class="font-monospace fw-semibold" style="color:var(--la-text-strong);font-size:.79rem;">--' + escapeHtml(opt.name) + '</span>'
                            + (opt.shortcut ? '<span class="la-badge la-badge--neutral font-monospace" style="font-size:.64rem;padding:1px 4px;">-' + escapeHtml(opt.shortcut) + '</span>' : '')
                            + '</span>'
                            + (opt.description ? '<span class="d-block text-muted mt-1" style="font-size:.72rem;line-height:1.25;">' + escapeHtml(opt.description) + '</span>' : '')
                            + '</span>'
                            + '</label>';
                    });
                    html += '</div>';
                }

                if (negatables.length) {
                    html += '<div class="d-flex flex-column gap-2 mb-2">';
                    negatables.forEach(function (opt) {
                        const cur = state.options[opt.name] || 'default';
                        html += '<div class="la-art-opt-row' + (cur !== 'default' ? ' is-active' : '') + '" data-opt-card="' + escapeHtml(opt.name) + '">'
                            + '<div class="d-flex flex-wrap align-items-center justify-content-between gap-2">'
                            + '<div class="min-w-0">'
                            + '<div class="d-flex flex-wrap align-items-center gap-1">'
                            + '<code class="la-code fw-semibold">--' + escapeHtml(opt.name) + '</code>'
                            + '<span class="la-badge la-badge--info" style="font-size:.66rem;padding:1px 6px;">' + escapeHtml(i18n.negatable) + '</span>'
                            + '</div>'
                            + (opt.description ? '<div class="small text-muted mt-1" style="font-size:.74rem;">' + escapeHtml(opt.description) + '</div>' : '')
                            + '</div>'
                            + '<div class="la-segmented" data-opt-neg="' + escapeHtml(opt.name) + '">'
                            + '<button type="button" class="la-segmented__item' + (cur === 'default' ? ' is-active' : '') + '" data-neg-val="default">' + escapeHtml(i18n.default_state) + '</button>'
                            + '<button type="button" class="la-segmented__item' + (cur === 'true' ? ' is-active' : '') + '" data-neg-val="true">--' + escapeHtml(opt.name) + '</button>'
                            + '<button type="button" class="la-segmented__item' + (cur === 'false' ? ' is-active' : '') + '" data-neg-val="false">--no-' + escapeHtml(opt.name) + '</button>'
                            + '</div>'
                            + '</div></div>';
                    });
                    html += '</div>';
                }

                if (valueOpts.length) {
                    html += '<div class="d-flex flex-column gap-2">';
                    valueOpts.forEach(function (opt) {
                        const isOptionalMode = opt.mode === 'value_optional';
                        const listId = resolvePresetListId(opt.name);
                        const listAttr = listId ? ' list="' + listId + '"' : '';
                        const defHint = formatDefaultHint(opt.default);
                        const val = state.options[opt.name];
                        const active = isOptionActive(opt);

                        html += '<div class="la-art-opt-row' + (active ? ' is-active' : '') + '" data-opt-card="' + escapeHtml(opt.name) + '">';
                        html += '<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">'
                            + '<div class="d-flex flex-wrap align-items-center gap-1">'
                            + (isOptionalMode && !opt.is_array
                                ? '<input type="checkbox" class="form-check-input m-0" data-opt-enable="' + escapeHtml(opt.name) + '"' + (val && val.enabled ? ' checked' : '') + '>'
                                : '')
                            + '<code class="la-code fw-semibold">--' + escapeHtml(opt.name) + '</code>'
                            + (opt.shortcut ? '<span class="la-badge la-badge--neutral font-monospace" style="font-size:.64rem;padding:1px 4px;">-' + escapeHtml(opt.shortcut) + '</span>' : '')
                            + '<span class="la-badge ' + (isOptionalMode ? 'la-badge--info' : 'la-badge--neutral') + '" style="font-size:.66rem;padding:1px 6px;">' + escapeHtml(isOptionalMode ? i18n.value_optional : i18n.value_required) + '</span>'
                            + (opt.is_array ? '<span class="la-badge la-badge--info" style="font-size:.66rem;padding:1px 6px;">' + escapeHtml(i18n.array) + '</span>' : '')
                            + '</div>'
                            + (defHint ? '<span class="small text-muted">' + escapeHtml(i18n.default) + ': <code class="la-code">' + escapeHtml(defHint) + '</code></span>' : '')
                            + '</div>';

                        if (opt.description) {
                            html += '<div class="small text-muted mb-1" style="font-size:.74rem;">' + escapeHtml(opt.description) + '</div>';
                        }

                        if (opt.is_array) {
                            const rows = Array.isArray(val) ? val : [];
                            html += '<div data-opt-array="' + escapeHtml(opt.name) + '">';
                            rows.forEach(function (rowItem, rIdx) {
                                const rowVal = isOptionalMode ? (rowItem && rowItem.value !== undefined ? rowItem.value : '') : (rowItem ?? '');
                                html += '<div class="input-group input-group-sm la-art-array-row">'
                                    + '<input type="text" class="form-control font-monospace" data-opt-arr-input="' + escapeHtml(opt.name) + '" data-opt-idx="' + rIdx + '" value="' + escapeHtml(rowVal) + '"' + listAttr + ' placeholder="' + escapeHtml(isOptionalMode ? i18n.optional_value_hint : (defHint || opt.name)) + '">'
                                    + '<button type="button" class="btn btn-outline-secondary" data-opt-arr-remove="' + escapeHtml(opt.name) + '" data-opt-idx="' + rIdx + '" title="' + escapeHtml(i18n.remove) + '"><i class="icon-times"></i></button>'
                                    + '</div>';
                            });
                            html += '</div>';
                            html += '<button type="button" class="btn btn-sm btn-outline-secondary mt-1 py-0 px-2" data-opt-arr-add="' + escapeHtml(opt.name) + '" data-opt-optional="' + (isOptionalMode ? '1' : '0') + '"><i class="icon-plus me-1"></i>' + escapeHtml(i18n.add_value) + '</button>';
                        } else if (isOptionalMode) {
                            const innerVal = val && val.value !== undefined ? val.value : '';
                            html += '<input type="text" class="form-control form-control-sm font-monospace" data-opt-val="' + escapeHtml(opt.name) + '" data-opt-optional="1" value="' + escapeHtml(innerVal) + '"' + listAttr + ' placeholder="' + escapeHtml(i18n.optional_value_hint) + '">';
                        } else {
                            html += '<input type="text" class="form-control form-control-sm font-monospace" data-opt-val="' + escapeHtml(opt.name) + '" data-opt-optional="0" value="' + escapeHtml(val || '') + '"' + listAttr + ' placeholder="' + escapeHtml(defHint || opt.name) + '">';
                        }

                        html += '</div>';
                    });
                    html += '</div>';
                }

                html += '</div>';
            }

            els.builderBody.innerHTML = html;
        }

        function appendConsoleRun(entry) {
            state.runs.push(entry);
            state.lastOutputText = entry.output_text || '';
            els.copyOutputBtn.disabled = false;

            if (els.consoleEmpty) {
                els.consoleEmpty.classList.add('d-none');
            }

            const ok = Number(entry.exit_code) === 0;
            els.lastStatus.className = 'la-badge la-tabular ' + (ok ? 'la-badge--success' : 'la-badge--danger');
            els.lastStatus.textContent = formatTemplate(i18n.exit_code, { code: entry.exit_code });
            els.lastMeta.textContent = (entry.executed_at || '') + (entry.duration_ms != null ? ' · ' + entry.duration_ms + ' ms' : '');

            const idx = state.runs.length - 1;
            const node = document.createElement('div');
            node.className = 'la-art-run-entry';
            node.dataset.runIdx = String(idx);
            const bodyHtml = entry.output_html && entry.output_html !== ''
                ? entry.output_html
                : '<span class="la-console__muted">' + escapeHtml(i18n.no_output) + '</span>';

            node.innerHTML = '<div class="la-art-run-head">'
                + '<div class="d-flex flex-wrap align-items-center gap-2 min-w-0">'
                + '<span class="la-console__prompt">$</span>'
                + '<span style="color:#f8fafc;word-break:break-all;">' + escapeHtml(entry.command) + '</span>'
                + '<span class="la-badge la-tabular ' + (ok ? 'la-badge--success' : 'la-badge--danger') + '">' + escapeHtml(formatTemplate(i18n.exit_code, { code: entry.exit_code })) + '</span>'
                + '<span class="la-console__muted la-tabular">' + escapeHtml(entry.duration_ms != null ? entry.duration_ms + 'ms' : '') + '</span>'
                + '</div>'
                + '<div class="d-flex align-items-center gap-1">'
                + '<button type="button" class="la-art-run-action" data-run-copy="' + idx + '"><i class="icon-copy me-1"></i>' + escapeHtml(i18n.copy_output) + '</button>'
                + '<button type="button" class="la-art-run-action" data-run-rerun="' + idx + '"><i class="icon-redo me-1"></i>' + escapeHtml(i18n.rerun) + '</button>'
                + '</div>'
                + '</div>'
                + '<pre class="la-art-run-pre">' + bodyHtml + '</pre>';

            els.console.appendChild(node);
            els.console.scrollTop = els.console.scrollHeight;
        }

        function pushHistory(record) {
            state.history.unshift(record);
            if (state.history.length > MAX_HISTORY) {
                state.history = state.history.slice(0, MAX_HISTORY);
            }
            writeJsonStorage(HIST_KEY, state.history);
            updateCounts();
            if (state.sidebarTab === 'history') {
                renderExplorer();
            }
        }

        function executeCommand(overrideRawPayload) {
            if (state.running) return;

            const cmd = getSelectedCommand();
            let requestBody;
            let snapshot = null;

            if (overrideRawPayload) {
                requestBody = Object.assign({ format: 'json', mode: 'raw' }, overrideRawPayload);
            } else if (state.customCliMode || !cmd) {
                const rawLine = els.cliInput.value.trim();
                if (!rawLine) {
                    if (window.admin && admin.toastr) admin.toastr.warning(i18n.command_required);
                    els.cliInput.focus();
                    return;
                }
                requestBody = {
                    format: 'json',
                    mode: 'raw',
                    c: rawLine,
                    global_options: {
                        no_interaction: !!state.global.no_interaction,
                    },
                };
            } else {
                if (cmd.blocked) {
                    return;
                }
                for (const arg of (cmd.arguments || [])) {
                    if (!arg.required) continue;
                    const v = state.args[arg.name];
                    const missing = arg.is_array
                        ? (!Array.isArray(v) || !v.some(function (x) { return String(x ?? '') !== ''; }))
                        : (v === undefined || v === null || String(v) === '');
                    if (missing) {
                        if (state.consoleMaximized || state.paramsCollapsed) {
                            state.consoleMaximized = false;
                            state.paramsCollapsed = false;
                            renderBuilder();
                            updateParamsVisibility();
                        }
                        const msg = formatTemplate(i18n.missing_required_arg, { name: arg.name });
                        if (window.admin && admin.toastr) admin.toastr.warning(msg);
                        const input = els.builderBody.querySelector('[data-arg-name="' + CSS.escape(arg.name) + '"]');
                        if (input) input.focus();
                        return;
                    }
                }

                snapshot = {
                    command: cmd.name,
                    arguments: JSON.parse(JSON.stringify(state.args)),
                    options: JSON.parse(JSON.stringify(state.options)),
                    global_options: JSON.parse(JSON.stringify(state.global)),
                };

                requestBody = {
                    format: 'json',
                    mode: 'structured',
                    command: cmd.name,
                    arguments: state.args,
                    options: state.options,
                    global_options: state.global,
                    extra: state.global.extra || '',
                };
            }

            state.running = true;
            updateRunButtonState();

            const token = (window.LA && LA.token) ? LA.token : (document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');

            fetch(config.runUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify(requestBody),
                credentials: 'same-origin',
            })
                .then(function (res) {
                    if (res.status === 401 || res.status === 419) {
                        window.location.reload();
                        return null;
                    }
                    return res.json();
                })
                .then(function (data) {
                    if (!data) return;
                    const entry = {
                        command: data.command || ('php artisan ' + (requestBody.c || requestBody.command || '')),
                        raw_command: data.raw_command || requestBody.c || '',
                        exit_code: data.exit_code != null ? data.exit_code : (data.status ? 0 : 1),
                        duration_ms: data.duration_ms != null ? data.duration_ms : 0,
                        executed_at: data.executed_at || '',
                        output_html: data.output_html || '',
                        output_text: data.output_text || '',
                        snapshot: snapshot,
                    };
                    appendConsoleRun(entry);
                    pushHistory({
                        command: entry.command,
                        raw_command: entry.raw_command,
                        exit_code: entry.exit_code,
                        duration_ms: entry.duration_ms,
                        executed_at: entry.executed_at,
                        snapshot: snapshot,
                    });
                })
                .catch(function () {
                    appendConsoleRun({
                        command: requestBody.c ? 'php artisan ' + requestBody.c : 'php artisan ' + (requestBody.command || ''),
                        raw_command: requestBody.c || '',
                        exit_code: 1,
                        duration_ms: 0,
                        executed_at: new Date().toTimeString().slice(0, 8),
                        output_html: escapeHtml(i18n.request_failed),
                        output_text: i18n.request_failed,
                        snapshot: snapshot,
                    });
                })
                .finally(function () {
                    state.running = false;
                    updateRunButtonState();
                });
        }

        function refreshCatalog() {
            const icon = els.refreshBtn.querySelector('i');
            els.refreshBtn.disabled = true;
            if (icon) icon.classList.add('fa-spin');

            fetch(config.commandsUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                credentials: 'same-origin',
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data && data.catalog) {
                        catalog = data.catalog;
                        indexCatalog();
                        updateCounts();
                        renderExplorer();
                        if (state.selectedName && commandIndex.has(state.selectedName)) {
                            updateBuilderHeader();
                            updateParamsVisibility();
                            updateRunButtonState();
                        }
                        if (window.admin && admin.toastr) {
                            admin.toastr.success(i18n.refreshed);
                        }
                    }
                })
                .catch(function () {
                    if (window.admin && admin.toastr) {
                        admin.toastr.error(i18n.request_failed);
                    }
                })
                .finally(function () {
                    els.refreshBtn.disabled = false;
                    if (icon) icon.classList.remove('fa-spin');
                });
        }

        // Event bindings
        els.showHidden.addEventListener('change', function () {
            state.showHidden = els.showHidden.checked;
            indexCatalog();
            renderExplorer();
        });

        els.refreshBtn.addEventListener('click', refreshCatalog);

        els.search.addEventListener('input', function () {
            state.searchQuery = els.search.value;
            els.searchClear.classList.toggle('d-none', !state.searchQuery);
            renderExplorer();
        });

        els.searchClear.addEventListener('click', function () {
            els.search.value = '';
            state.searchQuery = '';
            els.searchClear.classList.add('d-none');
            renderExplorer();
            els.search.focus();
        });

        els.sidebarTabs.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-tab]');
            if (!btn) return;
            state.sidebarTab = btn.dataset.tab;
            els.sidebarTabs.querySelectorAll('[data-tab]').forEach(function (el) {
                el.classList.toggle('is-active', el === btn);
            });
            renderExplorer();
        });

        els.clearHistoryBtn.addEventListener('click', function () {
            state.history = [];
            writeJsonStorage(HIST_KEY, []);
            updateCounts();
            renderExplorer();
        });

        els.explorerBody.addEventListener('click', function (e) {
            const favBtn = e.target.closest('[data-fav]');
            if (favBtn) {
                e.stopPropagation();
                toggleFavorite(favBtn.dataset.fav);
                return;
            }

            const grpBtn = e.target.closest('[data-group]');
            if (grpBtn) {
                const g = grpBtn.dataset.group;
                if (state.expandedGroups.has(g)) state.expandedGroups.delete(g);
                else state.expandedGroups.add(g);
                renderExplorer();
                return;
            }

            const histItem = e.target.closest('[data-hist-idx]');
            if (histItem) {
                const idx = Number(histItem.dataset.histIdx);
                const q = state.searchQuery.trim().toLowerCase();
                const filtered = state.history.filter(function (entry) {
                    return !q || String(entry.command || '').toLowerCase().includes(q);
                });
                const entry = filtered[idx];
                if (!entry) return;
                if (e.target.closest('[data-action="hist-rerun"]')) {
                    executeCommand({ c: entry.raw_command || entry.command });
                    return;
                }
                if (entry.snapshot && entry.snapshot.command && commandIndex.has(entry.snapshot.command)) {
                    selectCommand(entry.snapshot.command, entry.snapshot);
                } else {
                    state.customCliMode = true;
                    els.cliInput.value = entry.raw_command || String(entry.command || '').replace(/^php\s+artisan\s+/i, '');
                    syncCliFromState();
                    els.cliInput.focus();
                }
                return;
            }

            const cmdItem = e.target.closest('[data-cmd]');
            if (cmdItem) {
                selectCommand(cmdItem.dataset.cmd);
            }
        });

        els.headerFav.addEventListener('click', function () {
            if (state.selectedName) toggleFavorite(state.selectedName);
        });

        els.headerHelp.addEventListener('click', function () {
            state.helpOpen = !state.helpOpen;
            if (state.helpOpen) state.consoleMaximized = false;
            renderBuilder();
            updateParamsVisibility();
        });

        els.headerReset.addEventListener('click', function () {
            const cmd = getSelectedCommand();
            if (!cmd) return;
            resetParamsForCommand(cmd);
            renderBuilder();
            syncCliFromState();
            updateRunButtonState();
        });

        els.paramsToggle.addEventListener('click', function () {
            if (state.consoleMaximized) {
                state.consoleMaximized = false;
                state.paramsCollapsed = false;
            } else {
                state.paramsCollapsed = !state.paramsCollapsed;
            }
            renderBuilder();
            updateParamsVisibility();
        });

        els.globalToggle.addEventListener('click', function () {
            state.globalOpen = !state.globalOpen;
            if (state.globalOpen) state.consoleMaximized = false;
            updateParamsVisibility();
            if (state.globalOpen) {
                els.paramsScroll.scrollTop = 0;
            }
        });

        els.expandConsoleBtn.addEventListener('click', function () {
            state.consoleMaximized = !state.consoleMaximized;
            updateParamsVisibility();
        });

        els.builderBody.addEventListener('click', function (e) {
            const quick = e.target.closest('[data-quick]');
            if (quick) {
                selectCommand(quick.dataset.quick);
                return;
            }

            const addArg = e.target.closest('[data-arg-add]');
            if (addArg) {
                const name = addArg.dataset.argAdd;
                if (!Array.isArray(state.args[name])) state.args[name] = [];
                state.args[name].push('');
                renderBuilder();
                syncCliFromState();
                return;
            }

            const remArg = e.target.closest('[data-arg-remove]');
            if (remArg) {
                const name = remArg.dataset.argRemove;
                const idx = Number(remArg.dataset.argIdx);
                if (Array.isArray(state.args[name])) {
                    state.args[name].splice(idx, 1);
                    if (state.args[name].length === 0) state.args[name].push('');
                }
                renderBuilder();
                syncCliFromState();
                return;
            }

            const addOpt = e.target.closest('[data-opt-arr-add]');
            if (addOpt) {
                const name = addOpt.dataset.optArrAdd;
                const isOpt = addOpt.dataset.optOptional === '1';
                if (!Array.isArray(state.options[name])) state.options[name] = [];
                state.options[name].push(isOpt ? { enabled: true, value: '' } : '');
                renderBuilder();
                syncCliFromState();
                return;
            }

            const remOpt = e.target.closest('[data-opt-arr-remove]');
            if (remOpt) {
                const name = remOpt.dataset.optArrRemove;
                const idx = Number(remOpt.dataset.optIdx);
                if (Array.isArray(state.options[name])) {
                    state.options[name].splice(idx, 1);
                }
                renderBuilder();
                syncCliFromState();
                return;
            }

            const negBtn = e.target.closest('[data-neg-val]');
            if (negBtn) {
                const wrap = negBtn.closest('[data-opt-neg]');
                if (!wrap) return;
                const name = wrap.dataset.optNeg;
                const val = negBtn.dataset.negVal;
                state.options[name] = val;
                state.customCliMode = false;
                wrap.querySelectorAll('[data-neg-val]').forEach(function (b) {
                    b.classList.toggle('is-active', b === negBtn);
                });
                const card = wrap.closest('[data-opt-card]');
                if (card) card.classList.toggle('is-active', val !== 'default');
                syncCliFromState();
            }
        });

        els.builderBody.addEventListener('input', function (e) {
            const target = e.target;

            if (target.id === 'la-art-opt-filter') {
                const pos = target.selectionStart;
                state.optionFilter = target.value;
                renderBuilder();
                const next = document.getElementById('la-art-opt-filter');
                if (next) {
                    next.focus();
                    try { next.setSelectionRange(pos, pos); } catch (err) {}
                }
                return;
            }

            if (target.dataset.argName !== undefined) {
                const name = target.dataset.argName;
                if (target.dataset.argIdx !== undefined) {
                    const idx = Number(target.dataset.argIdx);
                    if (!Array.isArray(state.args[name])) state.args[name] = [];
                    state.args[name][idx] = target.value;
                } else {
                    state.args[name] = target.value;
                }
                state.customCliMode = false;
                const card = target.closest('[data-arg-card]');
                if (card) {
                    const filled = Array.isArray(state.args[name])
                        ? state.args[name].some(function (v) { return String(v ?? '') !== ''; })
                        : String(state.args[name] ?? '') !== '';
                    card.classList.toggle('is-filled', filled);
                }
                syncCliFromState();
                return;
            }

            if (target.dataset.optVal !== undefined) {
                const name = target.dataset.optVal;
                const isOpt = target.dataset.optOptional === '1';
                if (isOpt) {
                    const hasVal = target.value !== '';
                    state.options[name] = { enabled: hasVal ? true : (state.options[name]?.enabled || false), value: target.value };
                    const cb = els.builderBody.querySelector('[data-opt-enable="' + CSS.escape(name) + '"]');
                    if (cb) cb.checked = state.options[name].enabled;
                    const card = target.closest('[data-opt-card]');
                    if (card) card.classList.toggle('is-active', !!state.options[name].enabled);
                } else {
                    state.options[name] = target.value;
                    const card = target.closest('[data-opt-card]');
                    if (card) card.classList.toggle('is-active', target.value !== '');
                }
                state.customCliMode = false;
                syncCliFromState();
                return;
            }

            if (target.dataset.optArrInput !== undefined) {
                const name = target.dataset.optArrInput;
                const idx = Number(target.dataset.optIdx);
                if (!Array.isArray(state.options[name])) state.options[name] = [];
                const current = state.options[name][idx];
                if (current && typeof current === 'object' && 'enabled' in current) {
                    state.options[name][idx] = { enabled: true, value: target.value };
                } else {
                    state.options[name][idx] = target.value;
                }
                state.customCliMode = false;
                syncCliFromState();
            }
        });

        els.builderBody.addEventListener('change', function (e) {
            const target = e.target;

            if (target.id === 'la-art-opt-active-only') {
                state.optionActiveOnly = target.checked;
                renderBuilder();
                return;
            }

            if (target.dataset.optFlag !== undefined) {
                const name = target.dataset.optFlag;
                state.options[name] = target.checked;
                state.customCliMode = false;
                const card = target.closest('[data-opt-card]');
                if (card) card.classList.toggle('is-checked', target.checked);
                syncCliFromState();
                return;
            }

            if (target.dataset.optEnable !== undefined) {
                const name = target.dataset.optEnable;
                const prev = state.options[name] && typeof state.options[name] === 'object' ? state.options[name] : { value: '' };
                state.options[name] = { enabled: target.checked, value: prev.value || '' };
                state.customCliMode = false;
                const card = target.closest('[data-opt-card]');
                if (card) card.classList.toggle('is-active', target.checked);
                syncCliFromState();
            }
        });

        // Global option controls
        els.globNoInteraction.addEventListener('change', function () {
            state.global.no_interaction = els.globNoInteraction.checked;
            state.customCliMode = false;
            updateGlobalSummary();
            syncCliFromState();
        });

        els.globAnsi.addEventListener('change', function () {
            state.global.ansi = els.globAnsi.checked;
            state.customCliMode = false;
            updateGlobalSummary();
            syncCliFromState();
        });

        els.globVerbosity.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-verbosity]');
            if (!btn) return;
            state.global.verbosity = btn.dataset.verbosity;
            els.globVerbosity.querySelectorAll('[data-verbosity]').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            state.customCliMode = false;
            updateGlobalSummary();
            syncCliFromState();
        });

        els.globEnv.addEventListener('input', function () {
            state.global.env = els.globEnv.value;
            state.customCliMode = false;
            updateGlobalSummary();
            syncCliFromState();
        });

        els.globExtra.addEventListener('input', function () {
            state.global.extra = els.globExtra.value;
            state.customCliMode = false;
            updateGlobalSummary();
            syncCliFromState();
        });

        // CLI bar
        els.cliInput.addEventListener('input', function () {
            if (getSelectedCommand()) {
                state.customCliMode = true;
                els.customCliBar.classList.remove('d-none');
                updateRunButtonState();
            }
        });

        els.cliInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                executeCommand();
            }
        });

        els.syncFormBtn.addEventListener('click', function () {
            state.customCliMode = false;
            syncCliFromState();
            updateRunButtonState();
        });

        els.copyCmdBtn.addEventListener('click', function () {
            const line = els.cliInput.value.trim();
            if (!line) return;
            const text = /^php\s+artisan\b/i.test(line) ? line : 'php artisan ' + line;
            copyText(text, els.copyCmdBtn, '');
        });

        els.runBtn.addEventListener('click', function () {
            executeCommand();
        });

        // Console actions
        els.wrapBtn.addEventListener('click', function () {
            const wrapped = els.console.classList.toggle('is-wrapped');
            els.wrapBtn.classList.toggle('btn-soft-primary', wrapped);
            els.wrapBtn.classList.toggle('btn-outline-secondary', !wrapped);
        });
        els.wrapBtn.classList.add('btn-soft-primary');
        els.wrapBtn.classList.remove('btn-outline-secondary');

        els.copyOutputBtn.addEventListener('click', function () {
            if (!state.lastOutputText) return;
            copyText(state.lastOutputText, els.copyOutputBtn, i18n.copied);
        });

        els.clearConsoleBtn.addEventListener('click', function () {
            state.runs = [];
            state.lastOutputText = '';
            els.copyOutputBtn.disabled = true;
            els.lastStatus.className = 'd-none';
            els.lastStatus.textContent = '';
            els.lastMeta.textContent = '';
            els.console.querySelectorAll('.la-art-run-entry').forEach(function (n) { n.remove(); });
            if (els.consoleEmpty) {
                els.consoleEmpty.classList.remove('d-none');
            }
        });

        els.console.addEventListener('click', function (e) {
            const copyBtn = e.target.closest('[data-run-copy]');
            if (copyBtn) {
                const run = state.runs[Number(copyBtn.dataset.runCopy)];
                if (run) copyText(run.output_text || '', copyBtn, i18n.copied);
                return;
            }
            const rerunBtn = e.target.closest('[data-run-rerun]');
            if (rerunBtn) {
                const run = state.runs[Number(rerunBtn.dataset.runRerun)];
                if (run && (run.raw_command || run.command)) {
                    executeCommand({ c: run.raw_command || run.command });
                }
            }
        });

        // Initial render & fit to viewport
        indexCatalog();
        updateCounts();
        updateGlobalSummary();
        updateBuilderHeader();
        renderExplorer();
        renderBuilder();
        updateParamsVisibility();
        updateRunButtonState();
        window.__laUpdateArtisanHeight();
        if (window.requestAnimationFrame) {
            window.requestAnimationFrame(window.__laUpdateArtisanHeight);
        }
    };

    if (!window.__laArtisanListenersBound) {
        window.__laArtisanListenersBound = true;

        window.addEventListener('resize', function () {
            if (typeof window.__laUpdateArtisanHeight === 'function') {
                window.__laUpdateArtisanHeight();
            }
        });

        document.addEventListener('keydown', function (e) {
            const root = document.getElementById('la-artisan-terminal');
            if (!root) return;

            const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
            const isEditable = tag === 'input' || tag === 'textarea' || tag === 'select' || (e.target && e.target.isContentEditable);

            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                document.getElementById('la-art-search')?.focus();
                return;
            }

            if (e.key === '/' && !isEditable && !e.ctrlKey && !e.metaKey && !e.altKey) {
                e.preventDefault();
                document.getElementById('la-art-search')?.focus();
                return;
            }

            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                const runBtn = document.getElementById('la-art-run-btn');
                if (runBtn && !runBtn.disabled) {
                    e.preventDefault();
                    runBtn.click();
                }
            }
        });

        ['pjax:end', 'pjax:complete'].forEach(function (evName) {
            document.addEventListener(evName, function () {
                if (typeof window.__laInitArtisanTerminal === 'function') {
                    window.__laInitArtisanTerminal();
                }
                if (typeof window.__laUpdateArtisanHeight === 'function') {
                    window.__laUpdateArtisanHeight();
                }
            });
        });
    }

    window.__laInitArtisanTerminal();
})();
</script>
