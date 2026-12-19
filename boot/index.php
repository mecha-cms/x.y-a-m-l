<?php

namespace x\page\from\x {
    use From;
    use function array_is_list, is_array, is_string;
    function yaml($content) {
        $r = From::YAML($content, true);
        // Check for “2-document” style
        if (is_array($r) && array_is_list($r) && is_array($r[0] ?? 0) && is_string($r[1] ?? 0)) {
            return array_replace(['content' => $r[1]], $r[0]);
        }
        return $r;
    }
    function yml($content) {
        return yaml($content);
    }
}

namespace x\page\to\x {
    use To;
    function yaml($lot) {
        return To::YAML($lot, 2);
    }
    function yml($lot) {
        return yaml($lot);
    }
}