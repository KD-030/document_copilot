<?php
return ['driver'=>env('SESSION_DRIVER','file'),'lifetime'=>120,'expire_on_close'=>false,'encrypt'=>false,'files'=>storage_path('framework/sessions'),'connection'=>env('SESSION_CONNECTION'),'table'=>'sessions','store'=>null,'lottery'=>[2,100],'cookie'=>'goodsite_session','path'=>'/','domain'=>null,'secure'=>null,'http_only'=>true,'same_site'=>'lax','partitioned'=>false];
