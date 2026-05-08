<?php

/**
 * Base Controller (archival documentation)
 *
 * Common base for all HTTP controllers. Provides traits for authorization,
 * dispatching jobs, and validating requests. No application logic here.
 *
 * Notes (2026-05-07): This comment was added for archival clarity.
 */
namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;


}
