<?php
require_once __DIR__ . "/auth.php";   // public, read only
json_out(run(LIST_SQL . ' ORDER BY id')->fetchAll());
