@php
    $i18n = [
        'connection'                 => trans('lavero-admin-helpers::helpers.db_connection'),
        'readonly_enforced'          => trans('lavero-admin-helpers::helpers.db_readonly_enforced'),
        'readonly_blocked'           => trans('lavero-admin-helpers::helpers.db_readonly_blocked'),
        'schema_refreshed'           => trans('lavero-admin-helpers::helpers.db_schema_refreshed'),
        'tables_count'               => trans('lavero-admin-helpers::helpers.db_tables_count'),
        'keys_count'                 => trans('lavero-admin-helpers::helpers.db_keys_count'),
        'no_tables'                  => trans('lavero-admin-helpers::helpers.db_no_tables'),
        'no_keys'                    => trans('lavero-admin-helpers::helpers.db_no_keys'),
        'no_saved'                   => trans('lavero-admin-helpers::helpers.db_no_saved'),
        'no_history'                 => trans('lavero-admin-helpers::helpers.db_no_history'),
        'no_matches'                 => trans('lavero-admin-helpers::helpers.db_no_matches'),
        'loading_schema'             => trans('lavero-admin-helpers::helpers.db_loading_schema'),
        'loading_table'              => trans('lavero-admin-helpers::helpers.db_loading_table'),
        'browse_table'               => trans('lavero-admin-helpers::helpers.db_browse_table'),
        'insert_identifier'          => trans('lavero-admin-helpers::helpers.db_insert_identifier'),
        'columns'                    => trans('lavero-admin-helpers::helpers.db_columns'),
        'indexes'                    => trans('lavero-admin-helpers::helpers.db_indexes'),
        'foreign_keys'               => trans('lavero-admin-helpers::helpers.db_foreign_keys'),
        'rows_approx'                => trans('lavero-admin-helpers::helpers.db_rows_approx'),
        'primary_key_short'          => trans('lavero-admin-helpers::helpers.db_primary_key_short'),
        'nullable_short'             => trans('lavero-admin-helpers::helpers.db_nullable_short'),
        'editor_placeholder_sql'     => trans('lavero-admin-helpers::helpers.db_editor_placeholder_sql'),
        'editor_placeholder_redis'   => trans('lavero-admin-helpers::helpers.db_editor_placeholder_redis'),
        'explain'                    => trans('lavero-admin-helpers::helpers.db_explain'),
        'run_query'                  => trans('lavero-admin-helpers::helpers.db_run_query'),
        'run_selection'              => trans('lavero-admin-helpers::helpers.db_run_selection'),
        'running'                    => trans('lavero-admin-helpers::helpers.db_running'),
        'save_query_prompt'          => trans('lavero-admin-helpers::helpers.db_save_query_prompt'),
        'saved_toast'                => trans('lavero-admin-helpers::helpers.db_saved_toast'),
        'delete_saved'               => trans('lavero-admin-helpers::helpers.db_delete_saved'),
        'expand_results'             => trans('lavero-admin-helpers::helpers.db_expand_results'),
        'restore_results'            => trans('lavero-admin-helpers::helpers.db_restore_results'),
        'empty_results_title'        => trans('lavero-admin-helpers::helpers.db_empty_results_title'),
        'empty_results_desc'         => trans('lavero-admin-helpers::helpers.db_empty_results_desc'),
        'empty_set'                  => trans('lavero-admin-helpers::helpers.db_empty_set'),
        'rows_returned'              => trans('lavero-admin-helpers::helpers.db_rows_returned'),
        'rows_truncated'             => trans('lavero-admin-helpers::helpers.db_rows_truncated'),
        'rows_affected'              => trans('lavero-admin-helpers::helpers.db_rows_affected'),
        'statement_ok'               => trans('lavero-admin-helpers::helpers.db_statement_ok'),
        'copied'                     => trans('lavero-admin-helpers::helpers.artisan_copied'),
        'confirm_destructive_title'  => trans('lavero-admin-helpers::helpers.db_confirm_destructive_title'),
        'confirm_destructive_text'   => trans('lavero-admin-helpers::helpers.db_confirm_destructive_text'),
        'confirm_run'                => trans('lavero-admin-helpers::helpers.db_confirm_run'),
        'cancel'                     => trans('lavero-admin-helpers::helpers.db_cancel'),
        'query_required'             => trans('lavero-admin-helpers::helpers.db_query_required'),
        'request_failed'             => trans('lavero-admin-helpers::helpers.db_request_failed'),
        'redis_quick'                => trans('lavero-admin-helpers::helpers.db_redis_quick'),
        'rerun'                      => trans('lavero-admin-helpers::helpers.artisan_rerun'),
        'dbsize'                     => trans('lavero-admin-helpers::helpers.db_dbsize'),
        'memory'                     => trans('lavero-admin-helpers::helpers.db_memory'),
    ];
    $config = [
        'runUrl'           => $runUrl,
        'schemaUrl'        => $schemaUrl,
        'tableUrl'         => $tableUrl,
        'connections'      => $connections,
        'readonlyEnforced' => (bool) $readonlyEnforced,
        'i18n'             => $i18n,
    ];
@endphp

