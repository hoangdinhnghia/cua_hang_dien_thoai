<?php

namespace App\Http;
use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middlewareAliases = [
        'quan_tri' => \App\Http\Middleware\Quan_tri_middleware::class,
    ];
}