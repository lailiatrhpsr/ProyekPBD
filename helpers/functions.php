<?php

function statusBadge($status) {
    return $status === 'aktif'
        ? "<span style='color: green;'>Aktif</span>"
        : "<span style='color: red;'>Tidak aktif</span>";
}

?>
