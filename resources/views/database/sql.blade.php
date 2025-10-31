@extends('layouts.app')

@section('page-title', 'SQL Query')

@section('content')
<div class="page-header">
    <h1><i class="bi bi-terminal"></i> SQL Query</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header" style="background-color: var(--table-header);">
                <h5 class="mb-0"><i class="bi bi-code-slash"></i> Query Editor</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('database.executeSql') }}" method="POST" id="sqlForm">
                    @csrf
                    <div class="mb-3">
                        <textarea name="query" id="query" class="form-control" rows="10"
                                  placeholder="Enter your SQL query here...
Example:
SELECT * FROM users;
INSERT INTO users (name, email) VALUES ('John', 'john@example.com');
UPDATE users SET name = 'Jane' WHERE id = 1;
DELETE FROM users WHERE id = 1;"
                                  style="font-family: 'Roboto Mono', 'Courier New', monospace; font-size: 14px;">{{ $query ?? '' }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-play-fill"></i> Execute Query
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="clearQuery()">
                            <i class="bi bi-x-circle"></i> Clear
                        </button>
                        <button type="button" class="btn btn-outline-info" onclick="formatQuery()">
                            <i class="bi bi-magic"></i> Format
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if(isset($result))
            <div class="card mt-4">
                <div class="card-header d-flex justify-content-between align-items-center" style="background-color: var(--table-header);">
                    <h5 class="mb-0">
                        @if(isset($result['error']))
                            <i class="bi bi-exclamation-triangle text-danger"></i> Query Error
                        @else
                            <i class="bi bi-check-circle text-success"></i> Query Results
                        @endif
                    </h5>
                    @if(isset($result['data']) && count($result['data']) > 0)
                        <small class="text-muted">{{ count($result['data']) }} rows returned</small>
                    @endif
                </div>
                <div class="card-body">
                    @if(isset($result['error']))
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <strong>SQL Error:</strong> {{ $result['error'] }}
                        </div>
                    @elseif(isset($result['data']))
                        @if(count($result['data']) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead style="background-color: var(--table-header);">
                                        <tr>
                                            @foreach(array_keys($result['data'][0]) as $key)
                                                <th>{{ $key }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($result['data'] as $row)
                                            <tr>
                                                @foreach($row as $value)
                                                    <td>
                                                        @if(strlen($value) > 100)
                                                            <span title="{{ $value }}">{{ substr($value, 0, 100) }}...</span>
                                                        @else
                                                            {{ $value }}
                                                        @endif
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle-fill"></i>
                                Query executed successfully. No data returned.
                            </div>
                        @endif
                    @else
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle-fill"></i>
                            Query executed successfully.
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center" style="background-color: var(--table-header);">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Query History</h5>
                <button class="btn btn-sm btn-outline-danger" onclick="clearHistory()" title="Clear history">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
            <div class="card-body p-0">
                @php
                    $history = Session::get('query_history', []);
                @endphp
                @if(count($history) > 0)
                    <div class="list-group list-group-flush" style="max-height: 400px; overflow-y: auto;">
                        @foreach($history as $index => $item)
                            <div class="list-group-item list-group-item-action p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <small class="text-muted">{{ $item['timestamp'] }}</small>
                                    @if($item['success'])
                                        <span class="badge bg-success">Success</span>
                                    @else
                                        <span class="badge bg-danger">Error</span>
                                    @endif
                                </div>
                                <div class="query-text mb-2" style="font-family: 'Roboto Mono', monospace; font-size: 12px; background-color: #f8f9fa; padding: 8px; border-radius: 4px; cursor: pointer;" onclick="loadQuery(this.textContent)">
                                    {{ Str::limit($item['query'], 100) }}
                                </div>
                                <div class="btn-group btn-group-sm w-100">
                                    <button class="btn btn-outline-primary btn-sm" onclick="loadQuery('{{ addslashes($item['query']) }}')" title="Load query">
                                        <i class="bi bi-arrow-up-circle"></i>
                                    </button>
                                    <button class="btn btn-outline-secondary btn-sm" onclick="copyToClipboard('{{ addslashes($item['query']) }}')" title="Copy to clipboard">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-3 text-center text-muted">
                        <i class="bi bi-clock-history" style="font-size: 2rem;"></i>
                        <p class="mb-0 mt-2">No query history yet</p>
                        <small>Executed queries will appear here</small>
                    </div>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header" style="background-color: var(--table-header);">
                <h5 class="mb-0"><i class="bi bi-lightbulb"></i> Quick Queries</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary btn-sm text-start" onclick="loadQuery('SELECT * FROM sqlite_master WHERE type=\'table\';')">
                        <i class="bi bi-table"></i> Show Tables
                    </button>
                    <button class="btn btn-outline-primary btn-sm text-start" onclick="loadQuery('SELECT name FROM sqlite_master WHERE type=\'table\';')">
                        <i class="bi bi-list"></i> List Table Names
                    </button>
                    <button class="btn btn-outline-primary btn-sm text-start" onclick="loadQuery('SELECT sql FROM sqlite_master WHERE type=\'table\' AND name=\'table_name\';')">
                        <i class="bi bi-code"></i> Show Create Table
                    </button>
                    <button class="btn btn-outline-primary btn-sm text-start" onclick="loadQuery('PRAGMA table_info(table_name);')">
                        <i class="bi bi-info-circle"></i> Table Structure
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function clearQuery() {
    document.getElementById('query').value = '';
}

function formatQuery() {
    const textarea = document.getElementById('query');
    let query = textarea.value;

    // Basic SQL formatting
    query = query.replace(/\s+/g, ' '); // Replace multiple spaces with single space
    query = query.replace(/\s*;\s*/g, ';\n'); // Add newlines after semicolons
    query = query.replace(/\b(SELECT|FROM|WHERE|JOIN|LEFT|RIGHT|INNER|OUTER|ON|GROUP|ORDER|BY|HAVING|INSERT|UPDATE|DELETE|CREATE|ALTER|DROP|TABLE|INDEX|VIEW)\b/gi, '\n$1'); // Add newlines before keywords
    query = query.replace(/^\n+/, ''); // Remove leading newlines

    textarea.value = query.trim();
}

function loadQuery(query) {
    document.getElementById('query').value = query;
    document.getElementById('query').scrollIntoView({ behavior: 'smooth' });
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show temporary success message
        const btn = event.target.closest('button');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check"></i>';
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-success');

        setTimeout(() => {
            btn.innerHTML = originalHtml;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-secondary');
        }, 1000);
    });
}

function clearHistory() {
    if (confirm('Are you sure you want to clear the query history?')) {
        fetch('{{ route('database.clearHistory') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(() => {
            location.reload();
        });
    }
}

// Auto-resize textarea
document.getElementById('query').addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = this.scrollHeight + 'px';
});
</script>
@endsection