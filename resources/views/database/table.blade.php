@extends('layouts.app')

@section('page-title', $table)

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <h1><i class="bi bi-table"></i> {{ $table }}</h1>
        <div class="btn-group">
            <a href="{{ route('database.exportCSV', $table) }}" class="btn btn-outline-primary btn-sm" title="Export as CSV">
                <i class="bi bi-download"></i> CSV
            </a>
            <a href="{{ route('database.exportSQL', $table) }}" class="btn btn-outline-secondary btn-sm" title="Export as SQL">
                <i class="bi bi-file-earmark-code"></i> SQL
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header" style="background-color: var(--table-header); padding: 0;">
        <ul class="nav nav-tabs card-header-tabs" style="border-bottom: none;">
            <li class="nav-item">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#browse">
                    <i class="bi bi-eye"></i> Browse
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#structure">
                    <i class="bi bi-diagram-3"></i> Structure
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#insert">
                    <i class="bi bi-plus-circle"></i> Insert
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#import">
                    <i class="bi bi-upload"></i> Import
                </button>
            </li>
        </ul>
    </div>

    <div class="card-body">
        <div class="tab-content">
            <div class="tab-pane fade show active" id="browse">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i>
                            Showing {{ ($page - 1) * 50 + 1 }}-{{ min($page * 50, $count) }} of {{ $count }} rows
                        </small>
                        <select class="form-select form-select-sm" style="width: auto;" onchange="changeLimit(this.value)">
                            <option value="25" {{ $limit == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $limit == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $limit == 100 ? 'selected' : '' }}>100</option>
                            <option value="200" {{ $limit == 200 ? 'selected' : '' }}>200</option>
                        </select>
                        <small class="text-muted">per page</small>
                    </div>
                    <div class="btn-group">
                        @if($page > 1)
                            <a href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-chevron-left"></i> Previous
                            </a>
                        @endif
                        @if($page < $totalPages)
                            <a href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}" class="btn btn-outline-secondary btn-sm">
                                Next <i class="bi bi-chevron-right"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead style="background-color: var(--table-header);">
                            <tr>
                                @foreach($schema as $col)
                                    <th>{{ $col['name'] }}</th>
                                @endforeach
                                <th style="width: 120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $index => $row)
                                <tr>
                                    @foreach($schema as $col)
                                        <td>
                                            @php
                                                $value = $row[$col['name']] ?? '';
                                                $displayValue = strlen($value) > 50 ? substr($value, 0, 50) . '...' : $value;
                                            @endphp
                                            @if(strlen($value) > 50)
                                                <span title="{{ $value }}">{{ $displayValue }}</span>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </td>
                                    @endforeach
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-warning btn-sm" onclick="editRow({{ $index }}, {{ json_encode($row) }})" title="Edit row">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm" onclick="deleteRow({{ $index }}, {{ json_encode($row) }})" title="Delete row">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($totalPages > 1)
                    <div class="d-flex justify-content-center mt-3">
                        <nav>
                            <ul class="pagination pagination-sm">
                                @if($page > 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => 1]) }}">
                                            <i class="bi bi-chevron-double-left"></i>
                                        </a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}">
                                            <i class="bi bi-chevron-left"></i>
                                        </a>
                                    </li>
                                @endif

                                @php
                                    $start = max(1, $page - 2);
                                    $end = min($totalPages, $page + 2);
                                @endphp

                                @for($i = $start; $i <= $end; $i++)
                                    <li class="page-item {{ $i == $page ? 'active' : '' }}">
                                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">{{ $i }}</a>
                                    </li>
                                @endfor

                                @if($page < $totalPages)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page' => $totalPages]) }}">
                                            <i class="bi bi-chevron-double-right"></i>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                @endif
            </div>

            <div class="tab-pane fade" id="structure">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead style="background-color: var(--table-header);">
                            <tr>
                                <th><i class="bi bi-tag"></i> Field</th>
                                <th><i class="bi bi-code-slash"></i> Type</th>
                                <th><i class="bi bi-check-circle"></i> Null</th>
                                <th><i class="bi bi-gear"></i> Default</th>
                                <th><i class="bi bi-key"></i> Key</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($schema as $col)
                                <tr>
                                    <td><strong>{{ $col['name'] }}</strong></td>
                                    <td><code>{{ $col['type'] }}</code></td>
                                    <td>
                                        @if($col['notnull'])
                                            <span class="badge bg-danger">NOT NULL</span>
                                        @else
                                            <span class="badge bg-success">NULL</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($col['dflt_value'])
                                            <code>{{ $col['dflt_value'] }}</code>
                                        @else
                                            <em class="text-muted">None</em>
                                        @endif
                                    </td>
                                    <td>
                                        @if($col['pk'])
                                            <span class="badge bg-primary">PRIMARY</span>
                                        @else
                                            <em class="text-muted">-</em>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="insert">
                <form action="{{ route('database.createRow', $table) }}" method="POST">
                    @csrf
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Fill in the fields below to insert a new row into the table.
                    </div>
                    <div class="row g-3">
                        @foreach($schema as $col)
                            <div class="col-md-6">
                                <label for="insert_{{ $col['name'] }}" class="form-label">
                                    <strong>{{ $col['name'] }}</strong>
                                    @if($col['pk'])
                                        <span class="badge bg-primary ms-1">PRIMARY</span>
                                    @endif
                                    <br>
                                    <small class="text-muted">{{ $col['type'] }} {{ $col['notnull'] ? '(NOT NULL)' : '(NULL)' }}</small>
                                </label>
                                <input type="text" name="{{ $col['name'] }}" id="insert_{{ $col['name'] }}"
                                       class="form-control" {{ $col['notnull'] ? 'required' : '' }}
                                       placeholder="Enter {{ $col['type'] }} value">
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Insert Row
                        </button>
                        <a href="{{ route('database.table', $table) }}" class="btn btn-outline-secondary ms-2">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>

            <div class="tab-pane fade" id="import">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                    <strong>Warning:</strong> Importing data will add rows to the existing table. Make sure your CSV file matches the table structure.
                </div>

                <form action="{{ route('database.importCSV', $table) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="csv" class="form-label">
                            <strong><i class="bi bi-file-earmark-spreadsheet"></i> CSV File</strong>
                        </label>
                        <input type="file" name="csv" id="csv" class="form-control" accept=".csv,.txt" required>
                        <div class="form-text">
                            Select a CSV file to import. The first row should contain column headers that match the table structure.
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="skip_header" name="skip_header" checked>
                            <label class="form-check-label" for="skip_header">
                                First row contains column headers
                            </label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload"></i> Import Data
                        </button>
                        <a href="{{ route('database.table', $table) }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Row</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editForm" method="POST">
                <div class="modal-body">
                    <div class="row g-3" id="editFields">
                        <!-- Fields will be populated by JS -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this row?</p>
                <div id="deleteData"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentRowData = null;
