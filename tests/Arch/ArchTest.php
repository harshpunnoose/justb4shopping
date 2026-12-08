<?php

arch('no debugging functions are left in the code')
    ->expect(['dd', 'dump', 'ddd', 'ray', 'var_dump', 'print_r', 'die', 'exit'])
    ->not->toBeUsed();

arch('actions are final classes')
    ->expect('App\Actions')
    ->toBeClasses()
    ->toBeFinal();

arch('controllers do not query the database directly')
    ->expect('App\Http\Controllers')
    ->not->toUse('Illuminate\Support\Facades\DB');

arch()->preset()->php();

arch()->preset()->security();
