<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\Exports\Models\Export as FilamentExport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ContactExportController extends Controller
{
    public function download(Request $request)
    {
        // Only authenticated users can download
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $filename = 'contacts_' . now()->format('Ymd_His') . '.xlsx';

        $requestedColumns = $request->query('columns') ? explode(',', $request->query('columns')) : null;

        // Use OpenSpout to stream XLSX to browser
        $writer = new \OpenSpout\Writer\XLSX\Writer();
        $writer->openToBrowser($filename);

        $allCols = [
            'id' => 'ID',
            'nom' => 'Nom',
            'prenom' => 'Prénom',
            'fonction' => 'Fonction',
            'entreprise' => 'Entreprise',
            'email' => 'Email',
            'message' => 'Message',
            'created_at' => 'Date',
        ];

        $cols = $requestedColumns ? array_filter(array_map('trim', $requestedColumns)) : array_keys($allCols);

        // Header
        $headerRow = array_map(fn($col) => $allCols[$col] ?? $col, $cols);
        $writer->addRow($headerRow);

        // Stream rows using cursor to avoid memory issues
        foreach (Contact::orderBy('id')->cursor() as $contact) {
            $row = [];
            foreach ($cols as $col) {
                switch ($col) {
                    case 'id':
                        $row[] = $contact->id;
                        break;
                    case 'nom':
                        $row[] = $contact->nom;
                        break;
                    case 'prenom':
                        $row[] = $contact->prenom;
                        break;
                    case 'fonction':
                        $row[] = $contact->fonction;
                        break;
                    case 'entreprise':
                        $row[] = $contact->entreprise;
                        break;
                    case 'email':
                        $row[] = $contact->email;
                        break;
                    case 'message':
                        $row[] = strip_tags($contact->message);
                        break;
                    case 'created_at':
                        $row[] = $contact->created_at->format('Y-m-d H:i:s');
                        break;
                    default:
                        $row[] = '';
                }
            }
            $writer->addRow($row);
        }

        $writer->close();

        return response()->noContent();
    }

    public function status(Request $request, $exportId)
    {
        $export = FilamentExport::find($exportId);
        if (! $export) {
            return response()->json(['error' => 'Not found'], 404);
        }

        // Ensure the requesting user is owner
        if ($export->user_id !== Auth::id()) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        return response()->json([
            'id' => $export->id,
            'processed_rows' => $export->processed_rows,
            'total_rows' => $export->total_rows,
            'completed_at' => $export->completed_at?->toDateTimeString(),
            'file_name' => $export->file_name,
        ]);
    }

    public function downloadById(Request $request, $exportId)
    {
        $export = FilamentExport::find($exportId);

        if (! $export || ! $export->completed_at) {
            abort(404);
        }

        if ($export->user_id !== Auth::id()) {
            abort(403);
        }

            $filePath = $export->getFileDirectory() . DIRECTORY_SEPARATOR . 'export.xlsx';
            if (! Storage::disk($export->file_disk)->exists($filePath)) {
                abort(404);
            }

        // Ensure download name ends with .xlsx
        $downloadName = $export->file_name ? (Str::endsWith($export->file_name, '.xlsx') ? $export->file_name : ($export->file_name . '.xlsx')) : 'export.xlsx';
        return Storage::disk($export->file_disk)->download($filePath, $downloadName);
    }

    public function syncExport(Request $request)
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $ids = $request->query('ids');
        $columnsParam = $request->query('columns');
        $cols = $columnsParam ? array_filter(array_map('trim', explode(',', $columnsParam))) : ['id','nom','prenom','email','created_at'];

        // We'll always stream an XLSX file for the sync export.
        $filename = 'contacts_sync_' . now()->format('Ymd_His') . '.xlsx';

        // Use OpenSpout to stream XLSX to browser
        $writer = new \OpenSpout\Writer\XLSX\Writer();
        $writer->openToBrowser($filename);

        $allCols = [
            'id' => 'ID',
            'nom' => 'Nom',
            'prenom' => 'Prénom',
            'fonction' => 'Fonction',
            'entreprise' => 'Entreprise',
            'email' => 'Email',
            'message' => 'Message',
            'created_at' => 'Date',
        ];

        // write header row
        $headerRow = array_map(fn($c) => $allCols[$c] ?? $c, $cols);
        $writer->addRow($headerRow);

        $query = Contact::query();
        if ($ids) {
            $idArray = array_filter(array_map('trim', explode(',', $ids)));
            $query->whereIn('id', $idArray);
        }

        foreach ($query->orderBy('id')->cursor() as $contact) {
            $row = [];
            foreach ($cols as $col) {
                switch ($col) {
                    case 'id': $row[] = $contact->id; break;
                    case 'nom': $row[] = $contact->nom; break;
                    case 'prenom': $row[] = $contact->prenom; break;
                    case 'fonction': $row[] = $contact->fonction; break;
                    case 'entreprise': $row[] = $contact->entreprise; break;
                    case 'email': $row[] = $contact->email; break;
                    case 'message': $row[] = strip_tags($contact->message); break;
                    case 'created_at': $row[] = $contact->created_at->format('Y-m-d H:i:s'); break;
                    default: $row[] = '';
                }
            }
            $writer->addRow($row);
        }

        $writer->close();

        // openToBrowser already sent the response; return empty
        return response()->noContent();
    }

    public function latestStatus(Request $request)
    {
        $since = $request->query('since');

        $query = FilamentExport::where('user_id', Auth::id())->orderByDesc('id');

        if ($since) {
            $query->where('created_at', '>=', $since);
        }

        $export = $query->first();

        if (! $export) {
            return response()->json(['exists' => false]);
        }

        return response()->json([
            'exists' => true,
            'id' => $export->id,
            'processed_rows' => $export->processed_rows,
            'total_rows' => $export->total_rows,
            'completed_at' => $export->completed_at?->toDateTimeString(),
            'file_name' => $export->file_name,
        ]);
    }
}
