<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

/**
 * /migrate and /seed — run from the browser when there is no terminal.
 * Disabled unless SETUP_TOKEN is set in .env, and ?token= must match it.
 */
class SetupController extends Controller
{
    public function migrate(Request $request)
    {
        return $this->run($request, 'migrate');
    }

    public function seed(Request $request)
    {
        return $this->run($request, 'db:seed');
    }

    private function run(Request $request, string $command)
    {
        $token = (string) config('app.setup_token');
        abort_if($token === '' || ! hash_equals($token, (string) $request->query('token')), 404);

        $code = Artisan::call($command, ['--force' => true]);

        return response("{$command} finished (exit code {$code})\n\n".Artisan::output(), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
