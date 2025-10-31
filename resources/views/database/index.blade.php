@extends('layouts.app')

@section('content')
@if(!Session::has('current_db'))
    <div class="row justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header" style="background-color: var(--table-header); color: var(--text-primary);">
                    <h4 class="mb-0"><i class="bi bi-database-add"></i> Connect to SQLite Database</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('database.connect') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="db_path" class="form-label fw-bold">Database File Path</label>
                            <input type="text" name="db_path" id="db_path" class="form-control form-control-lg"
                                   placeholder="e.g., /path/to/database.db or C:\path\to\database.db" required
                                   style="font-family: 'Roboto', monospace;">
                            <div class="form-text">
                                <i class="bi bi-info-circle"></i> Enter the full path to your SQLite database file (.db, .sqlite, .sqlite3)
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-link-45deg"></i> Connect to Database
                            </button>
                        </div>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <h6 class="text-muted mb-2">Quick Examples</h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <button class="btn btn-outline-secondary btn-sm w-100 text-start" onclick="setPath('test.db')">
                                    <i class="bi bi-file-earmark"></i> test.db
                                </button>
                            </div>
                            <div class="col-6">
                                <button class="btn btn-outline-secondary btn-sm w-100 text-start" onclick="setPath('database.sqlite')">
                                    <i class="bi bi-file-earmark"></i> database.sqlite
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <small class="text-muted">
                    <i class="bi bi-lightbulb"></i> Tip: You can also drag and drop database files into the input field
                </small>
            </div>
        </div>
    </div>

    <script>
        function setPath(path) {
            document.getElementById('db_path').value = path;
        }

        // Drag and drop functionality
        const input = document.getElementById('db_path');
        const card = input.closest('.card');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            card.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            card.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            card.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            card.style.borderColor = 'var(--btn-primary)';
            card.style.backgroundColor = 'var(--table-hover)';
        }

        function unhighlight(e) {
            card.style.borderColor = '';
            card.style.backgroundColor = '';
        }

        card.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;

            if (files.length > 0) {
                const file = files[0];
                if (file.name.endsWith('.db') || file.name.endsWith('.sqlite') || file.name.endsWith('.sqlite3')) {
                    input.value = file.path || file.name;
                } else {
                    alert('Please select a valid SQLite database file (.db, .sqlite, .sqlite3)');
                }
            }
        }
    </script>
@else
    <div class="page-header">
        <h1><i class="bi bi-house-door"></i> Database Dashboard</h1>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header" style="background-color: var(--table-header);">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Database Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <strong>Database:</strong> {{ Session::get('current_db') }}
                        </div>
                        <div class="col-sm-6">
                            <strong>Tables:</strong> {{ count($tables ?? []) }}
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-sm-6">
                            <strong>Path:</strong> {{ Session::get('db_path') }}
                        </div>
                        <div class="col-sm-6">
                            <strong>Type:</strong> SQLite
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header" style="background-color: var(--table-header);">
                    <h5 class="mb-0"><i class="bi bi-gear"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('database.sql') }}" class="btn btn-primary">
                            <i class="bi bi-terminal"></i> Run SQL Query
                        </a>
                        @if(count($tables ?? []) > 0)
                            <a href="{{ route('database.table', $tables[0]) }}" class="btn btn-outline-primary">
                                <i class="bi bi-table"></i> Browse Tables
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(count($tables ?? []) > 0)
        <div class="card mt-4">
            <div class="card-header" style="background-color: var(--table-header);">
                <h5 class="mb-0"><i class="bi bi-table"></i> Tables ({{ count($tables) }})</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($tables as $table)
                        <a href="{{ route('database.table', $table) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <i class="bi bi-table me-2"></i>
                                <strong>{{ $table }}</strong>
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-arrow-right-circle"></i>
                            </small>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endif
@endsection