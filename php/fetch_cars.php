<?php
require_once __DIR__ . "/auth.php";
require_api();
json_out(['data' => run(LIST_SQL . ' ORDER BY id DESC')->fetchAll()]);
