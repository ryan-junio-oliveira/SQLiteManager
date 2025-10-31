<?php

namespace App\Http\Controllers;

use App\Services\SQLiteService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

class DatabaseController extends Controller
{
    private SQLiteService $sqlite;

    public function __construct()
    {
        $this->sqlite = new SQLiteService();
    }

    public function index()
    {
        $currentDb = Session::get('current_db');
        $tables = [];
        if ($currentDb) {
            $path = Session::get('db_path');
            if ($path && $this->sqlite->connect($path)) {
                $tables = $this->sqlite->getTables();
            } else {
                // Invalid session, disconnect
                Session::forget(['current_db', 'db_path']);
                $currentDb = null;
            }
        }
        return view('database.index', compact('currentDb', 'tables'));
    }

    public function connect(Request $request)
    {
        $request->validate([
            'db_path' => 'required|string',
        ]);

        $path = $request->db_path;
        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'Database file does not exist.');
        }

        if ($this->sqlite->connect($path)) {
            Session::put('current_db', basename($path));
            Session::put('db_path', $path);
            return redirect()->route('database.index');
        }
        return redirect()->back()->with('error', 'Failed to connect to database.');
    }

    public function disconnect()
    {
        Session::forget(['current_db', 'db_path']);
        $this->sqlite->disconnect();
        return redirect()->route('database.index');
    }

    public function tables()
    {
        $currentDb = Session::get('current_db');
        if (!$currentDb) return redirect()->route('database.index');

        $path = Storage::path('databases/' . $currentDb);
        $this->sqlite->connect($path);
        $tables = $this->sqlite->getTables();

        return view('database.tables', compact('tables', 'currentDb'));
    }

    public function table(Request $request, $table)
    {
        $currentDb = Session::get('current_db');
        $path = Session::get('db_path');
        if (!$currentDb || !$path || !$this->sqlite->connect($path)) {
            return redirect()->route('database.index');
        }

        $page = $request->get('page', 1);
        $limit = $request->get('limit', 50);
        $offset = ($page - 1) * $limit;

        $schema = $this->sqlite->getTableSchema($table);
        $data = $this->sqlite->getTableData($table, $limit, $offset);
        $count = $this->sqlite->getRowCount($table);
        $totalPages = ceil($count / $limit);

        return view('database.table', compact('table', 'schema', 'data', 'count', 'currentDb', 'page', 'limit', 'totalPages'));
    }

    public function sql()
    {
        $currentDb = Session::get('current_db');
        if (!$currentDb) return redirect()->route('database.index');

        return view('database.sql', compact('currentDb'));
    }

    public function executeSql(Request $request)
    {
        $request->validate([
            'query' => 'required|string',
        ]);

        $currentDb = Session::get('current_db');
        $path = Session::get('db_path');
        if (!$currentDb || !$path || !$this->sqlite->connect($path)) {
            return redirect()->route('database.index');
        }

        $result = $this->sqlite->executeQuery($request->input('query'));

        // Save query to history
        $history = Session::get('query_history', []);
        array_unshift($history, [
            'query' => $request->input('query'),
            'timestamp' => now()->toDateTimeString(),
            'success' => !isset($result['error'])
        ]);
        $history = array_slice($history, 0, 20); // Keep last 20
        Session::put('query_history', $history);

        return view('database.sql', compact('currentDb', 'result') + ['query' => $request->input('query')]);
    }

    public function createRow(Request $request, $table)
    {
        $currentDb = Session::get('current_db');
        $path = Session::get('db_path');
        if (!$currentDb || !$path || !$this->sqlite->connect($path)) {
            return redirect()->route('database.index');
        }

        $schema = $this->sqlite->getTableSchema($table);
        $columns = array_column($schema, 'name');

        $data = $request->only($columns);
        $this->sqlite->insertRow($table, $data);

        return redirect()->back()->with('success', 'Row inserted successfully.');
    }

    public function updateRow(Request $request, $table)
    {
        $currentDb = Session::get('current_db');
        $path = Session::get('db_path');
        if (!$currentDb || !$path || !$this->sqlite->connect($path)) {
            return redirect()->route('database.index');
        }

        $schema = $this->sqlite->getTableSchema($table);
        $columns = array_column($schema, 'name');

        $data = $request->only($columns);
        $where = $request->input('where', '');
        if (empty($data) || empty($where)) {
            return redirect()->back()->with('error', 'Invalid data or condition');
        }

        try {
            $this->sqlite->updateRow($table, $data, $where);
            return redirect()->back()->with('success', 'Row updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function deleteRow(Request $request, $table)
    {
        $currentDb = Session::get('current_db');
        $path = Session::get('db_path');
        if (!$currentDb || !$path || !$this->sqlite->connect($path)) {
            return response()->json(['error' => 'Database not connected'], 400);
        }

        $where = $request->input('where', '');
        if (empty($where)) {
            return response()->json(['error' => 'No condition provided'], 400);
        }

        try {
            $this->sqlite->deleteRow($table, $where);
            return response()->json(['success' => 'Row deleted successfully']);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function exportCSV($table)
    {
        $currentDb = Session::get('current_db');
        $path = Session::get('db_path');
        if (!$currentDb || !$path || !$this->sqlite->connect($path)) {
            return redirect()->route('database.index');
        }

        $csv = $this->sqlite->exportTableToCSV($table);

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $table . '.csv"',
        ];

        return response($csv, 200, $headers);
    }

    public function exportSQL($table)
    {
        $currentDb = Session::get('current_db');
        $path = Session::get('db_path');
        if (!$currentDb || !$path || !$this->sqlite->connect($path)) {
            return redirect()->route('database.index');
        }

        $sql = $this->sqlite->exportTableToSQL($table);

        $headers = [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => 'attachment; filename="' . $table . '.sql"',
        ];

        return response($sql, 200, $headers);
    }

    public function clearHistory(Request $request)
    {
        Session::forget('query_history');
        return response()->json(['success' => true]);
    }

    public function importCSV(Request $request, $table)
    {
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $currentDb = Session::get('current_db');
        $path = Session::get('db_path');
        if (!$currentDb || !$path || !$this->sqlite->connect($path)) {
            return redirect()->route('database.index');
        }

        $file = $request->file('csv');
        $csvContent = file_get_contents($file->getRealPath());

        try {
            $this->sqlite->importCSV($table, $csvContent);
            return redirect()->back()->with('success', 'Data imported successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
}
