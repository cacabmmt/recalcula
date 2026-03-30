<?php
require_once __DIR__.'/../../src/model/Login.php';

Login::deslogar();

header('Location: ../view/index.php');
exit;