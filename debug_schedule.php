<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use App\Models\Kelas;
use App\Models\Ruangan;
use App\Models\Dosen;
use App\Models\Jadwal;

echo "=== Database Debug Info ===\n";
echo "Total Kelas: " . Kelas::count() . "\n";
echo "Total Unscheduled Kelas (no jadwal): " . Kelas::whereDoesntHave('jadwal')->count() . "\n";
echo "Total Ruangan: " . Ruangan::count() . "\n";
echo "Total Dosen: " . Dosen::count() . "\n";
echo "Total Jadwal: " . Jadwal::count() . "\n";

echo "\n=== Prodi Distribution ===\n";
$kelasPerProdi = Kelas::select('program_studi')->selectRaw('count(*) as count')->groupBy('program_studi')->get();
foreach ($kelasPerProdi as $row) {
    $unscheduledInProdi = Kelas::where('program_studi', $row->program_studi)->whereDoesntHave('jadwal')->count();
    echo $row->program_studi . ": " . $row->count . " total, " . $unscheduledInProdi . " unscheduled\n";
}

echo "\n=== Test Scheduler ===\n";
$scheduler = new \App\Services\SchedulerService();
$result = $scheduler->run([], true);
echo "Preview run (all prodi): " . count($result['assigned']) . " assigned, " . count($result['skipped']) . " skipped\n";

$result2 = $scheduler->run(['Teknik Informatika'], true);
echo "Preview run (Teknik Informatika only): " . count($result2['assigned']) . " assigned, " . count($result2['skipped']) . " skipped\n";

echo "\nDone!\n";
