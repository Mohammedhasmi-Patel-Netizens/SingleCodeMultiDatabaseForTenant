<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class TenantController extends Controller
{

   public function index()
    {
        $tenants = Tenant::latest()->get();

        return Inertia::render('Tenants/Index', [
            'tenants' => $tenants,
        ]);
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:tenants,name',
            'meta' => 'nullable|array',
        ]);

        $tenant = Tenant::create($data);
        $dbName = $tenant->db_name;

        try {
            // Step 1: Create tenant database
            DB::statement("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            // Step 2: Configure connection
            Config::set("database.connections.tenant", $this->buildTenantConnectionConfig($dbName));
            DB::purge('tenant');
            DB::reconnect('tenant');

            // Step 3: Run tenant migrations
            Artisan::call('migrate', [
                '--database' => 'tenant',
                '--path' => 'database/migrations/tenant',
                '--force' => true,
            ]);

        } catch (Exception $e) {
            DB::statement("DROP DATABASE IF EXISTS `{$dbName}`");
            $tenant->delete();
            return response()->json(['error' => 'Failed: '.$e->getMessage()], 500);
        }

        return redirect()->back()->with('success', 'Tenant created successfully!');
    }

    protected function buildTenantConnectionConfig(string $dbName): array
    {
        $default = config('database.connections.mysql');

        return [
            'driver' => $default['driver'],
            'host' => $default['host'],
            'port' => $default['port'],
            'database' => $dbName,
            'username' => $default['username'],
            'password' => $default['password'],
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'strict' => true,
        ];
    }
}