<style>
    .la-db-root {
        --la-db-console-fg: #e2e8f0;
    }

    .la-db-toolbar {
        padding: 8px 14px;
        margin-bottom: 12px;
    }

    .la-db-workbench {
        display: grid;
        grid-template-columns: minmax(280px, 340px) minmax(0, 1fr);
        gap: 12px;
        align-items: stretch;
        min-height: 460px;
    }

    .la-db-explorer-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
        min-width: 0;
        margin-bottom: 0;
    }

    .la-db-explorer-top {
        flex-shrink: 0;
        padding: 10px 12px 8px;
    }

    .la-db-explorer-list {
        flex: 1 1 0;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .la-db-explorer-footer {
        flex-shrink: 0;
        padding: 8px 12px;
    }

    .la-db-workspace {
        display: flex;
        flex-direction: column;
        height: 100%;
        min-height: 0;
        min-width: 0;
        gap: 12px;
    }

    .la-db-editor-card {
        flex: 0 0 auto;
        display: flex;
        flex-direction: column;
        min-height: 0;
        margin-bottom: 0;
    }

    .la-db-editor-header {
        flex-shrink: 0;
        padding: 8px 12px;
        gap: 8px;
    }

    .la-db-editor-body {
        padding: 8px 12px 6px;
    }

    .la-db-workspace.is-results-maximized .la-db-editor-body,
    .la-db-workspace.is-editor-collapsed .la-db-editor-body {
        display: none;
    }

    .la-db-textarea {
        font-family: var(--la-font-mono);
        font-size: 0.84rem;
        line-height: 1.5;
        resize: vertical;
        min-height: 92px;
        max-height: 260px;
        background: var(--la-input-bg);
        color: var(--la-text-strong);
        border-color: var(--la-input-border);
    }

    .la-db-action-bar {
        flex-shrink: 0;
        padding: 7px 12px;
        background: var(--la-card-footer-bg);
        border-top: 1px solid var(--la-border);
    }

    .la-db-results-card {
        flex: 1 1 0;
        min-height: 220px;
        display: flex;
        flex-direction: column;
        margin-bottom: 0;
    }

    .la-db-results-header {
        flex-shrink: 0;
        padding: 8px 12px;
        gap: 8px;
    }

    .la-db-results-body {
        flex: 1 1 0;
        min-height: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .la-db-table-scroll {
        flex: 1 1 0;
        min-height: 0;
        overflow: auto;
    }

    .la-db-results-table {
        font-size: 0.8rem;
        border-collapse: separate;
        border-spacing: 0;
    }

    .la-db-results-table thead th {
        position: sticky;
        top: 0;
        z-index: 4;
        background-color: var(--la-surface-subtle) !important;
        --bs-table-bg: var(--la-surface-subtle);
        --bs-table-accent-bg: var(--la-surface-subtle);
        box-shadow: inset 0 -1px 0 var(--la-border-strong);
        border-bottom: 1px solid var(--la-border-strong);
        white-space: nowrap;
        cursor: pointer;
        user-select: none;
        padding: 7px 10px;
        font-family: var(--la-font-mono);
        font-size: 0.76rem;
        color: var(--la-text-secondary);
    }

    .la-db-results-table thead th:hover {
        color: var(--la-text-strong);
        background-color: var(--la-surface-hover) !important;
        --bs-table-bg: var(--la-surface-hover);
        --bs-table-accent-bg: var(--la-surface-hover);
    }

    .la-db-results-table tbody td {
        padding: 6px 10px;
        max-width: 280px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-family: var(--la-font-mono);
        font-size: 0.78rem;
        border-color: var(--la-border);
    }

    .la-db-results-table tbody td.is-inspectable {
        cursor: pointer;
    }

    .la-db-results-table tbody td.is-inspectable:hover {
        background: var(--la-primary-soft-bg);
    }

    .la-db-rownum {
        color: var(--la-text-subtle);
        text-align: right;
        width: 42px;
        cursor: default !important;
        user-select: none;
    }

    .la-db-null-pill {
        display: inline-block;
        padding: 1px 5px;
        border-radius: 4px;
        font-size: 0.68rem;
        font-style: italic;
        background: var(--la-surface-subtle);
        color: var(--la-text-muted);
    }

    .la-db-console {
        flex: 1 1 0;
        min-height: 0;
        height: 100%;
        background: var(--la-console-bg);
        color: var(--la-db-console-fg);
        border: 0;
        border-radius: 0 0 var(--la-radius-lg) var(--la-radius-lg);
        overflow: auto;
        padding: 12px 14px;
        margin: 0;
        font-family: var(--la-font-mono);
        font-size: 0.79rem;
        line-height: 1.5;
        white-space: pre;
    }

    .la-db-console.is-wrapped {
        white-space: pre-wrap;
        word-break: break-word;
    }

    .la-db-empty {
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 6px;
        padding: 18px 16px;
        color: var(--la-text-muted);
    }

    .la-db-table-item {
        border-bottom: 1px solid var(--la-border);
    }

    .la-db-table-item:last-child {
        border-bottom: 0;
    }

    .la-db-table-row {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        width: 100%;
        max-width: 100%;
        overflow: hidden;
        padding: 7px 10px;
        cursor: pointer;
        transition: background-color 0.12s ease;
    }

    .la-db-table-row:hover {
        background: var(--la-surface-hover);
    }

    .la-db-table-row.is-expanded {
        background: var(--la-primary-soft-bg);
    }

    .la-db-table-main {
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
        flex: 1 1 0;
        overflow: hidden;
    }

    .la-db-table-name {
        flex: 1 1 0;
        min-width: 0;
        font-family: var(--la-font-mono);
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--la-text-strong);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .la-db-table-meta {
        flex-shrink: 0;
        font-size: 0.7rem;
        color: var(--la-text-muted);
        white-space: nowrap;
        transition: opacity 0.12s ease;
    }

    .la-db-table-browse-btn {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        z-index: 2;
        opacity: 0;
        pointer-events: none;
        background: var(--la-surface-elevated);
        border-color: var(--la-border-strong);
        box-shadow: -10px 0 12px var(--la-surface-hover);
        transition: opacity 0.12s ease, background-color 0.12s ease, border-color 0.12s ease;
    }

    .la-db-table-row:hover .la-db-table-meta,
    .la-db-table-row:focus-within .la-db-table-meta {
        opacity: 0;
    }

    .la-db-table-row:hover .la-db-table-browse-btn,
    .la-db-table-row:focus-within .la-db-table-browse-btn {
        opacity: 1;
        pointer-events: auto;
    }

    .la-db-table-row.is-expanded .la-db-table-browse-btn {
        box-shadow: -10px 0 12px var(--la-surface);
    }

    @media (hover: none) {
        .la-db-table-row {
            padding-right: 36px;
        }
        .la-db-table-browse-btn {
            opacity: 1;
            pointer-events: auto;
            box-shadow: none;
        }
    }

    .la-db-table-detail {
        padding: 4px 10px 8px 26px;
        background: var(--la-bg);
        border-top: 1px solid var(--la-border);
    }

    .la-db-col-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        padding: 3px 6px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.74rem;
    }

    .la-db-col-row:hover {
        background: var(--la-surface-subtle);
    }

    .la-db-col-name {
        font-family: var(--la-font-mono);
        color: var(--la-text-strong);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .la-db-col-type {
        font-family: var(--la-font-mono);
        font-size: 0.68rem;
        color: var(--la-text-muted);
        white-space: nowrap;
    }

    .la-db-snippet-chip {
        display: inline-flex;
        align-items: center;
        padding: 2px 7px;
        border-radius: var(--la-radius-sm);
        border: 1px solid var(--la-border);
        background: var(--la-surface-elevated);
        color: var(--la-text-secondary);
        font-family: var(--la-font-mono);
        font-size: 0.71rem;
        cursor: pointer;
        white-space: nowrap;
        transition: border-color 0.12s ease, background-color 0.12s ease, color 0.12s ease;
    }

    .la-db-snippet-chip:hover {
        border-color: var(--la-primary-active);
        background: var(--la-primary-soft-bg);
        color: var(--la-text-strong);
    }

    .la-db-hist-item {
        padding: 8px 12px;
        border-bottom: 1px solid var(--la-border);
    }

    .la-db-hist-item:last-child {
        border-bottom: 0;
    }

    .la-db-hist-item:hover {
        background: var(--la-surface-hover);
    }

    .la-db-hist-sql {
        font-family: var(--la-font-mono);
        font-size: 0.76rem;
        color: var(--la-text-strong);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-all;
        cursor: pointer;
    }

    .la-db-hist-sql:hover {
        text-decoration: underline;
    }

    .la-db-kbd {
        font-family: var(--la-font-mono);
        font-size: 0.68rem;
        padding: 1px 5px;
        border-radius: 4px;
        border: 1px solid var(--la-border-strong);
        background: var(--la-surface-subtle);
        color: var(--la-text-muted);
    }

    .la-db-error-box {
        padding: 12px 14px;
        margin: 12px;
        border-radius: var(--la-radius-md);
        background: var(--la-danger-soft-bg);
        border: 1px solid var(--la-danger-soft-border);
        color: var(--la-danger-soft-text);
        font-family: var(--la-font-mono);
        font-size: 0.8rem;
        white-space: pre-wrap;
        word-break: break-word;
    }

    @media (max-width: 991.98px) {
        .la-db-workbench {
            display: flex;
            flex-direction: column;
            height: auto !important;
            min-height: 0;
        }
        .la-db-explorer-card {
            height: auto;
        }
        .la-db-explorer-list {
            flex: none;
            max-height: 240px;
        }
        .la-db-workspace {
            height: auto;
        }
        .la-db-results-card {
            min-height: 300px;
        }
        .la-db-table-scroll,
        .la-db-console {
            max-height: 440px;
        }
    }

    @media (max-width: 767.98px) {
        .la-db-action-bar-inner {
            flex-direction: column;
            align-items: stretch !important;
        }
        .la-db-action-btns {
            width: 100%;
        }
        .la-db-action-btns .btn {
            flex: 1;
        }
    }
</style>

<div class="la-db-root" id="la-database-terminal">
    <!-- Compact Top Toolbar -->
    <div class="la-toolbar la-db-toolbar">
        <div class="la-toolbar-group">
            <select id="la-db-connection" class="form-select form-select-sm font-monospace" style="width:auto;min-width:165px;" aria-label="{{ trans('lavero-admin-helpers::helpers.db_connection') }}">
                @if(!empty($connections['dbs']))
                    <optgroup label="{{ trans('lavero-admin-helpers::helpers.db_connections_sql') }}">
                        @foreach($connections['dbs'] as $db)
                            <option value="{{ $db['value'] }}" {{ !empty($db['selected']) ? 'selected' : '' }}>
                                {{ $db['option'] }} ({{ $db['driver'] }})
                            </option>
                        @endforeach
                    </optgroup>
                @endif
                @if(!empty($connections['redis']))
                    <optgroup label="{{ trans('lavero-admin-helpers::helpers.db_connections_redis') }}">
                        @foreach($connections['redis'] as $redis)
                            <option value="{{ $redis['value'] }}">
                                {{ $redis['option'] }} (redis)
                            </option>
                        @endforeach
                    </optgroup>
                @endif
            </select>

            <span class="la-pill" id="la-db-conn-pill">
                <span class="la-dot la-dot--success" id="la-db-conn-dot"></span>
                <span id="la-db-conn-label" class="font-monospace">—</span>
            </span>

            <span class="la-badge la-badge--neutral la-tabular d-none" id="la-db-version-badge"></span>

            <div class="d-inline-flex align-items-center gap-1" id="la-db-limit-wrap">
                <span class="small text-muted">{{ trans('lavero-admin-helpers::helpers.db_limit') }}:</span>
                <select id="la-db-limit" class="form-select form-select-sm la-tabular" style="width:auto;">
                    <option value="50">50</option>
                    <option value="100" selected>100</option>
                    <option value="250">250</option>
                    <option value="500">500</option>
                    <option value="1000">1000</option>
                    <option value="0">{{ trans('lavero-admin-helpers::helpers.db_limit_all') }}</option>
                </select>
            </div>
        </div>

        <div class="la-toolbar-group">
            <label
                class="form-check form-switch mb-0 d-inline-flex align-items-center gap-2 small {{ $readonlyEnforced ? 'text-warning' : 'text-muted' }}"
                style="cursor:{{ $readonlyEnforced ? 'not-allowed' : 'pointer' }};"
                title="{{ $readonlyEnforced ? trans('lavero-admin-helpers::helpers.db_readonly_enforced') : trans('lavero-admin-helpers::helpers.db_readonly') }}"
            >
                <input class="form-check-input m-0" type="checkbox" id="la-db-readonly" {{ $readonlyEnforced ? 'checked disabled' : '' }}>
                <span>
                    @if($readonlyEnforced)<i class="icon-lock me-1"></i>@endif{{ trans('lavero-admin-helpers::helpers.db_readonly') }}
                </span>
            </label>

            <button type="button" class="btn btn-sm btn-outline-secondary" id="la-db-refresh-schema">
                <i class="icon-sync me-1"></i>{{ trans('lavero-admin-helpers::helpers.db_refresh_schema') }}
            </button>
        </div>
    </div>

    <!-- Viewport-Locked Workbench -->
    <div class="la-db-workbench" id="la-db-workbench">
        <!-- Left Column: Schema / Saved / History -->
        <div class="card la-db-explorer-card">
            <div class="la-db-explorer-top">
                <div class="input-group input-group-sm mb-2">
                    <span class="input-group-text"><i class="icon-search"></i></span>
                    <input
                        type="text"
                        class="form-control"
                        id="la-db-search"
                        autocomplete="off"
                        placeholder="{{ trans('lavero-admin-helpers::helpers.db_search_placeholder') }}"
                    >
                    <button type="button" class="btn btn-outline-secondary d-none" id="la-db-search-clear">
                        <i class="icon-times"></i>
                    </button>
                    <span class="input-group-text d-none d-md-inline-flex"><span class="la-db-kbd">/</span></span>
                </div>

                <div class="la-segmented w-100" role="tablist" id="la-db-sidebar-tabs">
                    <button type="button" class="la-segmented__item is-active flex-fill" data-tab="schema" role="tab">
                        <i class="icon-database"></i>
                        <span>{{ trans('lavero-admin-helpers::helpers.db_tab_schema') }}</span>
                        <span class="la-segmented__meta la-tabular" id="la-db-schema-count">0</span>
                    </button>
                    <button type="button" class="la-segmented__item flex-fill" data-tab="saved" role="tab">
                        <i class="icon-bookmark"></i>
                        <span>{{ trans('lavero-admin-helpers::helpers.db_tab_saved') }}</span>
                        <span class="la-segmented__meta la-tabular" id="la-db-saved-count">0</span>
                    </button>
                    <button type="button" class="la-segmented__item flex-fill" data-tab="history" role="tab">
                        <i class="icon-history"></i>
                        <span>{{ trans('lavero-admin-helpers::helpers.db_tab_history') }}</span>
                        <span class="la-segmented__meta la-tabular" id="la-db-hist-count">0</span>
                    </button>
                </div>
            </div>

            <div class="la-db-explorer-list border-top" id="la-db-explorer-body"></div>

            <div class="card-footer la-db-explorer-footer d-none justify-content-end" id="la-db-history-footer">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="la-db-clear-history">
                    <i class="icon-trash me-1"></i>{{ trans('lavero-admin-helpers::helpers.db_clear_history') }}
                </button>
            </div>
        </div>

        <!-- Right Column: Pinned Query Editor + Always-Visible Results -->
        <div class="la-db-workspace" id="la-db-workspace">
            <!-- Top Card: Multi-line Query Editor -->
            <div class="card la-db-editor-card">
                <div class="card-header la-db-editor-header d-flex flex-wrap align-items-center justify-content-between">
                    <div class="d-flex flex-wrap align-items-center gap-1 min-w-0 flex-grow-1" id="la-db-snippets"></div>
                    <div class="d-flex align-items-center gap-1 flex-shrink-0">
                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" id="la-db-save-btn" title="{{ trans('lavero-admin-helpers::helpers.db_save_query') }}">
                            <i class="icon-bookmark"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" id="la-db-clear-editor-btn" title="{{ trans('lavero-admin-helpers::helpers.db_clear_editor') }}">
                            <i class="icon-eraser"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" id="la-db-toggle-editor-btn" title="{{ trans('lavero-admin-helpers::helpers.db_toggle_editor') }}">
                            <i class="icon-chevron-up" id="la-db-editor-chevron"></i>
                        </button>
                    </div>
                </div>

                <div class="la-db-editor-body">
                    <textarea
                        id="la-db-editor"
                        class="form-control la-db-textarea"
                        rows="4"
                        spellcheck="false"
                        placeholder="{{ trans('lavero-admin-helpers::helpers.db_editor_placeholder_sql') }}"
                    ></textarea>
                </div>

                <div class="la-db-action-bar">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 la-db-action-bar-inner">
                        <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                            <span class="d-none d-md-inline"><span class="la-db-kbd">Ctrl+Enter</span></span>
                            <span class="la-badge la-badge--info d-none" id="la-db-selection-badge">
                                <i class="icon-code"></i>{{ trans('lavero-admin-helpers::helpers.db_selection_active') }}
                            </span>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-1 la-db-action-btns">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="la-db-explain-btn">
                                <i class="icon-align-left me-1"></i>{{ trans('lavero-admin-helpers::helpers.db_explain') }}
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="la-db-copy-query-btn" title="{{ trans('lavero-admin-helpers::helpers.db_copy_query') }}">
                                <i class="icon-copy"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-primary text-nowrap px-3" id="la-db-run-btn">
                                <i class="icon-play me-1" id="la-db-run-icon"></i>
                                <span id="la-db-run-label">{{ trans('lavero-admin-helpers::helpers.db_run_query') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Card: Always-Visible Results Workspace -->
            <div class="card la-db-results-card">
                <div class="card-header la-db-results-header d-flex flex-wrap align-items-center justify-content-between">
                    <div class="d-flex flex-wrap align-items-center gap-2 min-w-0">
                        <i class="icon-table text-muted"></i>
                        <span class="small fw-semibold">{{ trans('lavero-admin-helpers::helpers.db_results') }}</span>
                        <span id="la-db-status-badge" class="d-none"></span>
                        <span id="la-db-trunc-badge" class="d-none"></span>
                        <span id="la-db-duration-label" class="small text-muted la-tabular"></span>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-1">
                        <input
                            type="text"
                            class="form-control form-control-sm d-none"
                            id="la-db-filter-input"
                            style="width:160px;"
                            placeholder="{{ trans('lavero-admin-helpers::helpers.db_filter_results') }}"
                        >

                        <div class="la-segmented" id="la-db-view-tabs">
                            <button type="button" class="la-segmented__item is-active" data-view="table">{{ trans('lavero-admin-helpers::helpers.db_view_table') }}</button>
                            <button type="button" class="la-segmented__item" data-view="json">{{ trans('lavero-admin-helpers::helpers.db_view_json') }}</button>
                            <button type="button" class="la-segmented__item" data-view="text">{{ trans('lavero-admin-helpers::helpers.db_view_text') }}</button>
                        </div>

                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" id="la-db-export-csv-btn" disabled title="{{ trans('lavero-admin-helpers::helpers.db_export_csv') }}">
                            <i class="icon-download me-1"></i><span class="d-none d-md-inline">{{ trans('lavero-admin-helpers::helpers.db_export_csv') }}</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" id="la-db-copy-json-btn" disabled title="{{ trans('lavero-admin-helpers::helpers.db_copy_json') }}">
                            <i class="icon-copy me-1"></i><span class="d-none d-md-inline">{{ trans('lavero-admin-helpers::helpers.db_copy_json') }}</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-1 px-2" id="la-db-expand-results-btn" title="{{ trans('lavero-admin-helpers::helpers.db_expand_results') }}">
                            <i class="icon-expand" id="la-db-expand-results-icon"></i>
                        </button>
                    </div>
                </div>

                <div class="card-body la-db-results-body" id="la-db-results-body">
                    <div class="la-db-empty" id="la-db-results-empty">
                        <div class="la-empty__icon" style="width:42px;height:42px;font-size:1.1rem;"><i class="icon-database"></i></div>
                        <div class="fw-semibold" style="color:var(--la-text-strong);font-size:.92rem;">{{ trans('lavero-admin-helpers::helpers.db_empty_results_title') }}</div>
                        <div class="small" style="max-width:420px;">{{ trans('lavero-admin-helpers::helpers.db_empty_results_desc') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cell Inspector Modal -->
    <div class="modal fade" id="la-db-cell-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h5 class="modal-title small fw-semibold d-flex align-items-center gap-2 mb-0">
                        <i class="icon-code text-muted"></i>
                        <span>{{ trans('lavero-admin-helpers::helpers.db_cell_inspector') }}</span>
                        <code class="la-code" id="la-db-cell-col"></code>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ trans('lavero-admin-helpers::helpers.db_close') }}"></button>
                </div>
                <div class="modal-body p-3">
                    <pre class="la-code-block mb-0" id="la-db-cell-value" style="max-height:420px;"></pre>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="la-db-cell-copy">
                        <i class="icon-copy me-1"></i>{{ trans('lavero-admin-helpers::helpers.db_copy_value') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ trans('lavero-admin-helpers::helpers.db_close') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="application/json" id="la-db-config-data">{!! json_encode($config, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}</script>

<script>
(function () {
    const SAVED_KEY = 'la-db-saved-v1';
    const HIST_KEY = 'la-db-history-v2';
    const MAX_HISTORY = 60;

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatTemplate(template, vars) {
        let out = String(template || '');
        Object.keys(vars || {}).forEach(function (k) {
            out = out.replace(new RegExp(':' + k, 'g'), String(vars[k]));
        });
        return out;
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
        } catch (e) {}
    }

    function formatBytes(bytes) {
        if (bytes === null || bytes === undefined || isNaN(Number(bytes))) return '';
        const n = Number(bytes);
        if (n < 1024) return n + ' B';
        if (n < 1048576) return (n / 1024).toFixed(1) + ' KB';
        if (n < 1073741824) return (n / 1048576).toFixed(1) + ' MB';
        return (n / 1073741824).toFixed(2) + ' GB';
    }

    function fallbackCopy(text) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        ta.remove();
    }

    function copyText(text, button, labelCopied) {
        const done = function () {
            if (!button) return;
            const orig = button.innerHTML;
            button.innerHTML = '<i class="icon-check text-success"></i>' + (labelCopied ? ' ' + escapeHtml(labelCopied) : '');
            setTimeout(function () { button.innerHTML = orig; }, 1300);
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

    function isDestructiveClient(query, isRedis) {
        const trimmed = String(query || '').trim();
        if (!trimmed) return false;
        if (isRedis) {
            return /^(FLUSHDB|FLUSHALL|SWAPDB)\b/i.test(trimmed);
        }
        const noComments = trimmed
            .replace(/^(\s*(--[^\n]*\n|#[^\n]*\n|\/\*[\s\S]*?\*\/))+/, '')
            .trim();
        const verbMatch = noComments.match(/^([A-Za-z]+)/);
        const verb = verbMatch ? verbMatch[1].toUpperCase() : '';
        if (verb === 'DROP' || verb === 'TRUNCATE') return true;
        if (verb === 'DELETE' || verb === 'UPDATE') {
            const stripped = noComments.replace(/'(?:''|\\'|[^'])*'/g, "''").replace(/"(?:""|\\"|[^"])*"/g, '""');
            return !/\bWHERE\b/i.test(stripped);
        }
        return false;
    }

    function quoteIdent(name, driver) {
        const d = String(driver || '').toLowerCase();
        if (d === 'mysql' || d === 'mariadb') return '`' + String(name).replace(/`/g, '``') + '`';
        if (d === 'sqlsrv') return '[' + String(name).replace(/\]/g, ']]') + ']';
        return '"' + String(name).replace(/"/g, '""') + '"';
    }

    function quoteRedisKey(key) {
        const s = String(key);
        if (!/[\s"'\\]/.test(s)) return s;
        return '"' + s.replace(/\\/g, '\\\\').replace(/"/g, '\\"') + '"';
    }

    function cellDisplayText(value) {
        if (value === null || value === undefined) return '';
        if (typeof value === 'object') return JSON.stringify(value);
        return String(value);
    }

    function prettyCellValue(value) {
        if (value === null || value === undefined) return 'NULL';
        if (typeof value === 'object') return JSON.stringify(value, null, 2);
        const str = String(value);
        const trimmed = str.trim();
        if ((trimmed.startsWith('{') && trimmed.endsWith('}')) || (trimmed.startsWith('[') && trimmed.endsWith(']'))) {
            try {
                return JSON.stringify(JSON.parse(trimmed), null, 2);
            } catch (e) {}
        }
        return str;
    }

    window.__laUpdateDbHeight = function () {
        const wb = document.getElementById('la-db-workbench');
        if (!wb) return;
        if (window.innerWidth < 992) {
            wb.style.height = '';
            return;
        }
        const rect = wb.getBoundingClientRect();
        const available = Math.max(460, Math.floor(window.innerHeight - rect.top - 20));
        wb.style.height = available + 'px';
    };

    window.__laInitDbTerminal = function () {
        const root = document.getElementById('la-database-terminal');
        if (!root || root.dataset.dbTerminalInitialized === '1') {
            window.__laUpdateDbHeight();
            return;
        }
        root.dataset.dbTerminalInitialized = '1';

        const configEl = document.getElementById('la-db-config-data');
        if (!configEl) return;

        const config = JSON.parse(configEl.textContent || '{}');
        const i18n = config.i18n || {};
        const connMeta = new Map();
        ((config.connections && config.connections.dbs) || []).forEach(function (c) { connMeta.set(c.value, c); });
        ((config.connections && config.connections.redis) || []).forEach(function (c) { connMeta.set(c.value, c); });

        const els = {
            connSelect: document.getElementById('la-db-connection'),
            connDot: document.getElementById('la-db-conn-dot'),
            connLabel: document.getElementById('la-db-conn-label'),
            versionBadge: document.getElementById('la-db-version-badge'),
            limitWrap: document.getElementById('la-db-limit-wrap'),
            limitSelect: document.getElementById('la-db-limit'),
            readonly: document.getElementById('la-db-readonly'),
            refreshSchema: document.getElementById('la-db-refresh-schema'),
            search: document.getElementById('la-db-search'),
            searchClear: document.getElementById('la-db-search-clear'),
            sidebarTabs: document.getElementById('la-db-sidebar-tabs'),
            schemaCount: document.getElementById('la-db-schema-count'),
            savedCount: document.getElementById('la-db-saved-count'),
            histCount: document.getElementById('la-db-hist-count'),
            explorerBody: document.getElementById('la-db-explorer-body'),
            historyFooter: document.getElementById('la-db-history-footer'),
            clearHistoryBtn: document.getElementById('la-db-clear-history'),
            workspace: document.getElementById('la-db-workspace'),
            snippets: document.getElementById('la-db-snippets'),
            saveBtn: document.getElementById('la-db-save-btn'),
            clearEditorBtn: document.getElementById('la-db-clear-editor-btn'),
            toggleEditorBtn: document.getElementById('la-db-toggle-editor-btn'),
            editorChevron: document.getElementById('la-db-editor-chevron'),
            editor: document.getElementById('la-db-editor'),
            selectionBadge: document.getElementById('la-db-selection-badge'),
            explainBtn: document.getElementById('la-db-explain-btn'),
            copyQueryBtn: document.getElementById('la-db-copy-query-btn'),
            runBtn: document.getElementById('la-db-run-btn'),
            runIcon: document.getElementById('la-db-run-icon'),
            runLabel: document.getElementById('la-db-run-label'),
            statusBadge: document.getElementById('la-db-status-badge'),
            truncBadge: document.getElementById('la-db-trunc-badge'),
            durationLabel: document.getElementById('la-db-duration-label'),
            filterInput: document.getElementById('la-db-filter-input'),
            viewTabs: document.getElementById('la-db-view-tabs'),
            exportCsvBtn: document.getElementById('la-db-export-csv-btn'),
            copyJsonBtn: document.getElementById('la-db-copy-json-btn'),
            expandResultsBtn: document.getElementById('la-db-expand-results-btn'),
            expandResultsIcon: document.getElementById('la-db-expand-results-icon'),
            resultsBody: document.getElementById('la-db-results-body'),
            cellModalEl: document.getElementById('la-db-cell-modal'),
            cellCol: document.getElementById('la-db-cell-col'),
            cellValue: document.getElementById('la-db-cell-value'),
            cellCopy: document.getElementById('la-db-cell-copy'),
        };

        const state = {
            connection: els.connSelect.value || '',
            sidebarTab: 'schema',
            searchQuery: '',
            viewMode: 'table',
            editorCollapsed: false,
            resultsMaximized: false,
            running: false,
            schemaLoading: false,
            schemaCache: new Map(),
            tableCache: new Map(),
            expandedTables: new Set(),
            lastResult: null,
            resultFilter: '',
            sortCol: null,
            sortDir: 'asc',
            saved: Array.isArray(readJsonStorage(SAVED_KEY, [])) ? readJsonStorage(SAVED_KEY, []) : [],
            history: Array.isArray(readJsonStorage(HIST_KEY, [])) ? readJsonStorage(HIST_KEY, []) : [],
            lastCellText: '',
        };

        function getCurrentMeta() {
            return connMeta.get(state.connection) || { type: 'db', driver: 'sql', database: '', value: state.connection };
        }

        function isRedis() {
            return getCurrentMeta().type === 'redis';
        }

        function getHistoryForConnection() {
            return state.history.filter(function (h) { return h.connection === state.connection; });
        }

        function updateConnectionUI() {
            const meta = getCurrentMeta();
            const redis = meta.type === 'redis';
            els.connDot.className = 'la-dot ' + (redis ? 'la-dot--info' : 'la-dot--success');
            els.connLabel.textContent = meta.database ? (meta.driver + ' · ' + meta.database) : (meta.driver || meta.name || '—');
            els.limitWrap.classList.toggle('d-none', redis);
            els.explainBtn.classList.toggle('d-none', redis || meta.driver === 'mongodb');
            els.editor.placeholder = redis ? i18n.editor_placeholder_redis : i18n.editor_placeholder_sql;
            renderSnippets();
            updateCounts();
        }

        function renderSnippets() {
            const meta = getCurrentMeta();
            const driver = String(meta.driver || '').toLowerCase();
            let items = [];
            if (meta.type === 'redis') {
                items = [
                    { label: 'PING', sql: 'PING' },
                    { label: 'DBSIZE', sql: 'DBSIZE' },
                    { label: 'INFO', sql: 'INFO' },
                    { label: 'SCAN 50', sql: 'SCAN 0 COUNT 50' },
                ];
            } else if (driver === 'sqlite') {
                items = [
                    { label: 'TABLES', sql: "SELECT name, type FROM sqlite_master WHERE type='table' ORDER BY name" },
                    { label: 'SELECT', sql: 'SELECT * FROM table_name LIMIT 50' },
                    { label: 'COUNT', sql: 'SELECT COUNT(*) AS total FROM table_name' },
                ];
            } else if (driver === 'pgsql') {
                items = [
                    { label: 'TABLES', sql: 'SELECT tablename FROM pg_catalog.pg_tables WHERE schemaname = current_schema() ORDER BY tablename' },
                    { label: 'SELECT', sql: 'SELECT * FROM table_name LIMIT 50' },
                    { label: 'COUNT', sql: 'SELECT COUNT(*) AS total FROM table_name' },
                ];
            } else if (driver === 'mongodb') {
                items = [
                    { label: 'FIND', sql: 'db.collection.find({})' },
                ];
            } else {
                items = [
                    { label: 'SHOW TABLES', sql: 'SHOW TABLES' },
                    { label: 'SELECT', sql: 'SELECT * FROM table_name LIMIT 50' },
                    { label: 'COUNT', sql: 'SELECT COUNT(*) AS total FROM table_name' },
                    { label: 'STATUS', sql: 'SHOW TABLE STATUS' },
                ];
            }

            els.snippets.innerHTML = items.map(function (item) {
                return '<button type="button" class="la-db-snippet-chip" data-snippet="' + escapeHtml(item.sql) + '">' + escapeHtml(item.label) + '</button>';
            }).join('');
        }

        function updateCounts() {
            const schema = state.schemaCache.get(state.connection);
            if (schema) {
                const count = schema.type === 'redis' ? ((schema.keys || []).length) : ((schema.tables || []).length);
                els.schemaCount.textContent = String(count);
                if (schema.version) {
                    els.versionBadge.textContent = schema.version;
                    els.versionBadge.classList.remove('d-none');
                } else {
                    els.versionBadge.classList.add('d-none');
                }
            } else {
                els.schemaCount.textContent = '0';
                els.versionBadge.classList.add('d-none');
            }
            els.savedCount.textContent = String(state.saved.length);
            els.histCount.textContent = String(getHistoryForConnection().length);
        }

        function updateLayoutToggles() {
            els.workspace.classList.toggle('is-editor-collapsed', state.editorCollapsed);
            els.workspace.classList.toggle('is-results-maximized', state.resultsMaximized);
            els.editorChevron.className = (state.editorCollapsed || state.resultsMaximized) ? 'icon-chevron-down' : 'icon-chevron-up';
            els.expandResultsIcon.className = state.resultsMaximized ? 'icon-compress' : 'icon-expand';
            els.expandResultsBtn.title = state.resultsMaximized ? i18n.restore_results : i18n.expand_results;
            els.expandResultsBtn.classList.toggle('btn-soft-primary', state.resultsMaximized);
            els.expandResultsBtn.classList.toggle('btn-outline-secondary', !state.resultsMaximized);
        }

        function insertAtCursor(text) {
            const el = els.editor;
            const start = el.selectionStart || 0;
            const end = el.selectionEnd || 0;
            const val = el.value;
            el.value = val.slice(0, start) + text + val.slice(end);
            el.focus();
            const pos = start + text.length;
            try { el.setSelectionRange(pos, pos); } catch (e) {}
            updateSelectionBadge();
        }

        function getActiveQueryText() {
            const el = els.editor;
            if (el.selectionStart !== el.selectionEnd) {
                const selected = el.value.slice(el.selectionStart, el.selectionEnd).trim();
                if (selected) return selected;
            }
            return el.value.trim();
        }

        function updateSelectionBadge() {
            const hasSel = els.editor.selectionStart !== els.editor.selectionEnd
                && els.editor.value.slice(els.editor.selectionStart, els.editor.selectionEnd).trim() !== '';
            els.selectionBadge.classList.toggle('d-none', !hasSel);
            if (!state.running) {
                els.runLabel.textContent = hasSel ? i18n.run_selection : i18n.run_query;
            }
        }

        function loadSchema(force) {
            if (!state.connection) return;
            if (!force && state.schemaCache.has(state.connection)) {
                updateCounts();
                renderExplorer();
                return;
            }
            if (force) {
                state.tableCache.forEach(function (_, key) {
                    if (key.startsWith(state.connection + '::')) state.tableCache.delete(key);
                });
            }

            state.schemaLoading = true;
            renderExplorer();
            const icon = els.refreshSchema.querySelector('i');
            if (icon) icon.classList.add('fa-spin');

            const url = config.schemaUrl + '?c=' + encodeURIComponent(state.connection);
            fetch(url, {
                method: 'GET',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data && data.status && data.schema) {
                        state.schemaCache.set(state.connection, data.schema);
                        if (force && window.admin && admin.toastr) {
                            admin.toastr.success(i18n.schema_refreshed);
                        }
                    } else if (data && data.message && window.admin && admin.toastr) {
                        admin.toastr.error(data.message);
                    }
                })
                .catch(function () {
                    if (window.admin && admin.toastr) admin.toastr.error(i18n.request_failed);
                })
                .finally(function () {
                    state.schemaLoading = false;
                    if (icon) icon.classList.remove('fa-spin');
                    updateCounts();
                    renderExplorer();
                });
        }

        function loadTableDetail(tableName) {
            const cacheKey = state.connection + '::' + tableName;
            if (state.tableCache.has(cacheKey)) {
                renderExplorer();
                return;
            }
            state.tableCache.set(cacheKey, { loading: true });
            renderExplorer();

            const url = config.tableUrl + '?c=' + encodeURIComponent(state.connection) + '&table=' + encodeURIComponent(tableName);
            fetch(url, {
                method: 'GET',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data && data.status && data.table) {
                        state.tableCache.set(cacheKey, data.table);
                    } else {
                        state.tableCache.set(cacheKey, { error: (data && data.message) || i18n.request_failed });
                    }
                })
                .catch(function () {
                    state.tableCache.set(cacheKey, { error: i18n.request_failed });
                })
                .finally(function () {
                    renderExplorer();
                });
        }

        function renderExplorer() {
            const q = state.searchQuery.trim().toLowerCase();
            const showHistFooter = state.sidebarTab === 'history' && getHistoryForConnection().length > 0;
            els.historyFooter.classList.toggle('d-none', !showHistFooter);
            els.historyFooter.classList.toggle('d-flex', showHistFooter);

            if (state.sidebarTab === 'saved') {
                const items = state.saved.filter(function (s) {
                    return !q || s.name.toLowerCase().includes(q) || s.query.toLowerCase().includes(q);
                });
                if (!items.length) {
                    els.explorerBody.innerHTML = '<div class="p-4 text-center small text-muted">' + escapeHtml(q ? i18n.no_matches : i18n.no_saved) + '</div>';
                    return;
                }
                let html = '';
                items.forEach(function (item) {
                    html += '<div class="la-db-hist-item" data-saved-id="' + escapeHtml(item.id) + '">'
                        + '<div class="d-flex align-items-center justify-content-between gap-2 mb-1">'
                        + '<span class="fw-semibold small text-truncate" style="cursor:pointer;" data-action="saved-load">' + escapeHtml(item.name) + '</span>'
                        + '<div class="d-flex align-items-center gap-1 flex-shrink-0">'
                        + '<button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-action="saved-run" title="' + escapeHtml(i18n.run_query) + '"><i class="icon-play"></i></button>'
                        + '<button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-action="saved-del" title="' + escapeHtml(i18n.delete_saved) + '"><i class="icon-trash"></i></button>'
                        + '</div></div>'
                        + '<div class="la-db-hist-sql text-muted" data-action="saved-load">' + escapeHtml(item.query) + '</div>'
                        + '</div>';
                });
                els.explorerBody.innerHTML = html;
                return;
            }

            if (state.sidebarTab === 'history') {
                const items = getHistoryForConnection().filter(function (h) {
                    return !q || String(h.query || '').toLowerCase().includes(q);
                });
                if (!items.length) {
                    els.explorerBody.innerHTML = '<div class="p-4 text-center small text-muted">' + escapeHtml(q ? i18n.no_matches : i18n.no_history) + '</div>';
                    return;
                }
                let html = '';
                items.forEach(function (entry, idx) {
                    const ok = !!entry.status;
                    html += '<div class="la-db-hist-item" data-hist-idx="' + idx + '">'
                        + '<div class="la-db-hist-sql" data-action="hist-load">' + escapeHtml(entry.query) + '</div>'
                        + '<div class="d-flex align-items-center justify-content-between gap-2 mt-1">'
                        + '<div class="d-flex align-items-center gap-2 small">'
                        + '<span class="la-badge ' + (ok ? 'la-badge--success' : 'la-badge--danger') + ' la-tabular">' + escapeHtml(ok ? (entry.row_count != null ? entry.row_count + 'r' : 'OK') : 'ERR') + '</span>'
                        + '<span class="text-muted la-tabular">' + escapeHtml(entry.executed_at || '') + ' · ' + escapeHtml(entry.duration_ms != null ? entry.duration_ms + 'ms' : '') + '</span>'
                        + '</div>'
                        + '<button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-action="hist-rerun" title="' + escapeHtml(i18n.rerun) + '"><i class="icon-redo"></i></button>'
                        + '</div></div>';
                });
                els.explorerBody.innerHTML = html;
                return;
            }

            // Schema tab
            if (state.schemaLoading) {
                els.explorerBody.innerHTML = '<div class="p-4 text-center small text-muted"><i class="icon-spinner fa-spin me-1"></i>' + escapeHtml(i18n.loading_schema) + '</div>';
                return;
            }

            const schema = state.schemaCache.get(state.connection);
            if (!schema) {
                els.explorerBody.innerHTML = '<div class="p-4 text-center small text-muted">' + escapeHtml(i18n.no_tables) + '</div>';
                return;
            }

            if (schema.type === 'redis') {
                const stats = schema.stats || {};
                let html = '<div class="p-2 border-bottom" style="background:var(--la-surface-subtle);">'
                    + '<div class="d-flex flex-wrap gap-2 small">'
                    + (stats.dbsize != null ? '<span class="la-badge la-badge--neutral la-tabular">' + escapeHtml(i18n.dbsize) + ': ' + escapeHtml(stats.dbsize) + '</span>' : '')
                    + (stats.memory ? '<span class="la-badge la-badge--neutral">' + escapeHtml(i18n.memory) + ': ' + escapeHtml(stats.memory) + '</span>' : '')
                    + '</div></div>';

                const keys = (schema.keys || []).filter(function (k) {
                    return !q || k.name.toLowerCase().includes(q) || (k.type || '').toLowerCase().includes(q);
                });

                if (!keys.length) {
                    html += '<div class="p-4 text-center small text-muted">' + escapeHtml(q ? i18n.no_matches : i18n.no_keys) + '</div>';
                    els.explorerBody.innerHTML = html;
                    return;
                }

                keys.forEach(function (k) {
                    html += '<div class="la-db-table-item">'
                        + '<div class="la-db-table-row" data-redis-key="' + escapeHtml(k.name) + '" data-redis-type="' + escapeHtml(k.type || 'string') + '">'
                        + '<span class="d-flex align-items-center gap-2 min-w-0">'
                        + '<i class="icon-key text-muted small"></i>'
                        + '<span class="la-db-table-name" title="' + escapeHtml(k.name) + '">' + escapeHtml(k.name) + '</span>'
                        + '</span>'
                        + '<span class="la-badge la-badge--info font-monospace" style="padding:1px 5px;font-size:.66rem;">' + escapeHtml(k.type || 'key') + '</span>'
                        + '</div></div>';
                });
                els.explorerBody.innerHTML = html;
                return;
            }

            const tables = (schema.tables || []).filter(function (t) {
                return !q || t.name.toLowerCase().includes(q);
            });

            if (!tables.length) {
                els.explorerBody.innerHTML = '<div class="p-4 text-center small text-muted">' + escapeHtml(q ? i18n.no_matches : i18n.no_tables) + '</div>';
                return;
            }

            let html = '';
            tables.forEach(function (t) {
                const expanded = state.expandedTables.has(t.name);
                const metaParts = [];
                if (t.rows != null) metaParts.push(formatTemplate(i18n.rows_approx, { count: t.rows }));
                if (t.size != null && t.size > 0) metaParts.push(formatBytes(t.size));

                html += '<div class="la-db-table-item">';
                html += '<div class="la-db-table-row' + (expanded ? ' is-expanded' : '') + '" data-table-toggle="' + escapeHtml(t.name) + '">'
                    + '<div class="la-db-table-main">'
                    + '<i class="' + (expanded ? 'icon-chevron-down' : 'icon-chevron-right') + ' small text-muted flex-shrink-0"></i>'
                    + '<i class="icon-table text-muted small flex-shrink-0"></i>'
                    + '<span class="la-db-table-name" title="' + escapeHtml(t.name) + '">' + escapeHtml(t.name) + '</span>'
                    + '</div>'
                    + (metaParts.length ? '<span class="la-db-table-meta la-tabular">' + escapeHtml(metaParts.join(' · ')) + '</span>' : '')
                    + '<button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1 la-db-table-browse-btn" data-table-browse="' + escapeHtml(t.name) + '" title="' + escapeHtml(i18n.browse_table) + '"><i class="icon-play" style="font-size:.66rem;"></i></button>'
                    + '</div>';

                if (expanded) {
                    const detail = state.tableCache.get(state.connection + '::' + t.name);
                    html += '<div class="la-db-table-detail">';
                    if (!detail || detail.loading) {
                        html += '<div class="small text-muted py-1"><i class="icon-spinner fa-spin me-1"></i>' + escapeHtml(i18n.loading_table) + '</div>';
                    } else if (detail.error) {
                        html += '<div class="small text-danger py-1">' + escapeHtml(detail.error) + '</div>';
                    } else {
                        if (detail.row_count != null) {
                            html += '<div class="small text-muted mb-1 la-tabular">' + escapeHtml(formatTemplate(i18n.rows_returned, { count: detail.row_count })) + '</div>';
                        }
                        if (!(detail.columns || []).length) {
                            html += '<div class="small text-muted py-1">' + escapeHtml(i18n.no_matches) + '</div>';
                        }
                        (detail.columns || []).forEach(function (col) {
                            html += '<div class="la-db-col-row" data-insert-col="' + escapeHtml(col.name) + '" title="' + escapeHtml(i18n.insert_identifier) + '">'
                                + '<span class="d-flex align-items-center gap-1 min-w-0">'
                                + (col.primary ? '<i class="icon-key text-warning" style="font-size:.66rem;" title="' + escapeHtml(i18n.primary_key_short) + '"></i>' : '')
                                + '<span class="la-db-col-name">' + escapeHtml(col.name) + '</span>'
                                + '</span>'
                                + '<span class="la-db-col-type">' + escapeHtml(col.type) + (col.nullable ? ' ?' : '') + '</span>'
                                + '</div>';
                        });
                        if ((detail.indexes || []).length) {
                            html += '<div class="small text-muted fw-semibold mt-2 mb-1" style="font-size:.66rem;text-transform:uppercase;">' + escapeHtml(i18n.indexes) + '</div>';
                            detail.indexes.forEach(function (idx) {
                                html += '<div class="small text-muted font-monospace" style="font-size:.68rem;">'
                                    + (idx.primary ? '[PK] ' : (idx.unique ? '[UQ] ' : '[IX] '))
                                    + escapeHtml(idx.name + ' (' + (idx.columns || []).join(', ') + ')')
                                    + '</div>';
                            });
                        }
                        if ((detail.foreign_keys || []).length) {
                            html += '<div class="small text-muted fw-semibold mt-2 mb-1" style="font-size:.66rem;text-transform:uppercase;">' + escapeHtml(i18n.foreign_keys) + '</div>';
                            detail.foreign_keys.forEach(function (fk) {
                                html += '<div class="small text-muted font-monospace" style="font-size:.68rem;">'
                                    + escapeHtml((fk.columns || []).join(', ') + ' → ' + fk.foreign_table + '(' + (fk.foreign_columns || []).join(', ') + ')')
                                    + '</div>';
                            });
                        }
                    }
                    html += '</div>';
                }

                html += '</div>';
            });

            els.explorerBody.innerHTML = html;
        }

        function getFilteredSortedRows() {
            const res = state.lastResult;
            if (!res || !Array.isArray(res.rows)) return [];
            const cols = res.columns || [];
            const q = state.resultFilter.trim().toLowerCase();

            let rows = res.rows.slice();
            if (q) {
                rows = rows.filter(function (row) {
                    return cols.some(function (col) {
                        return cellDisplayText(row[col]).toLowerCase().includes(q);
                    });
                });
            }

            if (state.sortCol && cols.includes(state.sortCol)) {
                const col = state.sortCol;
                const dir = state.sortDir === 'desc' ? -1 : 1;
                rows.sort(function (a, b) {
                    const va = a[col];
                    const vb = b[col];
                    if (va === vb) return 0;
                    if (va === null || va === undefined) return 1;
                    if (vb === null || vb === undefined) return -1;
                    if (typeof va === 'number' && typeof vb === 'number') return (va - vb) * dir;
                    const na = Number(va), nb = Number(vb);
                    if (va !== '' && vb !== '' && !isNaN(na) && !isNaN(nb)) return (na - nb) * dir;
                    return String(va).localeCompare(String(vb)) * dir;
                });
            }

            return rows;
        }

        function renderResults() {
            const res = state.lastResult;
            if (!res) {
                els.statusBadge.className = 'd-none';
                els.truncBadge.className = 'd-none';
                els.durationLabel.textContent = '';
                els.filterInput.classList.add('d-none');
                els.exportCsvBtn.disabled = true;
                els.copyJsonBtn.disabled = true;
                return;
            }

            els.durationLabel.textContent = (res.duration_ms != null ? res.duration_ms + ' ms' : '') + (res.executed_at ? ' · ' + res.executed_at : '');

            if (!res.status) {
                els.statusBadge.className = 'la-badge la-badge--danger';
                els.statusBadge.textContent = res.blocked ? i18n.readonly_blocked : 'Error';
                els.truncBadge.className = 'd-none';
                els.filterInput.classList.add('d-none');
                els.exportCsvBtn.disabled = true;
                els.copyJsonBtn.disabled = true;
                els.resultsBody.innerHTML = '<div class="la-db-error-box">' + escapeHtml(res.message || i18n.request_failed) + '</div>';
                return;
            }

            const hasTable = res.result_type === 'table' && Array.isArray(res.columns) && res.columns.length > 0;
            els.filterInput.classList.toggle('d-none', !(hasTable && state.viewMode === 'table'));
            els.exportCsvBtn.disabled = !hasTable;
            els.copyJsonBtn.disabled = false;

            if (res.result_type === 'affected') {
                els.statusBadge.className = 'la-badge la-badge--success la-tabular';
                els.statusBadge.textContent = formatTemplate(i18n.rows_affected, { count: res.affected_rows ?? 0 });
            } else if (res.result_type === 'statement') {
                els.statusBadge.className = 'la-badge la-badge--success';
                els.statusBadge.textContent = i18n.statement_ok;
            } else if (res.result_type === 'empty') {
                els.statusBadge.className = 'la-badge la-badge--neutral';
                els.statusBadge.textContent = i18n.empty_set;
            } else if (hasTable) {
                els.statusBadge.className = 'la-badge la-badge--success la-tabular';
                els.statusBadge.textContent = formatTemplate(i18n.rows_returned, { count: res.row_count ?? 0 });
            } else {
                els.statusBadge.className = 'la-badge la-badge--success';
                els.statusBadge.textContent = i18n.statement_ok;
            }

            if (res.truncated) {
                els.truncBadge.className = 'la-badge la-badge--warning la-tabular';
                els.truncBadge.textContent = formatTemplate(i18n.rows_truncated, { shown: res.row_count, total: res.total_fetched });
            } else {
                els.truncBadge.className = 'd-none';
            }

            if (state.viewMode === 'json') {
                const payload = res.raw_value !== undefined ? res.raw_value : res.rows;
                const pretty = JSON.stringify(payload, null, 2);
                els.resultsBody.innerHTML = '<pre class="la-db-console is-wrapped">' + escapeHtml(pretty) + '</pre>';
                return;
            }

            if (state.viewMode === 'text' || !hasTable) {
                const text = res.ascii_table || res.message || i18n.empty_set;
                els.resultsBody.innerHTML = '<pre class="la-db-console">' + escapeHtml(text) + '</pre>';
                return;
            }

            const rows = getFilteredSortedRows();
            let html = '<div class="la-db-table-scroll"><table class="table table-hover table-sm align-middle mb-0 la-db-results-table"><thead><tr>'
                + '<th class="la-db-rownum">#</th>';

            res.columns.forEach(function (col) {
                let sortIcon = 'icon-sort';
                if (state.sortCol === col) {
                    sortIcon = state.sortDir === 'desc' ? 'icon-sort-down' : 'icon-sort-up';
                }
                html += '<th data-sort-col="' + escapeHtml(col) + '">' + escapeHtml(col) + ' <i class="' + sortIcon + ' ms-1 opacity-50"></i></th>';
            });
            html += '</tr></thead><tbody>';

            if (!rows.length) {
                html += '<tr><td colspan="' + (res.columns.length + 1) + '" class="text-center text-muted py-4">' + escapeHtml(i18n.no_matches) + '</td></tr>';
            } else {
                rows.forEach(function (row, rIdx) {
                    html += '<tr><td class="la-db-rownum la-tabular">' + (rIdx + 1) + '</td>';
                    res.columns.forEach(function (col) {
                        const raw = row[col];
                        if (raw === null || raw === undefined) {
                            html += '<td><span class="la-db-null-pill">NULL</span></td>';
                        } else if (typeof raw === 'number') {
                            html += '<td class="la-tabular is-inspectable" data-cell-row="' + rIdx + '" data-cell-col="' + escapeHtml(col) + '">' + escapeHtml(raw) + '</td>';
                        } else {
                            const txt = cellDisplayText(raw);
                            html += '<td class="is-inspectable" data-cell-row="' + rIdx + '" data-cell-col="' + escapeHtml(col) + '" title="' + escapeHtml(txt.slice(0, 200)) + '">' + escapeHtml(txt) + '</td>';
                        }
                    });
                    html += '</tr>';
                });
            }

            html += '</tbody></table></div>';
            els.resultsBody.innerHTML = html;
        }

        function exportCsv() {
            const res = state.lastResult;
            if (!res || !Array.isArray(res.columns) || !res.columns.length) return;
            const rows = getFilteredSortedRows();
            const csvCell = function (val) {
                const s = val === null || val === undefined ? '' : cellDisplayText(val);
                if (/[",\r\n]/.test(s)) return '"' + s.replace(/"/g, '""') + '"';
                return s;
            };
            const lines = [res.columns.map(csvCell).join(',')];
            rows.forEach(function (row) {
                lines.push(res.columns.map(function (c) { return csvCell(row[c]); }).join(','));
            });
            const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'query-result-' + new Date().toISOString().slice(0, 19).replace(/[:T]/g, '-') + '.csv';
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        }

        function pushHistory(record) {
            state.history.unshift(record);
            if (state.history.length > MAX_HISTORY) {
                state.history = state.history.slice(0, MAX_HISTORY);
            }
            writeJsonStorage(HIST_KEY, state.history);
            updateCounts();
            if (state.sidebarTab === 'history') renderExplorer();
        }

        function confirmAndRun(queryText, options) {
            const q = String(queryText || '').trim();
            if (!q) {
                if (window.admin && admin.toastr) admin.toastr.warning(i18n.query_required);
                els.editor.focus();
                return;
            }

            const readonlyActive = !!config.readonlyEnforced || els.readonly.checked;
            if (!readonlyActive && !(options && options.explain) && isDestructiveClient(q, isRedis())) {
                if (window.Swal && typeof Swal.fire === 'function') {
                    Swal.fire({
                        title: i18n.confirm_destructive_title,
                        text: i18n.confirm_destructive_text,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: i18n.confirm_run,
                        cancelButtonText: i18n.cancel,
                        confirmButtonColor: '#dc2626',
                    }).then(function (r) {
                        if (r.isConfirmed) performQuery(q, options);
                    });
                    return;
                }
                if (!window.confirm(i18n.confirm_destructive_title + '\n\n' + i18n.confirm_destructive_text)) {
                    return;
                }
            }

            performQuery(q, options);
        }

        function performQuery(queryText, options) {
            if (state.running) return;
            state.running = true;
            els.runBtn.disabled = true;
            els.explainBtn.disabled = true;
            els.runIcon.className = 'icon-spinner fa-spin me-1';
            els.runLabel.textContent = i18n.running;

            const token = (window.LA && LA.token) ? LA.token : (document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');
            const body = {
                format: 'json',
                c: state.connection,
                q: queryText,
                limit: Number(els.limitSelect.value || 100),
                readonly: !!config.readonlyEnforced || els.readonly.checked,
                explain: !!(options && options.explain),
            };

            fetch(config.runUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify(body),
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
                    state.lastResult = data;
                    state.resultFilter = '';
                    els.filterInput.value = '';
                    state.sortCol = null;
                    state.sortDir = 'asc';
                    if (data.status && data.result_type === 'table') {
                        state.viewMode = 'table';
                    } else if (data.status && data.result_type === 'json') {
                        state.viewMode = 'json';
                    }
                    els.viewTabs.querySelectorAll('[data-view]').forEach(function (b) {
                        b.classList.toggle('is-active', b.dataset.view === state.viewMode);
                    });
                    renderResults();
                    pushHistory({
                        connection: state.connection,
                        query: data.query || queryText,
                        status: !!data.status,
                        row_count: data.result_type === 'table' ? data.row_count : (data.result_type === 'affected' ? data.affected_rows : null),
                        duration_ms: data.duration_ms,
                        executed_at: data.executed_at,
                    });
                })
                .catch(function () {
                    state.lastResult = {
                        status: false,
                        message: i18n.request_failed,
                        duration_ms: 0,
                        executed_at: new Date().toTimeString().slice(0, 8),
                    };
                    renderResults();
                })
                .finally(function () {
                    state.running = false;
                    els.runBtn.disabled = false;
                    els.explainBtn.disabled = false;
                    els.runIcon.className = 'icon-play me-1';
                    updateSelectionBadge();
                });
        }

        // Event bindings
        els.connSelect.addEventListener('change', function () {
            state.connection = els.connSelect.value;
            state.expandedTables.clear();
            updateConnectionUI();
            loadSchema(false);
        });

        els.refreshSchema.addEventListener('click', function () {
            loadSchema(true);
        });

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
            els.sidebarTabs.querySelectorAll('[data-tab]').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            renderExplorer();
        });

        els.clearHistoryBtn.addEventListener('click', function () {
            state.history = state.history.filter(function (h) { return h.connection !== state.connection; });
            writeJsonStorage(HIST_KEY, state.history);
            updateCounts();
            renderExplorer();
        });

        els.explorerBody.addEventListener('click', function (e) {
            const browseBtn = e.target.closest('[data-table-browse]');
            if (browseBtn) {
                e.stopPropagation();
                const tbl = browseBtn.dataset.tableBrowse;
                const driver = getCurrentMeta().driver;
                const quoted = quoteIdent(tbl, driver);
                const sql = driver === 'sqlsrv' ? 'SELECT TOP 50 * FROM ' + quoted : 'SELECT * FROM ' + quoted + ' LIMIT 50';
                els.editor.value = sql;
                updateSelectionBadge();
                confirmAndRun(sql, {});
                return;
            }

            const colRow = e.target.closest('[data-insert-col]');
            if (colRow) {
                e.stopPropagation();
                const col = colRow.dataset.insertCol;
                insertAtCursor(quoteIdent(col, getCurrentMeta().driver));
                return;
            }

            const tblRow = e.target.closest('[data-table-toggle]');
            if (tblRow) {
                const tbl = tblRow.dataset.tableToggle;
                if (state.expandedTables.has(tbl)) {
                    state.expandedTables.delete(tbl);
                    renderExplorer();
                } else {
                    state.expandedTables.add(tbl);
                    loadTableDetail(tbl);
                }
                return;
            }

            const redisRow = e.target.closest('[data-redis-key]');
            if (redisRow) {
                const key = redisRow.dataset.redisKey;
                const type = String(redisRow.dataset.redisType || 'string').toLowerCase();
                const qk = quoteRedisKey(key);
                let cmd = 'GET ' + qk;
                if (type === 'hash') cmd = 'HGETALL ' + qk;
                else if (type === 'list') cmd = 'LRANGE ' + qk + ' 0 99';
                else if (type === 'set') cmd = 'SMEMBERS ' + qk;
                else if (type === 'zset') cmd = 'ZRANGE ' + qk + ' 0 99 WITHSCORES';
                els.editor.value = cmd;
                updateSelectionBadge();
                confirmAndRun(cmd, {});
                return;
            }

            const savedItem = e.target.closest('[data-saved-id]');
            if (savedItem) {
                const id = savedItem.dataset.savedId;
                const item = state.saved.find(function (s) { return s.id === id; });
                if (!item) return;
                if (e.target.closest('[data-action="saved-del"]')) {
                    state.saved = state.saved.filter(function (s) { return s.id !== id; });
                    writeJsonStorage(SAVED_KEY, state.saved);
                    updateCounts();
                    renderExplorer();
                    return;
                }
                els.editor.value = item.query;
                updateSelectionBadge();
                if (e.target.closest('[data-action="saved-run"]')) {
                    confirmAndRun(item.query, {});
                } else {
                    els.editor.focus();
                }
                return;
            }

            const histItem = e.target.closest('[data-hist-idx]');
            if (histItem) {
                const q = state.searchQuery.trim().toLowerCase();
                const filtered = getHistoryForConnection().filter(function (h) {
                    return !q || String(h.query || '').toLowerCase().includes(q);
                });
                const entry = filtered[Number(histItem.dataset.histIdx)];
                if (!entry) return;
                els.editor.value = entry.query;
                updateSelectionBadge();
                if (e.target.closest('[data-action="hist-rerun"]')) {
                    confirmAndRun(entry.query, {});
                } else {
                    els.editor.focus();
                }
            }
        });

        els.snippets.addEventListener('click', function (e) {
            const chip = e.target.closest('[data-snippet]');
            if (!chip) return;
            els.editor.value = chip.dataset.snippet;
            els.editor.focus();
            updateSelectionBadge();
        });

        els.saveBtn.addEventListener('click', function () {
            const q = els.editor.value.trim();
            if (!q) {
                if (window.admin && admin.toastr) admin.toastr.warning(i18n.query_required);
                return;
            }
            const defaultName = q.slice(0, 36).replace(/\s+/g, ' ');
            const name = window.prompt(i18n.save_query_prompt, defaultName);
            if (!name) return;
            state.saved.unshift({
                id: String(Date.now()),
                name: name.trim(),
                query: q,
                connection: state.connection,
            });
            writeJsonStorage(SAVED_KEY, state.saved);
            updateCounts();
            if (state.sidebarTab === 'saved') renderExplorer();
            if (window.admin && admin.toastr) admin.toastr.success(i18n.saved_toast);
        });

        els.clearEditorBtn.addEventListener('click', function () {
            els.editor.value = '';
            updateSelectionBadge();
            els.editor.focus();
        });

        els.toggleEditorBtn.addEventListener('click', function () {
            if (state.resultsMaximized) {
                state.resultsMaximized = false;
                state.editorCollapsed = false;
            } else {
                state.editorCollapsed = !state.editorCollapsed;
            }
            updateLayoutToggles();
        });

        els.expandResultsBtn.addEventListener('click', function () {
            state.resultsMaximized = !state.resultsMaximized;
            updateLayoutToggles();
        });

        els.editor.addEventListener('keydown', function (e) {
            if (e.key === 'Tab') {
                e.preventDefault();
                insertAtCursor('  ');
                return;
            }
            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                e.preventDefault();
                confirmAndRun(getActiveQueryText(), {});
            }
        });

        ['mouseup', 'keyup', 'select'].forEach(function (ev) {
            els.editor.addEventListener(ev, updateSelectionBadge);
        });

        els.explainBtn.addEventListener('click', function () {
            confirmAndRun(getActiveQueryText(), { explain: true });
        });

        els.copyQueryBtn.addEventListener('click', function () {
            const q = els.editor.value.trim();
            if (!q) return;
            copyText(q, els.copyQueryBtn, '');
        });

        els.runBtn.addEventListener('click', function () {
            confirmAndRun(getActiveQueryText(), {});
        });

        els.filterInput.addEventListener('input', function () {
            state.resultFilter = els.filterInput.value;
            renderResults();
        });

        els.viewTabs.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-view]');
            if (!btn) return;
            state.viewMode = btn.dataset.view;
            els.viewTabs.querySelectorAll('[data-view]').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            renderResults();
        });

        els.exportCsvBtn.addEventListener('click', exportCsv);

        els.copyJsonBtn.addEventListener('click', function () {
            if (!state.lastResult) return;
            const payload = state.lastResult.raw_value !== undefined ? state.lastResult.raw_value : state.lastResult.rows;
            copyText(JSON.stringify(payload, null, 2), els.copyJsonBtn, i18n.copied);
        });

        els.resultsBody.addEventListener('click', function (e) {
            const sortTh = e.target.closest('[data-sort-col]');
            if (sortTh) {
                const col = sortTh.dataset.sortCol;
                if (state.sortCol === col) {
                    state.sortDir = state.sortDir === 'asc' ? 'desc' : 'asc';
                } else {
                    state.sortCol = col;
                    state.sortDir = 'asc';
                }
                renderResults();
                return;
            }

            const cell = e.target.closest('[data-cell-row]');
            if (cell && state.lastResult) {
                const rows = getFilteredSortedRows();
                const row = rows[Number(cell.dataset.cellRow)];
                const col = cell.dataset.cellCol;
                if (!row) return;
                const pretty = prettyCellValue(row[col]);
                state.lastCellText = pretty;
                els.cellCol.textContent = col;
                els.cellValue.textContent = pretty;
                if (window.bootstrap && bootstrap.Modal && els.cellModalEl) {
                    bootstrap.Modal.getOrCreateInstance(els.cellModalEl).show();
                }
            }
        });

        els.cellCopy.addEventListener('click', function () {
            if (!state.lastCellText) return;
            copyText(state.lastCellText, els.cellCopy, i18n.copied);
        });

        // Initial setup
        updateConnectionUI();
        updateLayoutToggles();
        updateSelectionBadge();
        loadSchema(false);
        window.__laUpdateDbHeight();
        if (window.requestAnimationFrame) {
            window.requestAnimationFrame(window.__laUpdateDbHeight);
        }
    };

    if (!window.__laDbTerminalListenersBound) {
        window.__laDbTerminalListenersBound = true;

        window.addEventListener('resize', function () {
            if (typeof window.__laUpdateDbHeight === 'function') {
                window.__laUpdateDbHeight();
            }
        });

        document.addEventListener('keydown', function (e) {
            const root = document.getElementById('la-database-terminal');
            if (!root) return;

            const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
            const isEditable = tag === 'input' || tag === 'textarea' || tag === 'select' || (e.target && e.target.isContentEditable);

            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                document.getElementById('la-db-search')?.focus();
                return;
            }

            if (e.key === '/' && !isEditable && !e.ctrlKey && !e.metaKey && !e.altKey) {
                e.preventDefault();
                document.getElementById('la-db-search')?.focus();
            }
        });

        ['pjax:end', 'pjax:complete'].forEach(function (evName) {
            document.addEventListener(evName, function () {
                if (typeof window.__laInitDbTerminal === 'function') {
                    window.__laInitDbTerminal();
                }
                if (typeof window.__laUpdateDbHeight === 'function') {
                    window.__laUpdateDbHeight();
                }
            });
        });
    }

    window.__laInitDbTerminal();
})();
</script>
