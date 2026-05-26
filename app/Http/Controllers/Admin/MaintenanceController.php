<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class MaintenanceController extends Controller
{
    public function index()
    {
        $storedBills = $this->directoryStats(storage_path('app/public/bills'));
        $tempBills = $this->directoryStats(storage_path('app/temp-bills'));

        return view('admin.maintenance.index', compact('storedBills', 'tempBills'));
    }

    public function optimizeClear(): RedirectResponse
    {
        Artisan::call('optimize:clear');

        return back()->with('success', 'Application cache, config cache, route cache, view cache, and compiled files cleared.');
    }

    public function clearConfig(): RedirectResponse
    {
        Artisan::call('config:clear');

        return back()->with('success', 'Config cache cleared. Latest .env values will be used.');
    }

    public function clearViews(): RedirectResponse
    {
        Artisan::call('view:clear');

        return back()->with('success', 'Compiled Blade views cleared.');
    }

    public function clearRoutes(): RedirectResponse
    {
        Artisan::call('route:clear');

        return back()->with('success', 'Route cache cleared.');
    }

    public function deleteStoredBills(): RedirectResponse
    {
        $deleted = $this->deleteBillFiles(storage_path('app/public/bills'));

        return back()->with('success', $deleted['count'].' old stored bill file(s) deleted. Freed '.$deleted['size'].'.');
    }

    public function deleteTempBills(): RedirectResponse
    {
        $deleted = $this->deleteBillFiles(storage_path('app/temp-bills'));

        return back()->with('success', $deleted['count'].' temporary bill file(s) deleted. Freed '.$deleted['size'].'.');
    }

    private function directoryStats(string $path): array
    {
        if (! is_dir($path)) {
            return [
                'count' => 0,
                'size' => '0 B',
            ];
        }

        $files = collect(File::allFiles($path))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['pdf', 'zip'], true));

        return [
            'count' => $files->count(),
            'size' => $this->formatBytes($files->sum(fn ($file) => $file->getSize())),
        ];
    }

    private function deleteBillFiles(string $path): array
    {
        if (! is_dir($path)) {
            return [
                'count' => 0,
                'size' => '0 B',
            ];
        }

        $count = 0;
        $bytes = 0;

        foreach (File::allFiles($path) as $file) {
            if (! in_array(strtolower($file->getExtension()), ['pdf', 'zip'], true)) {
                continue;
            }

            $bytes += $file->getSize();
            File::delete($file->getPathname());
            $count++;
        }

        return [
            'count' => $count,
            'size' => $this->formatBytes($bytes),
        ];
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }

        if ($bytes < 1048576) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / 1048576, 1).' MB';
    }
}
