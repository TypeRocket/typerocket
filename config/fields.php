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

        /*
        |--------------------------------------------------------------------------
        | CSV Storage
        |--------------------------------------------------------------------------
        |
        | Enable CSV storage on individual fields and register their contexts
        | on typerocket_loaded. A null path uses paths.storage/data-grids when that
        | location is private. Otherwise, set a private absolute path here or through
        | the typerocket_data_grid_csv_path filter. The revisions setting counts
        | previous saved versions. Set it to zero to disable history.
        |
        */
        'csv' => [
            'path' => null,
            'revisions' => 10,

            /*
            |--------------------------------------------------------------------------
            | CSV Size Limits
            |--------------------------------------------------------------------------
            |
            | Row and column limits bound how much the browser renders and submits.
            | The row limit includes the first displayed row. The column limit
            | applies to the widest row. Use setCsvLimits() to override these
            | defaults for one field. The byte limit applies to imports, stored CSV
            | used by the editor, and the JSON form value for each grid.
            |
            | The browser reads the CSV and submits JSON as a form value. PHP's
            | upload_max_filesize applies to actual file uploads. Check PHP's
            | ini_get('post_max_size') in the web SAPI and Nginx's
            | client_max_body_size when increasing the byte limit. Leave room in
            | the complete request for form encoding, other fields, and grids.
            |
            | https://www.php.net/manual/en/ini.core.php#ini.post-max-size
            | https://nginx.org/en/docs/http/ngx_http_core_module.html#client_max_body_size
            |
            */
            'max_bytes' => 2 * 1024 * 1024,
            'max_rows' => 50,
            'max_columns' => 20,
        ],
    ],
];
