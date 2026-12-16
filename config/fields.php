<?php
return [
    /*
    |--------------------------------------------------------------------------
    | Data Grid
    |--------------------------------------------------------------------------
    |
    | Enable server-side validation and normalization of marked Data Grids
    | on TypeRocket model saves. For individual grids, use the data_grid
    | validation rule and save the normalized value in your handler.
    |
    */
    'data_grid' => [
        'validate_on_save' => false,
    ],
];