let currentRowIndex = null;

<script>
function changeLimit(limit) {
    const url = new URL(window.location);
    url.searchParams.set('limit', limit);
    url.searchParams.set('page', '1'); // Reset to first page when changing limit
    window.location.href = url.toString();
}

let currentRowData = null;
let currentRowIndex = null;

function editRow(index, rowData) {
    currentRowIndex = index;
    currentRowData = rowData;

    const fieldsContainer = document.getElementById('editFields');
    fieldsContainer.innerHTML = '';

    @foreach($schema as $col)
        const colName = '{{ $col['name'] }}';
        const colType = '{{ $col['type'] }}';
        const colNotNull = {{ $col['notnull'] ? 'true' : 'false' }};
        const value = rowData[colName] || '';

        const fieldDiv = document.createElement('div');
        fieldDiv.className = 'col-md-6';
        fieldDiv.innerHTML = `
            <label class="form-label">
                <strong>${colName}</strong>
                @if($col['pk'])
                    <span class="badge bg-primary ms-1">PRIMARY</span>
                @endif
                <br>
                <small class="text-muted">${colType} ${colNotNull ? '(NOT NULL)' : '(NULL)'}</small>
            </label>
            <input type="text" name="${colName}" class="form-control" value="${value.replace(/"/g, '&quot;').replace(/'/g, '&#39;')}" ${colNotNull ? 'required' : ''}>
        `;
        fieldsContainer.appendChild(fieldDiv);
    @endforeach

    // Create where condition based on primary key or all columns
    @php
        $primaryKeys = array_filter($schema, function($col) { return $col['pk']; });
        $whereColumns = !empty($primaryKeys) ? $primaryKeys : [$schema[0]];
    @endphp
    const whereConditions = [];
    @foreach($whereColumns as $col)
        const colName = '{{ $col['name'] }}';
        const colValue = rowData[colName];
        whereConditions.push(`${colName} = '${colValue.replace(/'/g, "''")}'`);
    @endforeach
    const whereClause = whereConditions.join(' AND ');

    const form = document.getElementById('editForm');
    form.action = `{{ route('database.updateRow', $table) }}`;

    // Add CSRF token and where clause as hidden inputs
    const tokenInput = document.createElement('input');
    tokenInput.type = 'hidden';
    tokenInput.name = '_token';
    tokenInput.value = '{{ csrf_token() }}';
    form.appendChild(tokenInput);

    const whereInput = document.createElement('input');
    whereInput.type = 'hidden';
    whereInput.name = 'where';
    whereInput.value = whereClause;
    form.appendChild(whereInput);

    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function deleteRow(index, rowData) {
    currentRowIndex = index;
    currentRowData = rowData;

    const dataContainer = document.getElementById('deleteData');
    dataContainer.innerHTML = '<pre class="bg-light p-2 rounded">' + JSON.stringify(rowData, null, 2) + '</pre>';

    // Create where condition based on primary key or all columns
    @php
        $primaryKeys = array_filter($schema, function($col) { return $col['pk']; });
        $whereColumns = !empty($primaryKeys) ? $primaryKeys : [$schema[0]];
    @endphp
    const whereConditions = [];
    @foreach($whereColumns as $col)
        const colName = '{{ $col['name'] }}';
        const colValue = rowData[colName];
        whereConditions.push(`${colName} = '${colValue.replace(/'/g, "''")}'`);
    @endforeach
    const whereClause = whereConditions.join(' AND ');

    document.getElementById('confirmDelete').onclick = function() {
        fetch(`{{ route('database.deleteRow', $table) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: new URLSearchParams({
                'where': whereClause
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.error);
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
        });
    };

    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection