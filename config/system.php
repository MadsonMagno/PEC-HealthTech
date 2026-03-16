<?php

return [


    'GERAL' => [
        'QTD_PAGINACAO_PADRAO' => 10,
    ],

    'UPLOAD' => [

        'TAM_MAX_UPLOAD_IMAGEM' => 1048576, // 1024=1KB 1048576=1MB  1073741824=1GB
        'TAM_MAX_UPLOAD_ARQUIVO' => 1048576*10, // 1024=1KB 1048576=1MB  1073741824=1GB
        'FORMATOS_UPLOAD_IMAGEM' => ['jpg','PNG','svg','JPEG', 'SVG', 'png', 'JPG','jpeg'],
        'FORMATOS_UPLOAD_ARQUIVO' => ['jpg','PNG','svg','JPEG', 'SVG', 'png', 'JPG','jpeg','PDF','pdf','zip','ZIP', 'RAR','rar'],

    ],



];
