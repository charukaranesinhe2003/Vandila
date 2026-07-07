<?php
if (file_exists('init.sql')) {
    unlink('init.sql');
}
if (file_exists('temp_refactor.php')) {
    unlink('temp_refactor.php');
}
if (file_exists('reset_admin.php')) {
    unlink('reset_admin.php');
}
echo "Cleanup done.";
